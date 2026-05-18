<?php

namespace App\Http\Middleware;

use App\Services\N8nSettingsService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class VerifyN8nApiKey
{
    /**
     * التحقق من مفتاح API الخاص بـ n8n في ترويسة الطلب
     */
    public function __construct(protected N8nSettingsService $settingsService) {}

    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-N8N-API-Key');
        $storedKey = $this->settingsService->getDecryptedApiKey();

        if (!$apiKey || !$storedKey || !hash_equals($storedKey, $apiKey)) {
            Log::warning('Unauthorized n8n webhook access attempt', [
                'ip' => $request->ip(),
                'path' => $request->path(),
                'timestamp' => now()->toISOString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'فشل المصادقة: مفتاح API غير صالح',
            ], 401);
        }

        Log::info('n8n webhook request processed', [
            'ip' => $request->ip(),
            'path' => $request->path(),
        ]);

        return $next($request);
    }
}
