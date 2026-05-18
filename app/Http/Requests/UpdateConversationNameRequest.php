<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConversationNameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الضيف مطلوب',
            'name.string' => 'اسم الضيف يجب أن يكون نصاً',
            'name.min' => 'اسم الضيف يجب ألا يقل عن حرف واحد',
            'name.max' => 'اسم الضيف يجب ألا يتجاوز 100 حرف',
        ];
    }
}
