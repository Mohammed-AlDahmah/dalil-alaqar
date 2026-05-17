<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReorderImagesRequest extends FormRequest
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
            'image_ids' => ['required', 'array'],
            'image_ids.*' => ['required', 'integer', 'exists:property_images,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'image_ids.required' => 'معرفات الصور مطلوبة',
            'image_ids.array' => 'معرفات الصور يجب أن تكون مصفوفة',
            'image_ids.*.required' => 'معرف الصورة مطلوب',
            'image_ids.*.integer' => 'معرف الصورة يجب أن يكون رقم صحيح',
            'image_ids.*.exists' => 'الصورة المحددة غير موجودة',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'image_ids' => 'معرفات الصور',
            'image_ids.*' => 'معرف الصورة',
        ];
    }
}
