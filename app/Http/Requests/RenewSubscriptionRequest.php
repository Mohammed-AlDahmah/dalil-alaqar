<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RenewSubscriptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'billing_period' => ['required', 'in:monthly,quarterly,semi_annual,annual'],
            'payment_method' => ['required', 'in:cash,bank_transfer'],
            'payment_proof' => ['required', 'image', 'mimes:jpeg,png,jpg,pdf', 'max:5120'], // 5MB
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'plan_id' => 'الباقة',
            'billing_period' => 'فترة الفوترة',
            'payment_method' => 'طريقة الدفع',
            'payment_proof' => 'إيصال الدفع',
            'notes' => 'ملاحظات',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'plan_id.required' => 'الباقة مطلوبة',
            'plan_id.exists' => 'الباقة المحددة غير موجودة',
            'billing_period.required' => 'فترة الفوترة مطلوبة',
            'billing_period.in' => 'فترة الفوترة غير صحيحة. الخيارات المتاحة: monthly, quarterly, semi_annual, annual',
            'payment_method.required' => 'طريقة الدفع مطلوبة',
            'payment_method.in' => 'طريقة الدفع غير صحيحة. الخيارات المتاحة: cash, bank_transfer',
            'payment_proof.required' => 'إيصال الدفع مطلوب',
            'payment_proof.image' => 'إيصال الدفع يجب أن يكون صورة',
            'payment_proof.mimes' => 'صيغة إيصال الدفع غير مدعومة. الصيغ المدعومة: jpeg, png, jpg, pdf',
            'payment_proof.max' => 'حجم إيصال الدفع يجب أن لا يتجاوز 5 ميجابايت',
        ];
    }
}
