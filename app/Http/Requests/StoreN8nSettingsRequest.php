<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreN8nSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'whatsapp_webhook_url' => ['nullable', 'url', 'max:2048', 'starts_with:https://'],
            'in_app_webhook_url' => ['nullable', 'url', 'max:2048', 'starts_with:https://'],
            'api_key' => ['required', 'string', 'min:20', 'max:128'],
            'is_enabled' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'whatsapp_webhook_url.url' => 'عنوان Webhook واتساب غير صالح',
            'whatsapp_webhook_url.starts_with' => 'عنوان Webhook واتساب يجب أن يبدأ بـ https://',
            'whatsapp_webhook_url.max' => 'عنوان Webhook واتساب يجب ألا يتجاوز 2048 حرفاً',
            'in_app_webhook_url.url' => 'عنوان Webhook الشات الداخلي غير صالح',
            'in_app_webhook_url.starts_with' => 'عنوان Webhook الشات الداخلي يجب أن يبدأ بـ https://',
            'in_app_webhook_url.max' => 'عنوان Webhook الشات الداخلي يجب ألا يتجاوز 2048 حرفاً',
            'api_key.required' => 'مفتاح API مطلوب',
            'api_key.min' => 'مفتاح API يجب أن يكون 20 حرفاً على الأقل',
            'api_key.max' => 'مفتاح API يجب ألا يتجاوز 128 حرفاً',
            'is_enabled.required' => 'حالة التفعيل مطلوبة',
            'is_enabled.boolean' => 'حالة التفعيل يجب أن تكون صح أو خطأ',
        ];
    }
}
