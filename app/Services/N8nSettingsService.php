<?php

namespace App\Services;

use App\Models\N8nSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class N8nSettingsService
{
    /**
     * Retrieve the single N8nSetting record.
     */
    public function getSettings(): ?N8nSetting
    {
        return N8nSetting::first();
    }

    /**
     * Validate and store n8n settings using updateOrCreate pattern.
     */
    public function saveSettings(array $data): N8nSetting
    {
        $settings = N8nSetting::first();

        $attributes = [
            'whatsapp_webhook_url' => $data['whatsapp_webhook_url'] ?? null,
            'in_app_webhook_url' => $data['in_app_webhook_url'] ?? null,
            'is_enabled' => $data['is_enabled'] ?? false,
            'updated_by' => auth()->id(),
        ];

        // Only update api_key if provided (avoid overwriting with null on edit)
        if (!empty($data['api_key'])) {
            $attributes['api_key'] = $data['api_key'];
        }

        if ($settings) {
            $settings->update($attributes);
        } else {
            $attributes['created_by'] = auth()->id();
            $settings = N8nSetting::create($attributes);
        }

        return $settings->fresh();
    }

    /**
     * Test connection to a webhook URL via HTTP GET with 10s timeout.
     * Returns status and response time.
     */
    public function testConnection(string $webhookUrl): array
    {
        $startTime = microtime(true);

        try {
            $response = Http::timeout(10)->get($webhookUrl);
            $responseTime = round((microtime(true) - $startTime) * 1000);

            if ($response->successful()) {
                $this->updateTestStatus('success');

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'response_time_ms' => $responseTime,
                ];
            }

            $this->updateTestStatus('failed');

            return [
                'success' => false,
                'status' => $response->status(),
                'response_time_ms' => $responseTime,
                'error' => 'HTTP ' . $response->status(),
            ];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $responseTime = round((microtime(true) - $startTime) * 1000);
            $this->updateTestStatus('failed');

            Log::warning('n8n connection test failed', [
                'webhook_url' => $webhookUrl,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => null,
                'response_time_ms' => $responseTime,
                'error' => 'انتهاء المهلة أو عنوان غير قابل للوصول',
            ];
        } catch (\Exception $e) {
            $responseTime = round((microtime(true) - $startTime) * 1000);
            $this->updateTestStatus('failed');

            Log::error('n8n connection test error', [
                'webhook_url' => $webhookUrl,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => null,
                'response_time_ms' => $responseTime,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Return decrypted API key (the model uses 'encrypted' cast so just access the attribute).
     */
    public function getDecryptedApiKey(): ?string
    {
        $settings = $this->getSettings();

        return $settings?->api_key;
    }

    /**
     * Check if n8n integration is active.
     */
    public function isEnabled(): bool
    {
        $settings = $this->getSettings();

        return $settings?->is_enabled ?? false;
    }

    /**
     * Get the WhatsApp webhook URL from settings.
     */
    public function getWhatsappWebhookUrl(): ?string
    {
        $settings = $this->getSettings();

        return $settings?->whatsapp_webhook_url;
    }

    /**
     * Get the in-app chat webhook URL from settings.
     */
    public function getInAppWebhookUrl(): ?string
    {
        $settings = $this->getSettings();

        return $settings?->in_app_webhook_url;
    }

    /**
     * Get the configured welcome message or return the default.
     */
    public function getWelcomeMessage(): string
    {
        $settings = $this->getSettings();

        $message = $settings?->welcome_message;

        return !empty($message) ? $message : 'مرحباً بك! كيف يمكنني مساعدتك اليوم؟';
    }

    /**
     * Update the last test status in the settings record.
     */
    protected function updateTestStatus(string $status): void
    {
        $settings = N8nSetting::first();

        if ($settings) {
            $settings->update([
                'last_tested_at' => now(),
                'last_test_status' => $status,
            ]);
        }
    }
}
