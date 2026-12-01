<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ThrottleVisitors
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldBypass($request)) {
            return $next($request);
        }

        $limit = max(1, (int) (gs('visitor_request_limit') ?: 60));
        $windowMinutes = max(1, (int) (gs('visitor_time_minutes') ?: 1));
        $lockoutMinutes = max(1, (int) (gs('visitor_lock_minutes') ?: 1));
        $key = $this->throttleKey($request);
        $lockKey = $key . ':lock';

        if (Cache::has($lockKey)) {
            $retryAfter = Cache::get($lockKey);
            abort(429, __('Too many requests. Please try again in :seconds seconds.', ['seconds' => $retryAfter]));
        }

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            RateLimiter::clear($key);
            Cache::put($lockKey, $lockoutMinutes * 60, now()->addMinutes($lockoutMinutes));
            abort(429, __('Too many requests. Please try again in :seconds seconds.', ['seconds' => $lockoutMinutes * 60]));
        }

        RateLimiter::hit($key, $windowMinutes * 60);

        return $next($request);
    }

    protected function shouldBypass(Request $request): bool
    {
        return $request->is('admin') || $request->is('admin/*');
    }

    protected function throttleKey(Request $request): string
    {
        return 'visitor-throttle:' . getRealIP();
    }
}
