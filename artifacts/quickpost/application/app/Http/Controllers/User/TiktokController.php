<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Services\Platform\TiktokApi;
use Illuminate\Http\Request;

class TiktokController extends Controller
{
    protected function account($id)
    {
        return SocialAccount::where('user_id', auth()->id())
            ->where('platform_id', TiktokApi::PLATFORM_ID)
            ->findOrFail($id);
    }

    /** TikTok profile info and video list for one connected account. */
    public function profile(Request $request, $id)
    {
        $account = $this->account($id);
        $token   = TiktokApi::token($account);
        $none    = ['ok' => false, 'code' => 'no_token', 'message' => '', 'data' => []];
        $profile = $token ? TiktokApi::userInfo($token) : $none;
        $videos  = $token ? TiktokApi::videoList($token, $request->query('cursor')) : $none;
        // Expired or revoked access shows one plain "reconnect" message instead of TikTok's raw error.
        $authErrors = ['no_token', 'access_token_invalid', 'invalid_token', 'token_expired', 'http_401', 'scope_not_authorized', 'scope_permission_missed'];
        $reconnect  = in_array($profile['code'] ?? '', $authErrors, true) || in_array($videos['code'] ?? '', $authErrors, true);
        $pageTitle = 'TikTok Profile';
        return view('tiktok.profile', compact('pageTitle', 'account', 'profile', 'videos', 'reconnect'));
    }

    /** Creator info for the TikTok post settings on the post form (no secrets returned). */
    public function creatorInfo($id)
    {
        $account = $this->account($id);
        $token   = TiktokApi::token($account);
        if (!$token) {
            return response()->json(['ok' => false, 'message' => 'This TikTok account needs to be reconnected.']);
        }
        $info = TiktokApi::creatorInfo($token);
        if (!$info['ok']) {
            return response()->json(['ok' => false, 'code' => $info['code'], 'message' => 'TikTok says this account cannot post right now: ' . $info['message']]);
        }
        $data    = $info['data'];
        $options = [];
        foreach ($data['privacy_level_options'] ?? [] as $level) {
            $options[] = ['value' => $level, 'label' => TiktokApi::PRIVACY_LABELS[$level] ?? ucwords(strtolower(str_replace('_', ' ', $level)))];
        }
        return response()->json([
            'ok'               => true,
            'account_id'       => $account->id,
            'nickname'         => $data['creator_nickname'] ?? $account->profile_name,
            'username'         => $data['creator_username'] ?? '',
            'avatar'           => $data['creator_avatar_url'] ?? $account->profile_image,
            'privacy_options'  => $options,
            'comment_disabled' => (bool) ($data['comment_disabled'] ?? false),
            'duet_disabled'    => (bool) ($data['duet_disabled'] ?? false),
            'stitch_disabled'  => (bool) ($data['stitch_disabled'] ?? false),
            'max_duration'     => (int) ($data['max_video_post_duration_sec'] ?? 0),
        ]);
    }
}
