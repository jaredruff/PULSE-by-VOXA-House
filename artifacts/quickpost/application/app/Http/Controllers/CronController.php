<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Post;
use App\Models\User;
use App\Lib\CurlRequest;
use App\Constants\Status;
use App\Models\SocialAccount;
use App\Models\Subscription;
use App\Models\VideoSeries;
use App\Models\VideoSeriesEpisode;
use App\Http\Controllers\User\VideoSeriesController;
use App\Services\VideoGeneratorService;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class CronController extends Controller
{
    public function cron()
    {
        $general            = gs();
        $general->last_cron = now();
        $general->save();

        $this->subscriptionUpdate();
        $this->refreshToken();
        $this->socialAccountUpdate();
        $this->checkVideoRenders();
        $this->publishReadyEpisodes();
        $this->queuePendingVideoEpisodes();
    }

    protected function getServiceClassForAccount($account)
    {
        $name = $account->platform->name === 'Instagram' ? 'Facebook' : $account->platform->name;
        $class = "App\\Services\\Platform\\" . Str::studly($name);

        info('Service Class:' . $class);

        return class_exists($class) ? $class : null;
    }


    public function refreshToken()
    {
        // Proactive: refresh tokens expiring within 7 days so they never hit the expiry deadline.
        // Runs BEFORE socialAccountUpdate() so accounts aren't disabled before we can refresh them.
        $accounts = SocialAccount::active()
            ->whereNotNull('refresh_token')
            ->where('expired_at', '<=', now()->addDays(7))
            ->get();

        foreach ($accounts as $account) {
            $serviceClass = $this->getServiceClassForAccount($account);
            if (!$serviceClass) {
                Log::warning("Refresh token skipped: Service class not found for platform [{$account->platform->name}] (Account ID: {$account->id})");
                continue;
            }
            $platform = new $serviceClass();

            if (in_array($account->platform_id, [
                Status::FACEBOOK,
                Status::INSTAGRAM,
                Status::LINKEDIN,
                Status::TWITTER,
                Status::TIKTOK,
                Status::YOUTUBE,
            ], true)) {
                try {
                    $platform->refreshAccessToken($account);
                    Log::info("Access token refreshed successfully for account ID {$account->id} ({$account->platform->name}).");
                } catch (\Throwable $e) {
                    Log::error("Failed to refresh token for account ID {$account->id} ({$account->platform->name}): {$e->getMessage()}");
                }
            }
        }
    }


    public function subscriptionUpdate()
    {
        $subscriptions = Subscription::with('user')->where('expired_at', '<', now())->where('status', Status::ENABLE)->get();

        foreach ($subscriptions as $subscription) {
            $subscription->status = Status::DISABLE;
            $subscription->save();

            $user = $subscription->user;
            if (!$user) {
                Log::warning("Skipped subscription update: user not found for subscription ID {$subscription->id}.");
                continue;
            }
            $user->plan_id      = 0;
            $user->connected_profile   = 0;
            $user->post_count   = 0;
            $user->schedule_status = Status::DISABLE;
            $user->started_at = null;
            $user->expired_at = null;
            $user->save();

            userNotification($user->id, 'Your subscription has expired. Please renew your subscription.', urlPath('user.plans'));
        }
    }

    public function socialAccountUpdate()
    {
        $socialAccounts = SocialAccount::with('user')->where('expired_at', '<', now())->where('status', Status::ENABLE)->get();
        foreach ($socialAccounts as $account) {
            $user = $account->user;
            if (!$user) {
                Log::warning("Skipped social account update: user not found for social account ID {$account->id}.");
                $account->status = Status::DISABLE;
                $account->save();
                continue;
            }
            $user->connected_profile = max(0, $user->connected_profile - 1);
            $user->save();
            $account->status = Status::DISABLE;
            $account->save();

            userNotification($user->id, 'Your social account has expired. Please re-connect your account.', urlPath('user.social.account.index'));
        }
    }

    public function schedulePost()
    {
        $postSchedules = Post::with(['socialAccounts', 'user', 'socialAccounts.platform'])->where('is_schedule', Status::ENABLE)->where('schedule_time', '<=', now())->where('status', Status::POST_SCHEDULE)->take(30)->orderBy('schedule_time')->get();

        foreach ($postSchedules as $postSchedule) {
            if ($postSchedule->status == Status::POST_SCHEDULE) {
                $anySuccess = false;

                foreach ($postSchedule->socialAccounts as $account) {
                    $platform = $account->platform;

                    try {
                        $response = match ($platform->id) {
                            1 => (new \App\Services\Platform\Facebook())->publishPost($postSchedule, $account),
                            2 => (new \App\Services\Platform\Instagram())->publishPost($postSchedule, $account),
                            3 => (new \App\Services\Platform\Linkedin())->publishPost($postSchedule, $account),
                            4 => (new \App\Services\Platform\Twitter())->publishPost($postSchedule, $account),
                            5 => (new \App\Services\Platform\Tiktok())->publishPost($postSchedule, $account),
                            6 => (new \App\Services\Platform\Youtube())->publishPost($postSchedule, $account),
                            default => ['status' => 'error', 'message' => 'Unsupported platform']
                        };
                    } catch (\Throwable $e) {
                        Log::error("Publish exception for post {$postSchedule->id} on platform {$platform->name}: {$e->getMessage()}");
                        $response = ['status' => 'error', 'message' => 'Publish error: ' . $e->getMessage()];
                    }

                    $succeeded = $response['status'] === 'success';

                    $postSchedule->socialAccounts()->updateExistingPivot($account->id,
                        [
                            'status'  => $succeeded ? 1 : 0,
                            'message' => $response['message'] ?? null,
                        ]
                    );

                    $user = $postSchedule->user;
                    if (!$succeeded) {
                        userNotification($postSchedule->user_id, "Post \"{$postSchedule->title}\" failed to publish on {$platform->name}: " . ($response['message'] ?? 'Unknown error'), urlPath('user.posts.index'));
                    }

                    if ($succeeded) {
                        $anySuccess = true;
                        userNotification($postSchedule->user_id, "Scheduled post has been published successfully.", urlPath('user.posts.index'));

                        notify($user, 'SCHEDULE_POST', [
                            'post_title'   => $postSchedule->title,
                            'platform'     => $account->platform->name,
                            'profile_name' => $account->profile_name,
                            'publish_time' => now(),
                        ]);
                    }
                }

                $postSchedule->publish_date = now();
                $postSchedule->status      = $anySuccess ? Status::POST_PUBLISHED : Status::POST_FAILED;
                $postSchedule->is_schedule = Status::DISABLE;
                $postSchedule->schedule_time = null;
                $postSchedule->save();

                if (!$anySuccess) {
                    Log::warning("Post {$postSchedule->id} (\"{$postSchedule->title}\") marked Failed — all platform publish attempts returned errors.");
                }
            }
        }

        $general            = gs();
        $general->last_cron = now();
        $general->save();
    }

    // ─── Video Series ────────────────────────────────────────────────────────

    /**
     * Returns true only when the call is coming from the local scheduler loop or
     * carries a valid cron secret. This prevents unauthenticated external callers
     * from triggering expensive AI / Shotstack work.
     *
     * Allowed when ANY of:
     *   1. Request is from localhost / loopback (scheduler.sh runs on the same container)
     *   2. A `cron_secret` is set in general_settings AND the request `token` param matches it
     */
    private function isInternalCronCaller(): bool
    {
        $ip = request()->ip();
        if (in_array($ip, ['127.0.0.1', '::1', 'localhost'], true)) {
            return true;
        }
        $secret = gs('cron_secret') ?? null;
        if ($secret && hash_equals($secret, (string) request()->query('token', ''))) {
            return true;
        }
        return false;
    }

    /**
     * Poll Shotstack for episodes that are in GENERATING state and update them.
     */
    public function checkVideoRenders(): void
    {
        if (!$this->isInternalCronCaller()) {
            Log::warning('checkVideoRenders: rejected external caller from IP ' . request()->ip());
            return;
        }
        $episodes = VideoSeriesEpisode::where('status', VideoSeriesEpisode::STATUS_GENERATING)
            ->whereNotNull('shotstack_render_id')
            ->get();

        if ($episodes->isEmpty()) return;

        $service = new VideoGeneratorService();
        foreach ($episodes as $episode) {
            try {
                $service->pollRenderStatus($episode);
            } catch (\Throwable $e) {
                Log::error("checkVideoRenders error for episode {$episode->id}: {$e->getMessage()}");
            }
        }
    }

    /**
     * Auto-post READY episodes whose scheduled_at has passed.
     */
    public function publishReadyEpisodes(): void
    {
        if (!$this->isInternalCronCaller()) {
            Log::warning('publishReadyEpisodes: rejected external caller from IP ' . request()->ip());
            return;
        }
        $episodes = VideoSeriesEpisode::with(['series', 'series.user'])
            ->where('status', VideoSeriesEpisode::STATUS_READY)
            ->where('scheduled_at', '<=', now())
            ->get();

        foreach ($episodes as $episode) {
            try {
                $series = $episode->series;
                if (!$series || $series->status !== VideoSeries::STATUS_ACTIVE) continue;

                $user = $series->user;
                if (!$user) continue;

                // Determine platform IDs for this series
                $platformNameMap = ['tiktok' => 5, 'instagram' => 2, 'youtube' => 6];
                $accountIds = [];
                foreach ($series->platforms ?? [] as $platformKey) {
                    $platformId = $platformNameMap[$platformKey] ?? null;
                    if (!$platformId) continue;
                    $account = SocialAccount::active()
                        ->where('user_id', $user->id)
                        ->where('platform_id', $platformId)
                        ->first();
                    if ($account) $accountIds[] = $account->id;
                }

                if (empty($accountIds)) {
                    // No connected accounts — mark failed so the user can see and fix it
                    $episode->status        = VideoSeriesEpisode::STATUS_FAILED;
                    $episode->error_message = 'No connected social accounts found for the selected platforms.';
                    $episode->save();
                    userNotification(
                        $user->id,
                        "Video Episode #{$episode->episode_number} from \"{$series->name}\" could not be published: no connected accounts.",
                        urlPath('user.video-series.show', ['id' => $series->id])
                    );
                    continue;
                }

                // Create a Post record
                $post              = new Post();
                $post->user_id     = $user->id;
                $post->title       = $series->name . ' — Episode ' . $episode->episode_number;
                $post->post_content = $episode->script ?? $series->topic;
                $post->tags        = '';
                $post->status      = Status::POST_SCHEDULE;
                $post->is_schedule = Status::YES;
                $post->schedule_time = now()->format('Y-m-d H:i:s');
                $post->save();

                $post->socialAccounts()->attach($accountIds);

                // Attach video file as PostMedia if available
                if ($episode->video_url) {
                    $videoFilename = basename(parse_url($episode->video_url, PHP_URL_PATH));
                    $media          = new \App\Models\PostMedia();
                    $media->post_id  = $post->id;
                    $media->type     = 2; // video
                    $media->filename = $videoFilename;
                    $media->save();
                } elseif (!empty($episode->image_urls)) {
                    foreach ($episode->image_urls as $imgUrl) {
                        $imageFilename = basename(parse_url($imgUrl, PHP_URL_PATH));
                        $media          = new \App\Models\PostMedia();
                        $media->post_id  = $post->id;
                        $media->type     = 1; // image
                        $media->filename = $imageFilename;
                        $media->save();
                    }
                }

                // Publish immediately via platform services
                $anySuccess = false;
                foreach ($post->socialAccounts as $account) {
                    try {
                        $response = match ($account->platform_id) {
                            1 => (new \App\Services\Platform\Facebook())->publishPost($post, $account),
                            2 => (new \App\Services\Platform\Instagram())->publishPost($post, $account),
                            5 => (new \App\Services\Platform\Tiktok())->publishPost($post, $account),
                            6 => (new \App\Services\Platform\Youtube())->publishPost($post, $account),
                            default => ['status' => 'error', 'message' => 'Unsupported platform'],
                        };
                        if (($response['status'] ?? '') === 'success') $anySuccess = true;
                    } catch (\Throwable $e) {
                        Log::error("Video episode {$episode->id} platform publish error: {$e->getMessage()}");
                    }
                }

                $post->status      = $anySuccess ? Status::POST_PUBLISHED : Status::POST_FAILED;
                $post->is_schedule = Status::NO;
                $post->save();

                if ($anySuccess) {
                    $episode->status       = VideoSeriesEpisode::STATUS_PUBLISHED;
                    $episode->published_at = now();
                    $episode->error_message = null;
                    $episode->save();

                    userNotification($user->id,
                        "Video Episode #{$episode->episode_number} from \"{$series->name}\" has been published!",
                        urlPath('user.video-series.index')
                    );
                } else {
                    $episode->status        = VideoSeriesEpisode::STATUS_FAILED;
                    $episode->error_message = 'All platform publish attempts failed. Check your connected accounts.';
                    $episode->save();

                    userNotification($user->id,
                        "Video Episode #{$episode->episode_number} from \"{$series->name}\" failed to publish to all platforms.",
                        urlPath('user.video-series.show', ['id' => $series->id])
                    );
                    continue; // Don't queue next episode until this one is retried
                }

                // Queue the next episode for tomorrow
                $this->scheduleNextEpisode($series);

            } catch (\Throwable $e) {
                Log::error("publishReadyEpisodes error for episode {$episode->id}: {$e->getMessage()}");
            }
        }
    }

    /**
     * Pick up any PENDING episodes that haven't started generation yet and trigger them.
     */
    public function queuePendingVideoEpisodes(): void
    {
        if (!$this->isInternalCronCaller()) {
            Log::warning('queuePendingVideoEpisodes: rejected external caller from IP ' . request()->ip());
            return;
        }
        $pending = VideoSeriesEpisode::whereHas('series', fn($q) => $q->where('status', VideoSeries::STATUS_ACTIVE))
            ->where('status', VideoSeriesEpisode::STATUS_PENDING)
            ->take(5)
            ->get();

        if ($pending->isEmpty()) return;

        $service = new VideoGeneratorService();
        foreach ($pending as $episode) {
            try {
                $service->generateEpisode($episode);
            } catch (\Throwable $e) {
                Log::error("queuePendingVideoEpisodes error for episode {$episode->id}: {$e->getMessage()}");
            }
        }
    }

    private function scheduleNextEpisode(VideoSeries $series): void
    {
        // Only queue next if there's no pending/generating/review episode already
        $alreadyQueued = VideoSeriesEpisode::where('series_id', $series->id)
            ->whereIn('status', [
                VideoSeriesEpisode::STATUS_PENDING,
                VideoSeriesEpisode::STATUS_GENERATING,
                VideoSeriesEpisode::STATUS_REVIEW,
            ])
            ->exists();

        if (!$alreadyQueued) {
            VideoSeriesController::queueNextEpisode($series);
        }
    }
}
