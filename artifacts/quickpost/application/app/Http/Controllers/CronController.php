<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Post;
use App\Models\User;
use App\Lib\CurlRequest;
use App\Constants\Status;
use App\Models\SocialAccount;
use App\Models\Subscription;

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
        $this->socialAccountUpdate();
        $this->refreshToken();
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
        $accounts = SocialAccount::active()->whereNotNull('refresh_token')->get();

        foreach ($accounts as $account) {
            $serviceClass = $this->getServiceClassForAccount($account);
            if (!$serviceClass) {
                Log::warning("Refresh token skipped: Service class [{$serviceClass}] not found for platform [{$account->platform->name}] (Account ID: {$account->id})");
                continue;
            }
            $platform = new $serviceClass();

            if (in_array($account->platform_id, [Status::YOUTUBE,Status::LINKEDIN,Status::TWITTER,Status::TIKTOK], true)) {
                try {
                    $data = $platform->refreshAccessToken($account);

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
                foreach ($postSchedule->socialAccounts as $account) {
                    $platform = $account->platform;

                    $response = match ($platform->id) {
                        1 => (new \App\Services\Platform\Facebook())->publishPost($postSchedule, $account),
                        2 => (new \App\Services\Platform\Instagram())->publishPost($postSchedule, $account),
                        3 => (new \App\Services\Platform\Linkedin())->publishPost($postSchedule, $account),
                        4 => (new \App\Services\Platform\Twitter())->publishPost($postSchedule, $account),
                        5 => (new \App\Services\Platform\Tiktok())->publishPost($postSchedule, $account),
                        6 => (new \App\Services\Platform\Youtube())->publishPost($postSchedule, $account),
                        default => ['status' => 'error', 'message' => 'Unsupported platform']
                    };

                    $postSchedule->socialAccounts()->updateExistingPivot($account->id,
                        [
                            'status' => $response['status'] === 'success' ? 1 : 0,
                            'message' => $response['message'] ?? null,
                        ]
                    );

                    $user = $postSchedule->user;
                    if ($response['status'] == 'error') {
                        userNotification($postSchedule->user_id, $response['message'], urlPath('user.posts.index'));
                    }

                    if ($response['status'] == 'success') {
                        userNotification($postSchedule->user_id, "Scheduled post has been published successfully.", urlPath('user.posts.index'));

                        notify($user, 'SCHEDULE_POST', [
                            'post_title'        => $postSchedule->title,
                            'platform'        => $account->platform->name,
                            'profile_name'       => $account->profile_name,
                            'publish_time'   => now(),
                        ]);
                    }
                }

                $postSchedule->publish_date = now();
                $postSchedule->status = Status::POST_PUBLISHED;
                $postSchedule->is_schedule = Status::DISABLE;
                $postSchedule->schedule_time = null;
                $postSchedule->save();
            }
        }

        $general            = gs();
        $general->last_cron = now();
        $general->save();
    }
}
