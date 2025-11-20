<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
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
     * Override report to always send a notification after reporting.
     */
    public function report(Throwable $e): void
    {
        parent::report($e);

        try {
            $this->sendNotification($e);
        } catch (Throwable $_) {
            // avoid bubbling notification errors back into the exception handler
        }
    }

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (ModelNotFoundException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Record not found.',
                ], 404);
            }
        });

        // Handle other API exceptions globally
        $this->renderable(function (Throwable $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 500);
            }
        });
    }

    /**
     * Send notification for errors/exceptions.
     * Implement email, Slack, or other channels here.
     */
    public function sendNotification(Throwable $e): void
    {
        Log::error($e->getMessage());
        // implelement email, slack, or other notification channels here
    }
}
