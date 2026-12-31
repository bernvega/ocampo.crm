<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CsrfDebugMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    
        Log::channel('single')->info('CSRF DEBUG', [

            'path' => $request->path(),
            'method' => $request->method(),
            'has_token' => $request->hasHeader('X-CSRF-TOKEN'),
            'token_value' => $request->header('X-CSRF-TOKEN'),
            'session_token' => session()->token(),

            'time' => now()->toDateTimeString(),

            'url' => $request->fullUrl(),

            'method' => $request->method(),

            'session_id' => session()->getId(),

            'session_token' => session()->token(),

            'header_x_csrf_token' => $request->header('X-CSRF-TOKEN'),

            'header_x_xsrf_token' => $request->header('X-XSRF-TOKEN'),

            'cookie_xsrf_token' => $request->cookie('XSRF-TOKEN'),

            'session_cookie_name' => config('session.cookie'),

            'session_cookie_value' => $request->cookie(config('session.cookie')),

            'user_id' => auth()->id(),

            'ip' => $request->ip(),

            'user_agent' => $request->userAgent(),

        ]);

        return $next($request);    

    }
}
