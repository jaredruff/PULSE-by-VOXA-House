<?php

namespace App\Services\Platform;

use App\Models\Platform;
use App\Models\SocialAccount;
use App\Lib\CurlRequest;
use App\Constants\Status;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Twitter
{
    public function connect($user): array
    {
        try {
            $platform = Platform::where('name', 'Twitter')->firstOrFail();
            $authUser = auth()->user();

            $exists = SocialAccount::where('user_id', $authUser->id)->where('platform_id', $platform->id)->where('meta_profile_id', $user->id)->exists();

            if ($exists) {
                $account = SocialAccount::where('user_id', $authUser->id)->where('platform_id', $platform->id)->where('meta_profile_id', $user->id)->first();
            }else{
                $account = new SocialAccount();
            }

            $account->user_id = $authUser->id;
            $account->platform_id = $platform->id;
            $account->meta_profile_id = $user->id;
            $account->profile_name = $user->name;
            $account->profile_image = $user->avatar;
            $account->access_token = $user->token;
            $account->refresh_token = $user->refreshToken;
            $account->expired_at = now()->addSeconds($user->expiresIn);
            $account->status = Status::ENABLE;
            $account->save();


            $authUser->connected_profile = max(0, $authUser->connected_profile - 1);
            $authUser->save();

            return ['error' => false, 'message' => 'Twitter account connected successfully.'];
        } catch (\Throwable $th) {
            Log::error('Twitter connect error: ' . $th->getMessage());
            return ['error' => true, 'message' => 'Failed to connect Twitter account.'];
        }
    }


    public function refreshAccessToken($account)
    {
        $clientId     = gs()->social_app_credential->twitter->client_id;
        $clientSecret = gs()->social_app_credential->twitter->client_secret;
        $refreshToken = $account->refresh_token;

        $postFields = [
            'grant_type'    => 'refresh_token',
            'refresh_token' => $refreshToken,
            'client_id'     => $clientId,
        ];

        $headers = [
            'Authorization: Basic ' . base64_encode($clientId . ':' . $clientSecret),
            'Content-Type: application/x-www-form-urlencoded;charset=UTF-8',
        ];

        $response = CurlRequest::curlPostContent('https://api.twitter.com/2/oauth2/token', $postFields, $headers);
        $data = json_decode($response, true);

        if ($data && isset($data['access_token'])) {
            $account->access_token = $data['access_token'];
            $account->refresh_token = $data['refresh_token'] ?? $account->refresh_token;
            $account->expired_at = now()->addSeconds($data['expires_in']);
            $account->save();

            return $data['access_token'];
        }

        return null;
    }


    public function publishPost($post, $socialAccount)
    {
        // Use the same OAuth 2.0 token for everything
        $bearerToken = $socialAccount->access_token;

        $content = $post->post_content . ($post->tags ? "\n\n{$post->tags}" : '');
        $mediaIds = [];

        $mediaAssets = $post->mediaAssets ?? [];

        foreach ($mediaAssets as $media) {
            try {
                $filePath = $this->resolveMediaPath($media->filename);

                if ($media->type == 1) {
                    // 🖼️ Image
                    $mediaIds[] = $this->uploadImage($filePath, $bearerToken);
                } elseif ($media->type == 2) {
                    // 🎥 Video (only one per tweet)
                    $mediaIds[] = $this->uploadVideo($filePath, $bearerToken);
                    break;
                }
            } catch (\Exception $e) {
                Log::error("Media upload failed for {$media->filename}: " . $e->getMessage());
            }
        }

        try {
            $tweetId = $this->postTweet($content, $mediaIds, $bearerToken);
            if ($tweetId) {
                $tweetUrl = "https://x.com/i/web/status/{$tweetId}";

                return [
                    'status' => 'success',
                    'message' => 'Tweet posted successfully.',
                    'post_id' => $tweetId,
                    'post_url' => $tweetUrl,
                ];
            }

            return [
                'status' => 'error',
                'message' => 'Failed to post tweet (no tweet ID returned).'
            ];
        } catch (\Exception $e) {
            Log::error("Tweet post failed: " . $e->getMessage());
            return [
                'status' => 'error',
                'message' => 'Tweet failed: ' . $e->getMessage(),
            ];
        }
    }


    private function resolveMediaPath($filename)
    {
        $relativePath = getFilePath('postMedia') . '/' . $filename;
        $localPath = base_path($relativePath);

        if (file_exists($localPath)) {
            return $localPath;
        }

        // fallback to remote
        $remoteUrl = route('home') . '/' . $relativePath;
        $tmpFile = sys_get_temp_dir() . '/' . basename($filename);
        $fileData = @file_get_contents($remoteUrl);

        if ($fileData === false) {
            throw new \Exception("Failed to access media file: {$remoteUrl}");
        }

        file_put_contents($tmpFile, $fileData);
        return $tmpFile;
    }


    private function uploadImage($filePath, $bearerToken)
    {
        // X API v2 one-shot media upload (OAuth2 user token with the media.write scope).
        // The old upload.x.com/1.1 endpoint does not accept OAuth2 user tokens.
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $category = $ext === 'gif' ? 'tweet_gif' : 'tweet_image';
        $response = Http::withToken($bearerToken)
            ->timeout(120)
            ->attach('media', fopen($filePath, 'r'), basename($filePath))
            ->post('https://api.x.com/2/media/upload', ['media_category' => $category]);

        if ($response->failed()) {
            throw new \Exception("Image upload failed: " . $response->body());
        }
        $mediaId = $response->json('data.id');
        if (!$mediaId) {
            throw new \Exception("Image upload missing media id: " . $response->body());
        }
        return (string) $mediaId;
    }

    private function uploadVideo($filePath, $bearerToken)
    {
        // X API v2 chunked upload: initialize -> append (4 MB chunks) -> finalize -> poll status.
        $base = 'https://api.x.com/2/media/upload';
        $init = Http::withToken($bearerToken)
            ->timeout(60)
            ->asJson()
            ->post($base . '/initialize', [
                'media_type' => 'video/mp4',
                'total_bytes' => filesize($filePath),
                'media_category' => 'tweet_video',
            ]);
        $mediaId = $init->json('data.id');
        if ($init->failed() || !$mediaId) {
            throw new \Exception("Video upload initialize failed: " . $init->body());
        }

        $handle = fopen($filePath, 'rb');
        $segmentIndex = 0;
        try {
            while (!feof($handle)) {
                $chunk = fread($handle, 4 * 1024 * 1024);
                if ($chunk === false || $chunk === '') {
                    break;
                }
                $resp = Http::withToken($bearerToken)
                    ->timeout(120)
                    ->attach('media', $chunk, 'chunk' . $segmentIndex . '.mp4')
                    ->post($base . '/' . $mediaId . '/append', ['segment_index' => $segmentIndex]);
                if ($resp->failed()) {
                    throw new \Exception("Video upload append {$segmentIndex} failed: " . $resp->body());
                }
                $segmentIndex++;
            }
        } finally {
            fclose($handle);
        }

        $final = Http::withToken($bearerToken)->timeout(60)->post($base . '/' . $mediaId . '/finalize');
        if ($final->failed()) {
            throw new \Exception("Video upload finalize failed: " . $final->body());
        }

        $info = $final->json('data.processing_info');
        $tries = 0;
        while (is_array($info) && in_array($info['state'] ?? '', ['pending', 'in_progress'], true) && $tries < 40) {
            sleep(max(1, min(10, (int) ($info['check_after_secs'] ?? 3))));
            $status = Http::withToken($bearerToken)
                ->timeout(30)
                ->get($base, ['command' => 'STATUS', 'media_id' => $mediaId]);
            $info = $status->json('data.processing_info');
            $tries++;
        }
        if (is_array($info) && ($info['state'] ?? '') === 'failed') {
            throw new \Exception("Video processing failed: " . json_encode($info));
        }
        return (string) $mediaId;
    }

    private function postTweet($status, $mediaIds = [], $bearerToken)
    {
        $url = "https://api.x.com/2/tweets";

        $payload = ['text' => $status];

        if (!empty($mediaIds)) {
            $payload['media'] = ['media_ids' => $mediaIds];
        }

        $response = Http::withToken($bearerToken)
            ->post($url, $payload);

        if ($response->failed()) {
            throw new \Exception("Tweet failed: " . $response->body());
        }

        $data = $response->json();
        return $data['data']['id'] ?? null;
    }

}
