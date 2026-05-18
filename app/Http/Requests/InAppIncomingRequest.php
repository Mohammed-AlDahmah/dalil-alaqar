<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InAppIncomingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
            'body' => ['required', 'string', 'min:1', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'conversation_id.required' => 'معرف المحادثة مطلوب',
            'conversation_id.integer' => 'معرف المحادثة يجب أن يكون رقماً صحيحاً',
            'conversation_id.exists' => 'المحادثة المحددة غير موجودة',
            'body.required' => 'نص الرسالة مطلوب',
            'body.max' => 'نص الرسالة يجب ألا يتجاوز 5000 حرف',
        ];
    }
}
