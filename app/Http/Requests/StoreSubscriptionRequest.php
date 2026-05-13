<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'office_id' => ['required', 'integer', 'exists:offices,id'],
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'billing_period' => ['required', 'string', 'in:trial,monthly,quarterly,semi_annual,annual'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'office_id.required' => 'المكتب مطلوب',
            'office_id.exists' => 'المكتب المحدد غير موجود',
            'plan_id.required' => 'الباقة مطلوبة',
            'plan_id.exists' => 'الباقة المحددة غير موجودة',
            'billing_period.required' => 'فترة الدفع مطلوبة',
            'billing_period.in' => 'فترة الدفع غير صحيحة',
            'notes.max' => 'الملاحظات يجب ألا تتجاوز 1000 حرف',
        ];
    }
}
