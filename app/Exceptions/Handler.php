<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            $request = app()->runningInConsole() ? null : request();
            $user = $request?->user();

            Log::channel('system_status')->error('Unhandled Exception: ' . get_class($e), [
                'message' => $e->getMessage(),
                'location' => basename($e->getFile()) . ':' . $e->getLine(),
                'url' => $request ? $request->method() . ' ' . $request->fullUrl() : 'CLI',
                'user' => $user ? "{$user->email} ({$user->role})" : 'guest/cli',
            ]);
        });
    }
}
