<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOfferTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $offerType = $this->route('offer_type');
        $offerTypeId = is_object($offerType) ? $offerType->id : $offerType;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('offer_types', 'name')->ignore($offerTypeId)
            ],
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
