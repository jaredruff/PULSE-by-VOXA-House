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
        $this->refreshToken();
        $this->socialAccountUpdate();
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
}
