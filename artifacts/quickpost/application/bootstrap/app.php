<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\View;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using:function(){
            Route::namespace('App\Http\Controllers')->group(function(){
                Route::prefix('api')
                    ->middleware(['api'])
                    ->group(base_path('routes/api.php'));
                Route::middleware(['web'])
                    ->namespace('Admin')
                    ->prefix('admin')
                    ->name('admin.')
                    ->group(base_path('routes/admin.php'));

                    Route::middleware(['web', 'maintenance'])
                    ->namespace('Gateway')
                    ->prefix('ipn')
                    ->name('ipn.')
                    ->group(base_path('routes/ipn.php'));

                Route::middleware(['web', 'maintenance'])->prefix('user')->group(base_path('routes/user.php'));
                Route::middleware(['web', 'maintenance'])->group(base_path('routes/web.php'));
                Route::middleware(['api', 'spark.integration', 'throttle:120,1'])
                    ->prefix('integrations/spark/v1')
                    ->name('spark.integration.')
                    ->group(base_path('routes/spark.php'));

            });
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The app always runs behind Replit's shared reverse proxy, which
        // terminates TLS and forwards plain HTTP internally with
        // X-Forwarded-Proto/Host headers set. Without trusting it, Laravel
        // builds URLs (login form action, redirects) with scheme "http"
        // even though the public page is "https", which browsers block as
        // mixed content.
        $middleware->trustProxies(at: '*');

        $middleware->group('web',[
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\LanguageMiddleware::class,
        ]);

         $middleware->group('api', [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            'throttle:api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        $middleware->alias([
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'auth' => \App\Http\Middleware\Authenticate::class,
            'auth.api' => \App\Http\Middleware\AuthenticateApi::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'maintenance' => \App\Http\Middleware\MaintenanceMode::class,

            'admin' => \App\Http\Middleware\RedirectIfNotAdmin::class,
            'admin.guest' => \App\Http\Middleware\RedirectIfAdmin::class,
            'admin.permission' => \App\Http\Middleware\AdminPermission::class,
            'user.permission' => \App\Http\Middleware\UserPermission::class,

            'registration.status' => \App\Http\Middleware\AllowRegistration::class,
            'check.status' => \App\Http\Middleware\CheckStatus::class,
            'demo' => \App\Http\Middleware\Demo::class,
            'registration.complete' => \App\Http\Middleware\RegistrationStep::class,
            'plan.check' => \App\Http\Middleware\PlanChecker::class,
            'spark.integration' => \App\Http\Middleware\AuthenticateSparkIntegration::class,
        ]);

        $middleware->validateCsrfTokens(
            except: ['user/deposit','ipn*']
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function () {
            return request()->is('api/*') || request()->is('integrations/spark/*');
        });
        $exceptions->respond(function (Response $response) {
            $isLoginSubmission = request()->isMethod('post')
                && (request()->is('user/login') || request()->is('admin'));

            if ($response->getStatusCode() === 419 && $isLoginSubmission) {
                Log::warning('Login CSRF token mismatch', [
                    'path' => request()->path(),
                    'host' => request()->getHost(),
                    'has_session_cookie' => request()->hasCookie(config('session.cookie')),
                    'has_form_token' => request()->filled('_token'),
                    'has_header_token' => request()->hasHeader('X-CSRF-TOKEN')
                        || request()->hasHeader('X-XSRF-TOKEN'),
                    'session_driver' => config('session.driver'),
                    'session_connection' => config('session.connection'),
                ]);

                if (request()->hasSession()) {
                    request()->session()->invalidate();
                    request()->session()->regenerateToken();
                }

                $loginRoute = request()->is('admin') ? 'admin.login' : 'user.login';

                return redirect()->route($loginRoute)->withNotify([
                    ['error', 'Your login session expired and was refreshed. Please sign in again.'],
                ]);
            }

            if ($response->getStatusCode() === 401) {
                if (request()->is('api/*')) {
                    $notify[] = 'Unauthorized request';
                    return response()->json([
                        'remark' => 'unauthenticated',
                        'status' => 'error',
                        'message' => ['error' => $notify]
                    ]);
                }
            }

            return $response;
        });
    })->create();



