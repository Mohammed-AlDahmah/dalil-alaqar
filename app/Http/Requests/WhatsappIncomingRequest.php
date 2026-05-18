<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WhatsappIncomingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from' => ['required', 'string', 'regex:/^\+?[0-9]{7,15}$/'],
            'sender_name' => ['required', 'string', 'min:1', 'max:255'],
            'body' => ['required', 'string', 'min:1', 'max:4096'],
            'office_id' => ['required', 'integer', 'exists:offices,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'from.required' => 'رقم المرسل مطلوب',
            'from.regex' => 'رقم المرسل غير صالح',
            'sender_name.required' => 'اسم المرسل مطلوب',
            'body.required' => 'نص الرسالة مطلوب',
            'body.max' => 'نص الرسالة يجب ألا يتجاوز 4096 حرفاً',
            'office_id.required' => 'معرف المكتب مطلوب',
            'office_id.exists' => 'المكتب المحدد غير موجود',
        ];
    }
}
