<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        // Exceptions that should not be reported
    ];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register()
    {
        $this->reportable(function (Throwable $e) {
            // Custom reporting logic
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        });
    }

    public function render($request, Throwable $exception)
    {
        // Handle API exceptions
        if ($request->expectsJson()) {
            return $this->handleApiException($request, $exception);
        }

        // Handle admin area exceptions
        if ($request->is('admin/*')) {
            return $this->handleAdminException($request, $exception);
        }

        return parent::render($request, $exception);
    }

    protected function handleApiException($request, Throwable $exception)
    {
        if ($exception instanceof AuthenticationException) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        if ($exception instanceof ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $exception->errors()
            ], 422);
        }

        if ($exception instanceof ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found.'
            ], 404);
        }

        if ($exception instanceof HttpException) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage()
            ], $exception->getStatusCode());
        }

        // Log unexpected errors
        \Log::error('API Exception: ' . $exception->getMessage(), [
            'exception' => $exception,
            'url' => $request->fullUrl(),
            'ip' => $request->ip()
        ]);

        return response()->json([
            'success' => false,
            'message' => config('app.debug') ? $exception->getMessage() : 'Internal server error.'
        ], 500);
    }

    protected function handleAdminException($request, Throwable $exception)
    {
        if ($exception instanceof AuthenticationException) {
            return redirect()->route('admin.login');
        }

        if ($exception instanceof ModelNotFoundException) {
            return response()->view('admin.errors.404', [], 404);
        }

        if ($exception instanceof HttpException) {
            if ($exception->getStatusCode() === 403) {
                return response()->view('admin.errors.403', [], 403);
            }
            if ($exception->getStatusCode() === 404) {
                return response()->view('admin.errors.404', [], 404);
            }
            if ($exception->getStatusCode() === 500) {
                return response()->view('admin.errors.500', [], 500);
            }
        }

        // Log admin errors
        \Log::error('Admin Exception: ' . $exception->getMessage(), [
            'exception' => $exception,
            'url' => $request->fullUrl(),
            'user' => auth()->id()
        ]);

        return parent::render($request, $exception);
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        if ($request->is('admin/*')) {
            return redirect()->guest(route('admin.login'));
        }

        return redirect()->guest(route('login'));
    }
}
