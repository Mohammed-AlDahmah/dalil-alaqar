<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Support\Facades\Log;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SetLocale;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
            $middleware->web(append: [
            SetLocale::class,
            HandleInertiaRequests::class,
        ]);

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'check.admin.user' => \App\Http\Middleware\CheckAdminUser::class,
            'check.office.user' => \App\Http\Middleware\CheckOfficeUser::class,
            'verify.n8n.api.key' => \App\Http\Middleware\VerifyN8nApiKey::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            // Only handle API routes (api/* and office/*)
            if (!$request->is('api/*') && !$request->is('office/*')) {
                return null;
            }

            // Log full exception details internally for debugging
            Log::error('API Exception', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Handle ValidationException — return field errors
            if ($e instanceof ValidationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $e->errors(),
                ], 422);
            }

            // Handle AuthenticationException — generic message (no email/password distinction)
            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بالوصول. يرجى تسجيل الدخول',
                ], 401);
            }

            // Handle ModelNotFoundException — generic not found
            if ($e instanceof ModelNotFoundException) {
                return response()->json([
                    'success' => false,
                    'message' => 'المورد المطلوب غير موجود',
                ], 404);
            }

            // Handle AuthorizationException — generic forbidden
            if ($e instanceof AuthorizationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بهذا الإجراء',
                ], 403);
            }

            // Handle ThrottleRequestsException — rate limit with Retry-After
            if ($e instanceof ThrottleRequestsException) {
                $retryAfter = $e->getHeaders()['Retry-After'] ?? 60;
                return response()->json([
                    'success' => false,
                    'message' => "تم تجاوز الحد المسموح من الطلبات. يرجى المحاولة بعد {$retryAfter} ثانية",
                ], 429)->withHeaders($e->getHeaders());
            }

            // All other exceptions — generic server error
            // NEVER expose $e->getMessage() to the client
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ في الخادم. يرجى المحاولة لاحقاً',
            ], 500);
        });
    })->create();
