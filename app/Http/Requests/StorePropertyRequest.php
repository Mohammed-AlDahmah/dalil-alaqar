<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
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
            'property_type_id' => ['required', 'exists:property_types,id'],
            'offer_type_id' => ['required', 'exists:offer_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'currency_id' => ['nullable', 'exists:currencies,id'],
            'price_negotiable' => ['boolean'],
            'governorate_id' => ['required', 'exists:governorates,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'neighborhood_id' => ['nullable', 'exists:neighborhoods,id'],
            'address' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'status' => ['nullable', 'in:available,reserved,sold,rented'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'property_type_id' => 'نوع العقار',
            'offer_type_id' => 'نوع العرض',
            'title' => 'العنوان',
            'description' => 'الوصف',
            'price' => 'السعر',
            'price_negotiable' => 'قابل للتفاوض',
            'governorate_id' => 'المحافظة',
            'district_id' => 'المديرية',
            'neighborhood_id' => 'الحي',
            'address' => 'العنوان التفصيلي',
            'latitude' => 'خط العرض',
            'longitude' => 'خط الطول',
            'status' => 'الحالة',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'property_type_id.required' => 'نوع العقار مطلوب',
            'property_type_id.exists' => 'نوع العقار المحدد غير موجود',
            'offer_type_id.required' => 'نوع العرض مطلوب',
            'offer_type_id.exists' => 'نوع العرض المحدد غير موجود',
            'price.min' => 'السعر يجب أن يكون أكبر من أو يساوي صفر',
            'governorate_id.required' => 'المحافظة مطلوبة',
            'governorate_id.exists' => 'المحافظة المحددة غير موجودة',
        ];
    }
}
