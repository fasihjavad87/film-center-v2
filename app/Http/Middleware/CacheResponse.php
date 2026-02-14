<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CacheResponse
{
    public function handle(Request $request, Closure $next, $ttl = 1440): Response
    {
        // فقط برای GET و کاربران مهمان
        if ($request->method() !== 'GET' || auth()->check()) {
            return $next($request);
        }

        $key = 'response:' . md5($request->fullUrl());

        // پارامتر برای force refresh
        if ($request->has('_refresh')) {
            Cache::forget($key);
        }

        // اگر کش موجود بود
        if (Cache::has($key)) {
            $cached = Cache::get($key);
            $response = response($cached['content']);

            // تنظیم هدرها
            foreach ($cached['headers'] as $name => $value) {
                $response->header($name, $value);
            }

            $response->header('X-Cache', 'HIT');
            return $response;
        }

        // اجرای درخواست
        $response = $next($request);

        // فقط صفحات موفق رو کش کن
        if ($response->getStatusCode() === 200) {
            $content = $response->getContent();
            $headers = $response->headers->all();

            Cache::put($key, [
                'content' => $content,
                'headers' => $headers,
                'cached_at' => now()
            ], now()->addMinutes($ttl));

            $response->header('X-Cache', 'MISS');
        }

        return $response;
    }
}
