<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNeighborhoodRequest extends FormRequest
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
        $neighborhoodId = $this->route('neighborhood') ? $this->route('neighborhood')->id : null;
        return [
            'name_ar' => 'sometimes|required|string|max:255|unique:neighborhoods,name_ar,' . $neighborhoodId,
            'name_en' => 'sometimes|required|string|max:255|unique:neighborhoods,name_en,' . $neighborhoodId,
            'is_active' => 'nullable|boolean',
            'district_id' => 'sometimes|required|exists:districts,id',
            'created_by' => 'nullable|exists:users,id',
            'updated_by' => 'nullable|exists:users,id',
        ];
    }
}
