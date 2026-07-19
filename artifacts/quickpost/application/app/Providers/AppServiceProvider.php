<?php

namespace App\Providers;

use App\Models\User;
use App\Lib\Searchable;
use App\Models\Deposit;
use App\Models\Frontend;
use App\Models\Language;
use App\Constants\Status;
use Illuminate\Http\Request;
use App\Models\ActionPlanSubmission;
use App\Models\SupportTicket;
use App\Models\UserNotification;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\RateLimiter;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use SocialiteProviders\Manager\SocialiteWasCalled;
use SocialiteProviders\Instagram\Provider as InstagramProvider;
use SocialiteProviders\TikTok\Provider as TiktokProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Builder::mixin(new Searchable);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(function (SocialiteWasCalled $event) {
            $event->extendSocialite('instagram', InstagramProvider::class);
            $event->extendSocialite('tiktok', TiktokProvider::class);
        });

        // Compatibility shim: this vendor app's SQL was written for MySQL and uses
        // MySQL-only date functions (e.g. MONTHNAME()) in a few raw queries. We run
        // on SQLite here, so register equivalent user-defined functions.
        if (DB::connection()->getDriverName() === 'sqlite') {
            $pdo = DB::connection()->getPdo();
            $pdo->sqliteCreateFunction('MONTHNAME', function ($date) {
                $ts = strtotime((string) $date);
                return $ts ? date('F', $ts) : null;
            }, 1);
            $pdo->sqliteCreateFunction('DAYNAME', function ($date) {
                $ts = strtotime((string) $date);
                return $ts ? date('l', $ts) : null;
            }, 1);
            $pdo->sqliteCreateFunction('MONTH', function ($date) {
                $ts = strtotime((string) $date);
                return $ts ? (int) date('n', $ts) : null;
            }, 1);
            $pdo->sqliteCreateFunction('YEAR', function ($date) {
                $ts = strtotime((string) $date);
                return $ts ? (int) date('Y', $ts) : null;
            }, 1);
            $pdo->sqliteCreateFunction('DAY', function ($date) {
                $ts = strtotime((string) $date);
                return $ts ? (int) date('j', $ts) : null;
            }, 1);
        }

        // Guard: on a fresh install, `php artisan migrate` boots this provider
        // before the `general_settings` table (and other app tables) exist.
        // Skip the settings/view-sharing setup in that case so migrations can run.
        if (!Schema::hasTable('general_settings')) {
            return;
        }

        // Idempotent data-patch: ensure TikTok exists in socialite_credentials.
        // Runs on every boot but only writes when the key is absent, so it is
        // safe to leave in place forever (no-op after the first run).
        try {
            $gs = \App\Models\GeneralSetting::first();
            if ($gs) {
                $creds = is_string($gs->socialite_credentials)
                    ? json_decode($gs->socialite_credentials, true)
                    : (array) $gs->socialite_credentials;
                if (!isset($creds['tiktok'])) {
                    $creds['tiktok'] = ['client_id' => '', 'client_secret' => '', 'status' => 0];
                    $gs->socialite_credentials = $creds;
                    $gs->save();
                    Cache::forget('GeneralSetting');
                }
            }
        } catch (\Throwable $e) {
            // Do not break boot if patch fails (e.g. during migrations).
        }

        $general = gs();
        $activeTemplate = activeTemplate();
        $viewShare['general'] = $general;
        $viewShare['activeTemplate'] = $activeTemplate;
        $viewShare['activeTemplateTrue'] = activeTemplate(true);
        $viewShare['language'] = Language::all();
        $viewShare['emptyMessage'] = 'No data';
        view()->share($viewShare);


        view()->composer('admin.support.tickets', function ($view) {
            $view->with([
                'pendingTicketCount'         => SupportTicket::whereIN('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count(),
            ]);
        });
        view()->composer('admin.components.sidenav', function ($view) {
            $view->with([
                'bannedUsersCount'           => User::banned()->count(),
                'emailUnverifiedUsersCount' => User::emailUnverified()->count(),
                'mobileUnverifiedUsersCount'   => User::mobileUnverified()->count(),
                'pendingTicketCount'         => SupportTicket::whereIN('status', [Status::TICKET_OPEN, Status::TICKET_REPLY])->count(),
                'pendingDepositsCount'    => Deposit::pending()->count(),
                'newActionPlanCount'      => ActionPlanSubmission::where('lead_status', ActionPlanSubmission::LEAD_STATUS_NEW)->count(),
            ]);
        });

        view()->composer('admin.components.topnav', function ($view) {
            $view->with([
                'adminNotifications'=>AdminNotification::where('read_status', Status::NO)->with('user')->orderBy('id','desc')->take(10)->get(),
                'adminNotificationCount'=>AdminNotification::where('read_status', Status::NO)->count(),
            ]);
        });

        view()->composer('includes.seo', function ($view) {
            $seo = Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        if($general->force_ssl){
            URL::forceScheme('https');
        }

        // Use the same preset-folder-aware fallback as activeTemplate() so the
        // public site never crashes when a designated theme has no preset folder yet.
        $templateSlug = activeTemplateName();
        if (!is_dir(resource_path('views/presets/' . $templateSlug))) {
            $templateSlug = 'default';
        }
        View::addNamespace('Template',resource_path('views/presets/'.$templateSlug));
        View::addNamespace('Admin',resource_path('views/admin'));
        View::addNamespace('UserTemplate',resource_path('views/presets/'.$templateSlug.'/user'));

        Paginator::useBootstrapFive();

        // Admin Directive
        Blade::directive('adminHas', function ($expression) {
            return "<?php if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->hasPermission($expression)): ?>";
        });

        Blade::directive('endadminHas', function () {
            return "<?php endif; ?>";
        });

        Blade::directive('adminHasAny', function ($expression) {
            return "<?php if(auth()->guard('admin')->check() && collect($expression)->some(fn(\$perm) => auth()->guard('admin')->user()->hasPermission(\$perm))): ?>";
        });

        Blade::directive('endadminHasAny', function () {
            return "<?php endif; ?>";
        });


        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });


    }
}
