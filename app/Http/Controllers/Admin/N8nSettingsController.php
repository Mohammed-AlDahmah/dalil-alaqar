<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreN8nSettingsRequest;
use App\Services\N8nSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class N8nSettingsController extends Controller
{
    public function __construct(
        protected N8nSettingsService $settingsService
    ) {
        $this->middleware('permission:n8n_settings.view')->only(['index']);
        $this->middleware('permission:n8n_settings.edit')->only(['store', 'testConnection']);
    }

    /**
     * Display the n8n settings page.
     */
    public function index(): Response
    {
        $settings = $this->settingsService->getSettings();

        return Inertia::render('Admin/N8nSettings/Index', [
            'settings' => $settings ? [
                'whatsapp_webhook_url' => $settings->whatsapp_webhook_url,
                'in_app_webhook_url' => $settings->in_app_webhook_url,
                'is_enabled' => $settings->is_enabled,
                'last_tested_at' => $settings->last_tested_at?->toISOString(),
                'last_test_status' => $settings->last_test_status,
            ] : null,
        ]);
    }

    /**
     * Save n8n settings.
     */
    public function store(StoreN8nSettingsRequest $request)
    {
        $this->settingsService->saveSettings($request->validated());

        return back()->with('success', 'تم حفظ إعدادات n8n بنجاح');
    }

    /**
     * Test connection to a webhook URL.
     */
    public function testConnection(Request $request): JsonResponse
    {
        $request->validate([
            'webhook_url' => ['required', 'url', 'starts_with:https://'],
        ]);

        $result = $this->settingsService->testConnection($request->input('webhook_url'));

        return response()->json($result);
    }
}
