<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadMultipleImagesRequest extends FormRequest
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
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'images.required' => 'الصور مطلوبة',
            'images.array' => 'الصور يجب أن تكون مصفوفة',
            'images.min' => 'يجب رفع صورة واحدة على الأقل',
            'images.max' => 'لا يمكن رفع أكثر من 10 صور في المرة الواحدة',
            'images.*.required' => 'كل صورة مطلوبة',
            'images.*.image' => 'كل ملف يجب أن يكون صورة',
            'images.*.mimes' => 'صيغة الصورة غير مدعومة. الصيغ المدعومة: jpeg, png, jpg, webp',
            'images.*.max' => 'حجم كل صورة يجب أن لا يتجاوز 5 ميجابايت',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'images' => 'الصور',
            'images.*' => 'الصورة',
        ];
    }
}
