<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }

        $response = $next($request);

        if (isset($response->headers)) {
            $response->headers->remove('X-Powered-By');

            if (!$response->headers->has('X-Content-Type-Options')) {
                $response->headers->set('X-Content-Type-Options', 'nosniff');
            }
            if (!$response->headers->has('Referrer-Policy')) {
                $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
            }
            if (!$response->headers->has('Permissions-Policy')) {
                $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
            }
            if (!$response->headers->has('X-Frame-Options')) {
                $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
            }
            if ($request->isSecure() && !$response->headers->has('Strict-Transport-Security')) {
                $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
            }
        }

        return $response;
    }
}
