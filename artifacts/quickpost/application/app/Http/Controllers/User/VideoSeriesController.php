<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\VideoSeries;
use App\Models\VideoSeriesEpisode;
use App\Models\SocialAccount;
use App\Constants\Status;
use App\Services\VideoGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class VideoSeriesController extends Controller
{
    public function index()
    {
        $pageTitle   = 'My Video Series';
        $seriesList  = VideoSeries::where('user_id', auth()->id())
            ->withCount('episodes')
            ->with('latestEpisode')
            ->latest()
            ->paginate(getPaginate());

        return view('UserTemplate::video_series.index', compact('pageTitle', 'seriesList'));
    }

    public function create()
    {
        if (!$this->canUseVideoSeries()) {
            $notify[] = ['error', 'Your current plan does not include the AI Video Series feature. Please upgrade.'];
            return redirect()->route('user.plans')->withNotify($notify);
        }

        $pageTitle = 'Create Video Series';

        // Load connected accounts for TikTok (5), Instagram (2), YouTube (6)
        $connectedAccounts = SocialAccount::active()
            ->whereHas('platform', fn($q) => $q->whereIn('id', [2, 5, 6]))
            ->with('platform')
            ->where('user_id', auth()->id())
            ->get()
            ->groupBy('platform.name');

        $shotstackConfigured = !empty(gs('shotstack_api_key'));

        return view('UserTemplate::video_series.create', compact('pageTitle', 'connectedAccounts', 'shotstackConfigured'));
    }

    public function store(Request $request)
    {
        if (!$this->canUseVideoSeries()) {
            return response()->json(['status' => 'error', 'message' => 'Feature not available on your plan.'], 403);
        }

        $request->validate([
            'name'           => 'required|string|max:255',
            'topic'          => 'required|string|max:500',
            'content_style'  => 'required|in:educational,storytelling,entertainment,motivational',
            'voice_tone'     => 'required|in:energetic,calm,professional,friendly',
            'visual_style'   => 'required|in:painting,dark_fantasy,realism,fantastic,lego,polaroid,retro,ghibli,anime,mythology,pixel_art,modern_cartoon,disney,cinematic,minimal,bold,nature',
            'caption_style'  => 'required|in:bold_stroke,red_highlight,sleek,karaoke,majestic,beast,elegant,pixel,clarity',
            'video_duration' => 'required|in:15-30s,30-60s,60-70s',
            'publish_time'   => 'required|date_format:H:i',
            'platforms'      => 'required|array|min:1',
            'platforms.*'    => 'in:tiktok,instagram,youtube',
        ]);

        $series = VideoSeries::create([
            'user_id'        => auth()->id(),
            'name'           => $request->name,
            'topic'          => $request->topic,
            'content_style'  => $request->content_style,
            'voice_tone'     => $request->voice_tone,
            'visual_style'   => $request->visual_style,
            'caption_style'  => $request->caption_style,
            'effects'        => $request->effects ?? [],
            'platforms'      => $request->platforms,
            'video_duration' => $request->video_duration,
            'publish_time'   => $request->publish_time,
            'status'         => VideoSeries::STATUS_ACTIVE,
        ]);

        // Queue first episode
        $this->queueNextEpisode($series);

        $notify[] = ['success', 'Video series created! Episode 1 is being generated.'];
        return redirect()->route('user.video-series.index')->withNotify($notify);
    }

    public function show($id)
    {
        $pageTitle = 'Series Episodes';
        $series    = VideoSeries::where('user_id', auth()->id())->findOrFail($id);
        $episodes  = VideoSeriesEpisode::where('series_id', $series->id)
            ->orderByDesc('episode_number')
            ->paginate(getPaginate());

        return view('UserTemplate::video_series.show', compact('pageTitle', 'series', 'episodes'));
    }

    public function pause($id)
    {
        $series = VideoSeries::where('user_id', auth()->id())->findOrFail($id);
        $series->update(['status' => VideoSeries::STATUS_PAUSED]);

        $notify[] = ['success', 'Series paused.'];
        return redirect()->back()->withNotify($notify);
    }

    public function resume($id)
    {
        $series = VideoSeries::where('user_id', auth()->id())->findOrFail($id);
        $series->update(['status' => VideoSeries::STATUS_ACTIVE]);

        $notify[] = ['success', 'Series resumed.'];
        return redirect()->back()->withNotify($notify);
    }

    public function destroy($id)
    {
        $series = VideoSeries::where('user_id', auth()->id())->findOrFail($id);
        $series->episodes()->delete();
        $series->delete();

        $notify[] = ['success', 'Series deleted.'];
        return redirect()->route('user.video-series.index')->withNotify($notify);
    }

    public function retryEpisode($episodeId)
    {
        $episode = VideoSeriesEpisode::whereHas('series', fn($q) => $q->where('user_id', auth()->id()))
            ->where('status', VideoSeriesEpisode::STATUS_FAILED)
            ->findOrFail($episodeId);

        $episode->update([
            'status'           => VideoSeriesEpisode::STATUS_PENDING,
            'error_message'    => null,
            'shotstack_render_id' => null,
        ]);

        // Trigger generation immediately
        try {
            $service = new VideoGeneratorService();
            $service->generateEpisode($episode);
        } catch (\Throwable $e) {
            Log::error("Retry episode {$episodeId} error: {$e->getMessage()}");
        }

        $notify[] = ['success', 'Episode queued for regeneration.'];
        return redirect()->back()->withNotify($notify);
    }

    public function approveEpisode($episodeId)
    {
        $episode = VideoSeriesEpisode::whereHas('series', fn($q) => $q->where('user_id', auth()->id()))
            ->where('status', VideoSeriesEpisode::STATUS_REVIEW)
            ->findOrFail($episodeId);

        try {
            $service = new VideoGeneratorService();
            $service->produceEpisode($episode);
        } catch (\Throwable $e) {
            Log::error("Approve episode {$episodeId} error: {$e->getMessage()}");
        }

        $notify[] = ['success', 'Script approved! Audio and video are now being produced.'];
        return redirect()->back()->withNotify($notify);
    }

    public function regenerateEpisode(Request $request, $episodeId)
    {
        $episode = VideoSeriesEpisode::whereHas('series', fn($q) => $q->where('user_id', auth()->id()))
            ->where('status', VideoSeriesEpisode::STATUS_REVIEW)
            ->findOrFail($episodeId);

        $userNotes = $request->input('notes');

        try {
            $service = new VideoGeneratorService();
            $service->regenerateScript($episode, $userNotes ?: null);
        } catch (\Throwable $e) {
            Log::error("Regenerate episode {$episodeId} error: {$e->getMessage()}");
        }

        $notify[] = ['success', 'New script generated. Please review before approving.'];
        return redirect()->back()->withNotify($notify);
    }

    // ─── Helpers ────────────────────────────────────────────────────────────

    public static function queueNextEpisode(VideoSeries $series): VideoSeriesEpisode
    {
        $lastEpisodeNum = VideoSeriesEpisode::where('series_id', $series->id)->max('episode_number') ?? 0;

        // Calculate next schedule time (today at publish_time, or tomorrow if passed)
        [$hour, $minute] = explode(':', $series->publish_time);
        $scheduledAt = Carbon::today()->setHour((int)$hour)->setMinute((int)$minute)->setSecond(0);
        if ($scheduledAt->isPast()) {
            $scheduledAt->addDay();
        }

        $episode = VideoSeriesEpisode::create([
            'series_id'      => $series->id,
            'episode_number' => $lastEpisodeNum + 1,
            'status'         => VideoSeriesEpisode::STATUS_PENDING,
            'scheduled_at'   => $scheduledAt,
        ]);

        // Attempt generation immediately (cron will also pick it up if this fails)
        try {
            $service = new VideoGeneratorService();
            $service->generateEpisode($episode);
        } catch (\Throwable $e) {
            Log::warning("Immediate episode generation failed, will retry via cron: {$e->getMessage()}");
        }

        return $episode;
    }

    private function canUseVideoSeries(): bool
    {
        // Admin must have the feature toggled on globally; then the user must also have an active plan
        if (!(bool) gs('video_series_status')) {
            return false;
        }
        return (bool) activePlan();
    }
}
