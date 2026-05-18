<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendChatMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_id' => ['required', 'string', 'max:64'],
            'guest_name' => ['required', 'string', 'min:2', 'max:50'],
            'guest_phone' => ['required', 'string', 'regex:/^\+?[0-9]{7,15}$/'],
            'body' => ['required', 'string', 'min:1', 'max:2000'],
            'office_id' => ['nullable', 'integer', 'exists:offices,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'session_id.required' => 'معرف الجلسة مطلوب',
            'guest_name.required' => 'الاسم مطلوب',
            'guest_name.min' => 'الاسم يجب أن يكون حرفين على الأقل',
            'guest_name.max' => 'الاسم يجب ألا يتجاوز 50 حرفاً',
            'guest_phone.required' => 'رقم الهاتف مطلوب',
            'guest_phone.regex' => 'رقم الهاتف غير صالح',
            'body.required' => 'نص الرسالة مطلوب',
            'body.max' => 'نص الرسالة يجب ألا يتجاوز 2000 حرف',
            'office_id.exists' => 'المكتب المحدد غير موجود',
        ];
    }
}
