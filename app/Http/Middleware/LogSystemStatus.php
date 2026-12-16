<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogSystemStatus
{
    /**
     * Log HTTP errors (4xx/5xx) and slow requests to system-status.log.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startedAt = microtime(true);

        $response = $next($request);

        $status = $response->getStatusCode();
        $durationMs = (int) round((microtime(true) - $startedAt) * 1000);
        $user = $request->user();

        $context = [
            'status' => $status,
            'method' => $request->method(),
            'path' => '/' . ltrim($request->path(), '/'),
            'user' => $user ? "{$user->email} ({$user->role})" : 'guest',
            'ip' => $request->ip(),
            'duration_ms' => $durationMs,
        ];

        if ($status >= 500) {
            Log::channel('system_status')->error("HTTP {$status} Server Error", $context);
        } elseif ($status >= 400) {
            Log::channel('system_status')->warning("HTTP {$status} Client/Access Issue", $context);
        } elseif ($durationMs >= 1000) {
            Log::channel('system_status')->warning('Slow Request Detected', $context);
        }

        return $response;
    }
}
