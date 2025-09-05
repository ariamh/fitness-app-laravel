<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RequestDebugLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('INCOMING REQUEST =================================');
        Log::info('Path: ' . $request->path());
        Log::info('Origin: ' . $request->header('Origin'));
        Log::info('Headers: ' . json_encode($request->headers->all()));
        Log::info('Cookies: ' . json_encode($request->cookies->all()));
        Log::info('Session driver: ' . config('session.driver'));
        Log::info('Session domain: ' . config('session.domain'));
        Log::info('Sanctum stateful domains: ' . json_encode(config('sanctum.stateful')));
        Log::info('===========================================');

        return $next($request);
    }
}
