<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response with uniform JSON formatting for API requests.
     */
    public function render($request, Throwable $e)
    {
        // Handle CSRF Token Mismatch (419 Page Expired) gracefully on web pages
        if ($e instanceof TokenMismatchException) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Sesi Anda telah kedaluwarsa. Silakan refresh halaman dan coba kembali.'
                ], 419);
            }

            return redirect()->route('login')
                ->with('error', 'Sesi Anda telah berakhir karena halaman terbuka terlalu lama. Silakan login kembali.');
        }
        if ($request->is('api/*') || $request->expectsJson()) {
            if ($e instanceof ValidationException) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Validation error',
                    'errors'  => $e->errors(),
                ], 422);
            }

            if ($e instanceof InvalidStatusTransitionException || $e instanceof InvalidTrackingEventException) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage(),
                ], 422);
            }

            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Unauthenticated. Invalid or expired token.',
                ], 401);
            }

            if ($e instanceof AuthorizationException || $e instanceof AccessDeniedHttpException) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage() ?: 'Forbidden. You do not have permission to access this resource.',
                ], 403);
            }

            if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'The requested resource was not found.',
                ], 404);
            }

            if ($e instanceof HttpException) {
                return response()->json([
                    'status'  => 'error',
                    'message' => $e->getMessage() ?: 'HTTP Exception occurred.',
                ], $e->getStatusCode());
            }

            // Generic / Server Error
            $statusCode = 500;
            $response = [
                'status'  => 'error',
                'message' => 'An unexpected internal server error occurred.',
            ];

            if (config('app.debug')) {
                $response['debug_message'] = $e->getMessage();
                $response['exception'] = get_class($e);
                $response['file'] = $e->getFile();
                $response['line'] = $e->getLine();
            }

            return response()->json($response, $statusCode);
        }

        return parent::render($request, $e);
    }
}
