<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateSparkIntegration
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedToken = (string) config('services.spark.integration_secret', '');

        if (strlen($expectedToken) < 32) {
            return new JsonResponse([
                'error' => [
                    'code' => 'integration_not_configured',
                    'message' => 'The Spark integration is not configured.',
                ],
            ], 503);
        }

        $providedToken = (string) $request->bearerToken();

        if ($providedToken === '' || !hash_equals($expectedToken, $providedToken)) {
            return new JsonResponse([
                'error' => [
                    'code' => 'unauthorized',
                    'message' => 'A valid bearer token is required.',
                ],
            ], 401);
        }

        return $next($request);
    }
}