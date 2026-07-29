<?php

namespace App\Services;

use App\Models\VideoSeriesEpisode;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoGeneratorService
{
    protected string $openaiKey;
    protected ?string $shotstackKey;

    public function __construct()
    {
        $this->openaiKey   = gs('api_key') ?? '';
        $this->shotstackKey = gs('shotstack_api_key') ?? null;
    }

    /**
     * Phase 1: Generate the narration script and pause for user review.
     * Sets status to STATUS_REVIEW so the user can approve or regenerate.
     */
    public function generateEpisode(VideoSeriesEpisode $episode): bool
    {
        // Hard guard: refuse to start if the user's own OpenAI key is not configured.
        if (empty(trim($this->openaiKey))) {
            $this->fail($episode, 'OpenAI API key is not configured. Go to Admin → Settings → AI Settings and add your key.');
            return false;
        }

        $series = $episode->series;

        try {
            $script = $this->generateScript($series);
            if (!$script) {
                $this->fail($episode, 'Script generation failed.');
                return false;
            }

            $episode->script = $script;
            $episode->status = VideoSeriesEpisode::STATUS_REVIEW;
            $episode->save();

            userNotification(
                $series->user_id,
                "Episode #{$episode->episode_number} for series \"{$series->name}\" is ready for your review.",
                urlPath('user.video-series.show', $series->id)
            );

            return true;

        } catch (\Throwable $e) {
            Log::error("VideoGeneratorService::generateEpisode error for episode {$episode->id}: {$e->getMessage()}");
            $this->fail($episode, $e->getMessage());
            return false;
        }
    }

    /**
     * Regenerate only the script with optional user notes, then return to STATUS_REVIEW.
     */
    public function regenerateScript(VideoSeriesEpisode $episode, ?string $userNotes = null): bool
    {
        if (empty(trim($this->openaiKey))) {
            $this->fail($episode, 'OpenAI API key is not configured.');
            return false;
        }

        $series = $episode->series;

        try {
            $script = $this->generateScript($series, $userNotes);
            if (!$script) {
                $this->fail($episode, 'Script regeneration failed.');
                return false;
            }

            $episode->script = $script;
            $episode->status = VideoSeriesEpisode::STATUS_REVIEW;
            $episode->save();

            return true;

        } catch (\Throwable $e) {
            Log::error("VideoGeneratorService::regenerateScript error for episode {$episode->id}: {$e->getMessage()}");
            $this->fail($episode, $e->getMessage());
            return false;
        }
    }

    /**
     * Phase 2: User-approved — run TTS, image generation, and Shotstack render.
     * Hard guard: requires Shotstack key before spending any TTS/DALL-E credits.
     */
    public function produceEpisode(VideoSeriesEpisode $episode): bool
    {
        if (empty(trim($this->openaiKey))) {
            $this->fail($episode, 'OpenAI API key is not configured. Go to Admin → Settings → AI Settings and add your key.');
            return false;
        }

        if (empty(trim($this->shotstackKey ?? ''))) {
            $this->fail($episode, 'Shotstack API key is not configured. Video rendering requires Shotstack. Go to Admin → Settings → AI Settings and add your Shotstack key.');
            return false;
        }

        $series = $episode->series;
        $script = $episode->script;

        if (empty($script)) {
            $this->fail($episode, 'No approved script found. Please generate a script first.');
            return false;
        }

        try {
            // 1. Generate TTS audio via OpenAI
            $audioPath = $this->generateAudio($script, $episode->id);
            if (!$audioPath) {
                $this->fail($episode, 'Audio generation failed.');
                return false;
            }
            $episode->audio_url = $audioPath;
            $episode->save();

            // 2. Generate scene images via DALL-E
            $imageUrls = $this->generateImages($series, $script);
            $episode->image_urls = $imageUrls;
            $episode->save();

            // 3. Submit Shotstack render job
            if ($this->shotstackKey) {
                $renderId = $this->submitShotstackRender($episode, $series, $audioPath, $imageUrls);
                if ($renderId) {
                    $episode->shotstack_render_id = $renderId;
                    $episode->status = VideoSeriesEpisode::STATUS_GENERATING;
                    $episode->save();
                    return true;
                }
                // Shotstack submit failed — fall through to ready-without-video
                Log::warning("Shotstack render submit failed for episode {$episode->id}. Marking ready without video.");
            }

            // No Shotstack key or submit failed — mark as READY with image-only content
            $episode->status = VideoSeriesEpisode::STATUS_READY;
            $episode->save();
            return true;

        } catch (\Throwable $e) {
            Log::error("VideoGeneratorService::produceEpisode error for episode {$episode->id}: {$e->getMessage()}");
            $this->fail($episode, $e->getMessage());
            return false;
        }
    }

    /**
     * Poll Shotstack for a GENERATING episode and update its status.
     * Returns true if status changed (caller should save).
     */
    public function pollRenderStatus(VideoSeriesEpisode $episode): bool
    {
        if (!$this->shotstackKey || !$episode->shotstack_render_id) {
            return false;
        }

        try {
            $response = Http::withHeaders([
                'x-api-key' => $this->shotstackKey,
                'Accept'    => 'application/json',
            ])->get("https://api.shotstack.io/stage/render/{$episode->shotstack_render_id}");

            if ($response->failed()) {
                Log::error("Shotstack poll failed for episode {$episode->id}: " . $response->body());
                return false;
            }

            $data   = $response->json();
            $status = data_get($data, 'response.status');
            $url    = data_get($data, 'response.url');

            if ($status === 'done' && $url) {
                // Download the video to local storage
                $localPath = $this->downloadVideo($url, $episode->id);
                $episode->video_url = $localPath ?? $url;
                $episode->status    = VideoSeriesEpisode::STATUS_READY;
                $episode->save();
                return true;
            }

            if ($status === 'failed') {
                $this->fail($episode, 'Shotstack render failed.');
                return true;
            }

            return false; // Still processing
        } catch (\Throwable $e) {
            Log::error("Shotstack poll error for episode {$episode->id}: {$e->getMessage()}");
            return false;
        }
    }

    // ─── Private helpers ────────────────────────────────────────────────────

    private function generateScript(object $series, ?string $userNotes = null): ?string
    {
        $durationMap = [
            '15-30s'  => '15-30 seconds',
            '30-60s'  => '30-60 seconds',
            '60-70s'  => '60-70 seconds (TikTok Monetizable)',
        ];
        $duration = $durationMap[$series->video_duration] ?? '30-60 seconds';

        $notesLine = $userNotes ? "\nAdditional instructions from the creator: {$userNotes}" : '';

        $prompt = "Write a short, engaging narration script for a faceless {$series->content_style} video about: \"{$series->topic}\".
Style: {$series->content_style}. Tone: {$series->voice_tone}. Duration: {$duration}.
Structure: hook (5s) → main content → strong CTA. Use simple language. No stage directions. Plain text only.
Keep the script concise enough to fit the {$duration} duration when read aloud.{$notesLine}";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->openaiKey,
            'Content-Type'  => 'application/json',
        ])->timeout(60)->post('https://api.openai.com/v1/chat/completions', [
            'model'    => gs('gpt_model') ?: 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a professional short-form video scriptwriter.'],
                ['role' => 'user',   'content' => $prompt],
            ],
            'max_tokens' => 600,
        ]);

        if ($response->failed()) {
            Log::error("Script generation failed: " . $response->body());
            return null;
        }

        return trim(data_get($response->json(), 'choices.0.message.content', '')) ?: null;
    }

    private function generateAudio(string $script, int $episodeId): ?string
    {
        $voiceMap = [
            'energetic'    => 'nova',
            'calm'         => 'alloy',
            'professional' => 'onyx',
            'friendly'     => 'shimmer',
        ];
        $series = VideoSeriesEpisode::find($episodeId)?->series;
        $voice  = $voiceMap[$series->voice_tone ?? 'calm'] ?? 'alloy';

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->openaiKey,
            'Content-Type'  => 'application/json',
        ])->timeout(120)->post('https://api.openai.com/v1/audio/speech', [
            'model' => 'tts-1',
            'input' => $script,
            'voice' => $voice,
        ]);

        if ($response->failed()) {
            Log::error("TTS generation failed: " . $response->body());
            return null;
        }

        $dir      = 'video_series/' . $episodeId;
        $filename = 'narration.mp3';
        Storage::disk('local')->makeDirectory($dir);
        Storage::disk('local')->put("{$dir}/{$filename}", $response->body());

        return storage_path("app/{$dir}/{$filename}");
    }

    private function generateImages(object $series, string $script): array
    {
        $stylePrompts = [
            // FacelessReels art style set
            'painting'        => 'oil painting art style, impressionist brushstrokes, rich textures and warm palette, museum-quality fine art',
            'dark_fantasy'    => 'dark fantasy digital art, dramatic epic lighting, dark moody atmosphere, mythical creatures and heroes',
            'realism'         => 'ultra-realistic photography, professional photoshoot, cinematic natural lighting, sharp high-resolution',
            'fantastic'       => 'fantastical magical world, vibrant surreal colors, underwater kingdoms or floating sky realms, wonder and awe',
            'lego'            => 'LEGO toy photography style, plastic brick construction, bright playful colorful miniature scenes',
            'polaroid'        => 'polaroid photography aesthetic, warm faded vintage tones, soft vignette, nostalgic analog film grain',
            'retro'           => 'retro 80s synthwave aesthetic, neon pink and cyan glow, vintage analog grain, sunset horizon',
            'ghibli'          => 'Studio Ghibli anime animation style, soft watercolor sky backgrounds, whimsical lush nature, peaceful atmosphere',
            'anime'           => 'anime illustration style, clean bold linework, vibrant saturated colors, manga-inspired dramatic scene',
            'mythology'       => 'epic ancient mythology scene, gods and warriors, dramatic thunder and lightning, classical Greek grandeur',
            'pixel_art'       => 'pixel art style, 8-bit retro video game aesthetic, chunky grid pixels, vibrant flat limited colors',
            'modern_cartoon'  => 'modern cartoon illustration, bold black outlines, bright flat colors, contemporary animated TV series style',
            'disney'          => 'Disney animated movie style, magical warm glowing light, sparkle and wonder, fairy tale storybook atmosphere',
            // Legacy styles (backward compat)
            'cinematic'       => 'cinematic film still, dramatic moody lighting, shallow depth of field, professional Hollywood look',
            'minimal'         => 'clean minimal composition, white negative space, simple geometric shapes, modern graphic design',
            'bold'            => 'bold vibrant colors, ultra high contrast, graphic poster design style',
            'nature'          => 'natural scenery, golden hour warm lighting, lush peaceful landscape',
        ];
        $styleHint = $stylePrompts[$series->visual_style] ?? 'professional photography style, cinematic lighting';

        $prompt  = "Create a visually striking background image for a faceless video about \"{$series->topic}\". Style: {$styleHint}. No text or faces.";
        $numImgs = 3;
        $saved   = [];

        for ($i = 0; $i < $numImgs; $i++) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->openaiKey,
                    'Content-Type'  => 'application/json',
                ])->timeout(120)->post('https://api.openai.com/v1/images/generations', [
                    'model'  => 'dall-e-3',
                    'prompt' => $prompt . " Scene variation " . ($i + 1),
                    'size'   => '1024x1792', // Vertical for Reels/TikTok
                    'n'      => 1,
                ]);

                if ($response->successful()) {
                    $imageData = data_get($response->json(), 'data.0');
                    $contents  = null;

                    if (!empty($imageData['url'])) {
                        $contents = @file_get_contents($imageData['url']);
                    } elseif (!empty($imageData['b64_json'])) {
                        $contents = base64_decode($imageData['b64_json']);
                    }

                    if ($contents) {
                        $path = getFilePath('postMedia') . '/vs_' . Str::random(12) . '.png';
                        file_put_contents(base_path($path), $contents);
                        $saved[] = url('/') . '/' . $path;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning("Image {$i} generation failed: {$e->getMessage()}");
            }
        }

        return $saved;
    }

    private function submitShotstackRender(VideoSeriesEpisode $episode, object $series, string $audioPath, array $imageUrls): ?string
    {
        if (empty($imageUrls)) {
            Log::warning("No images available for Shotstack render, episode {$episode->id}");
            return null;
        }

        $audioUrl    = $this->localPathToUrl($audioPath, $episode->id);
        $durationMap = ['15-30s' => 22.5, '30-60s' => 45, '60-70s' => 65];
        $totalDur    = $durationMap[$series->video_duration] ?? 45;
        $clipDur     = $totalDur / max(count($imageUrls), 1);

        $clips = [];
        $time  = 0;
        foreach ($imageUrls as $imgUrl) {
            $clips[] = [
                'asset'    => ['type' => 'image', 'src' => $imgUrl],
                'start'    => $time,
                'length'   => $clipDur,
                'effect'   => 'zoomIn',
                'transition' => ['in' => 'fade', 'out' => 'fade'],
            ];
            $time += $clipDur;
        }

        // Add audio track
        $tracks = [
            ['clips' => $clips],
            ['clips' => [[
                'asset'  => ['type' => 'audio', 'src' => $audioUrl],
                'start'  => 0,
                'length' => $totalDur,
                'volume' => 1,
            ]]],
        ];

        $timeline = [
            'background' => '#000000',
            'tracks'     => $tracks,
        ];

        $output = [
            'format'      => 'mp4',
            'resolution'  => 'hd',
            'aspectRatio' => '9:16',
        ];

        $response = Http::withHeaders([
            'x-api-key'    => $this->shotstackKey,
            'Content-Type' => 'application/json',
        ])->timeout(30)->post('https://api.shotstack.io/stage/render', [
            'timeline' => $timeline,
            'output'   => $output,
        ]);

        if ($response->failed()) {
            Log::error("Shotstack render submit failed for episode {$episode->id}: " . $response->body());
            return null;
        }

        return data_get($response->json(), 'response.id');
    }

    private function downloadVideo(string $url, int $episodeId): ?string
    {
        try {
            $contents = @file_get_contents($url);
            if (!$contents) return null;

            $path = getFilePath('postMedia') . '/vs_video_' . $episodeId . '.mp4';
            file_put_contents(base_path($path), $contents);
            return url('/') . '/' . $path;
        } catch (\Throwable $e) {
            Log::warning("Video download failed for episode {$episodeId}: {$e->getMessage()}");
            return null;
        }
    }

    private function localPathToUrl(string $path, int $episodeId = 0): string
    {
        // Convert storage path to a publicly accessible URL
        if (str_starts_with($path, 'http')) return $path;
        // Use episode-scoped filename so each episode gets its own public copy,
        // preventing audio reuse across episodes (e.g. ep1's narration.mp3 ≠ ep2's).
        $ext      = pathinfo($path, PATHINFO_EXTENSION) ?: 'mp3';
        $filename = 'vs_audio_' . ($episodeId ?: Str::random(8)) . '.' . $ext;
        $pubPath  = getFilePath('postMedia') . '/' . $filename;
        if (!file_exists(base_path($pubPath))) {
            @copy($path, base_path($pubPath));
        }
        return url('/') . '/' . $pubPath;
    }

    private function fail(VideoSeriesEpisode $episode, string $message): void
    {
        $episode->status        = VideoSeriesEpisode::STATUS_FAILED;
        $episode->error_message = $message;
        $episode->save();

        userNotification(
            $episode->series->user_id,
            "AI Video Episode #{$episode->episode_number} for series \"{$episode->series->name}\" failed: {$message}",
            urlPath('user.video-series.index')
        );
    }
}
