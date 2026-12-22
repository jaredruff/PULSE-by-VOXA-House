<?php

namespace App\Services\Platform;

use App\Models\SocialAccount;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * TikTok API helpers needed for TikTok's Content Posting API review:
 * the creator info check, the user profile, the video list and the
 * per-post options (privacy, interactions, content disclosure, consent).
 */
class TiktokApi
{
    const BASE = 'https://open.tiktokapis.com/v2/';
    const PLATFORM_ID = 5;

    const PRIVACY_LABELS = [
        'PUBLIC_TO_EVERYONE'    => 'Everyone',
        'MUTUAL_FOLLOW_FRIENDS' => 'Friends',
        'FOLLOWER_OF_CREATOR'   => 'Followers',
        'SELF_ONLY'             => 'Only me',
    ];

    /** A usable access token, refreshed first when it has expired. */
    public static function token(SocialAccount $account): ?string
    {
        if ($account->expired_at && now()->greaterThanOrEqualTo($account->expired_at) && $account->refresh_token) {
            return (new Tiktok())->refreshAccessToken($account) ?? $account->access_token;
        }
        return $account->access_token;
    }

    protected static function result($response): array
    {
        $json = $response->json() ?? [];
        $code = $json['error']['code'] ?? ($response->successful() ? 'ok' : 'http_' . $response->status());
        if ($code !== 'ok') {
            return ['ok' => false, 'code' => $code, 'message' => ($json['error']['message'] ?? '') ?: 'TikTok request failed.', 'data' => []];
        }
        return ['ok' => true, 'code' => 'ok', 'message' => '', 'data' => $json['data'] ?? []];
    }

    protected static function failed(string $what, \Throwable $th): array
    {
        Log::error('TikTok ' . $what . ' error: ' . $th->getMessage());
        return ['ok' => false, 'code' => 'exception', 'message' => 'Could not reach TikTok. Please try again.', 'data' => []];
    }

    /** Query Creator Info. TikTok requires this before every post. */
    public static function creatorInfo(string $accessToken): array
    {
        try {
            $response = Http::withToken($accessToken)->acceptJson()->timeout(20)
                ->withBody('{}', 'application/json')
                ->post(self::BASE . 'post/publish/creator_info/query/');
            return self::result($response);
        } catch (\Throwable $th) {
            return self::failed('creator info', $th);
        }
    }

    public static function userInfo(string $accessToken): array
    {
        $fields = 'open_id,avatar_url,display_name,bio_description,profile_deep_link,is_verified,username,follower_count,following_count,likes_count,video_count';
        try {
            $response = Http::withToken($accessToken)->acceptJson()->timeout(20)
                ->get(self::BASE . 'user/info/', ['fields' => $fields]);
            $result = self::result($response);
            $result['data'] = $result['data']['user'] ?? [];
            return $result;
        } catch (\Throwable $th) {
            return self::failed('user info', $th);
        }
    }

    public static function videoList(string $accessToken, $cursor = null, int $max = 20): array
    {
        $fields = 'id,title,video_description,cover_image_url,share_url,create_time,duration,view_count,like_count,comment_count,share_count';
        $body = ['max_count' => $max];
        if ($cursor) {
            $body['cursor'] = (int) $cursor;
        }
        try {
            $response = Http::withToken($accessToken)->acceptJson()->timeout(20)
                ->post(self::BASE . 'video/list/?fields=' . $fields, $body);
            return self::result($response);
        } catch (\Throwable $th) {
            return self::failed('video list', $th);
        }
    }

    /**
     * post_info options for one TikTok post. Always runs the creator info check first.
     * $input is the "tiktok" part of the post form. Without it (scheduled posts run by
     * the cron, republish) the safest choice is used: Only me, interactions off.
     */
    public static function postOptions(string $accessToken, ?array $input = null): array
    {
        if ($input === null) {
            $input = request()->input('tiktok');
            $input = is_array($input) ? $input : null;
        }

        $info = self::creatorInfo($accessToken);
        if (!$info['ok']) {
            throw new \Exception('TikTok creator check failed: ' . $info['message']);
        }
        $creator = $info['data'];
        $allowed = $creator['privacy_level_options'] ?? [];

        if ($input === null) {
            if (!in_array('SELF_ONLY', $allowed, true)) {
                throw new \Exception('This TikTok account cannot post privately. Post it from the post form and choose who can view it.');
            }
            return [
                'privacy_level'        => 'SELF_ONLY',
                'disable_comment'      => true,
                'disable_duet'         => true,
                'disable_stitch'       => true,
                'brand_content_toggle' => false,
                'brand_organic_toggle' => false,
            ];
        }

        $privacy = (string) ($input['privacy_level'] ?? '');
        if (!in_array($privacy, $allowed, true)) {
            throw new \Exception('Choose who can view this TikTok video.');
        }
        $disclose  = !empty($input['disclose']);
        $yourBrand = $disclose && !empty($input['your_brand']);
        $branded   = $disclose && !empty($input['branded']);
        if ($disclose && !$yourBrand && !$branded) {
            throw new \Exception('You need to indicate if your content promotes yourself, a third party, or both.');
        }
        if ($branded && $privacy === 'SELF_ONLY') {
            throw new \Exception('Branded content visibility cannot be set to private.');
        }
        if (empty($input['consent'])) {
            throw new \Exception("Please agree to TikTok's Music Usage Confirmation before posting.");
        }

        return [
            'privacy_level'        => $privacy,
            'disable_comment'      => !(!empty($input['allow_comment']) && empty($creator['comment_disabled'])),
            'disable_duet'         => !(!empty($input['allow_duet']) && empty($creator['duet_disabled'])),
            'disable_stitch'       => !(!empty($input['allow_stitch']) && empty($creator['stitch_disabled'])),
            'brand_content_toggle' => $branded,
            'brand_organic_toggle' => $yourBrand,
        ];
    }
}
