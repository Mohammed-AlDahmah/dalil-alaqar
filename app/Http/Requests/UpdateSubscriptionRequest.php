<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'string', 'in:active,expired,cancelled,pending'],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.max' => 'الملاحظات يجب ألا تتجاوز 1000 حرف',
            'status.in' => 'الحالة غير صحيحة',
        ];
    }
}
