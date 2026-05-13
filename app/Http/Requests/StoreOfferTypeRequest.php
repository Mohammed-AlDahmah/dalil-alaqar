<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:offer_types,name'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم نوع العرض مطلوب',
            'name.unique' => 'اسم نوع العرض موجود مسبقاً',
            'name.max' => 'اسم نوع العرض يجب ألا يتجاوز 255 حرف',
            'is_active.boolean' => 'حالة التفعيل يجب أن تكون صحيحة أو خاطئة',
        ];
    }
}
