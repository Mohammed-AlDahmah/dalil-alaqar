<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $plan = $this->route('plan');
        $planId = is_object($plan) ? $plan->id : $plan;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('plans', 'name')->ignore($planId)],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_monthly' => ['required', 'numeric', 'min:0'],
            'price_quarterly' => ['required', 'numeric', 'min:0'],
            'price_semi_annual' => ['required', 'numeric', 'min:0'],
            'price_annual' => ['required', 'numeric', 'min:0'],
            'max_properties' => ['required', 'integer', 'min:0'],
            'max_employees' => ['required', 'integer', 'min:0'],
            'trial_days' => ['required', 'integer', 'min:0'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:255'],
            'priority_level' => ['required', 'integer', 'min:0', 'max:100'],
            'is_active' => ['boolean'],
            'is_visible' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الباقة مطلوب',
            'name.unique' => 'اسم الباقة موجود مسبقاً',
            'name.max' => 'اسم الباقة يجب ألا يتجاوز 255 حرف',
            'description.max' => 'الوصف يجب ألا يتجاوز 1000 حرف',
            'price_monthly.required' => 'السعر الشهري مطلوب',
            'price_monthly.numeric' => 'السعر الشهري يجب أن يكون رقماً',
            'price_monthly.min' => 'السعر الشهري يجب أن يكون صفر أو أكثر',
            'price_quarterly.required' => 'السعر الربع سنوي مطلوب',
            'price_quarterly.numeric' => 'السعر الربع سنوي يجب أن يكون رقماً',
            'price_quarterly.min' => 'السعر الربع سنوي يجب أن يكون صفر أو أكثر',
            'price_semi_annual.required' => 'السعر النصف سنوي مطلوب',
            'price_semi_annual.numeric' => 'السعر النصف سنوي يجب أن يكون رقماً',
            'price_semi_annual.min' => 'السعر النصف سنوي يجب أن يكون صفر أو أكثر',
            'price_annual.required' => 'السعر السنوي مطلوب',
            'price_annual.numeric' => 'السعر السنوي يجب أن يكون رقماً',
            'price_annual.min' => 'السعر السنوي يجب أن يكون صفر أو أكثر',
            'max_properties.required' => 'الحد الأقصى للعقارات مطلوب',
            'max_properties.integer' => 'الحد الأقصى للعقارات يجب أن يكون رقماً صحيحاً',
            'max_properties.min' => 'الحد الأقصى للعقارات يجب أن يكون صفر أو أكثر (0 = غير محدود)',
            'max_employees.required' => 'الحد الأقصى للموظفين مطلوب',
            'max_employees.integer' => 'الحد الأقصى للموظفين يجب أن يكون رقماً صحيحاً',
            'max_employees.min' => 'الحد الأقصى للموظفين يجب أن يكون صفر أو أكثر (0 = غير محدود)',
            'trial_days.required' => 'أيام الفترة التجريبية مطلوبة',
            'trial_days.integer' => 'أيام الفترة التجريبية يجب أن تكون رقماً صحيحاً',
            'trial_days.min' => 'أيام الفترة التجريبية يجب أن تكون صفر أو أكثر',
            'priority_level.required' => 'مستوى الأولوية مطلوب',
            'priority_level.integer' => 'مستوى الأولوية يجب أن يكون رقماً صحيحاً',
            'priority_level.min' => 'مستوى الأولوية يجب أن يكون بين 0 و 100',
            'priority_level.max' => 'مستوى الأولوية يجب أن يكون بين 0 و 100',
        ];
    }
}
