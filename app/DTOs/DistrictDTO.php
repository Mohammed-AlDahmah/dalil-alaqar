<?php

namespace App\DTOs;

use App\Models\District;

class DistrictDTO extends BaseDTO
{
    public $id;
    public $name_ar;
    public $name_en;
    public $is_active;
    public $governorate_id;
    public $governorate_name_ar;
    public $governorate_name_en;
    public $created_by;
    public $updated_by;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name_ar = $data['name_ar'] ?? null;
        $this->name_en = $data['name_en'] ?? null;
        $this->is_active = $data['is_active'] ?? null;
        $this->governorate_id = $data['governorate_id'] ?? null;
        $this->created_by = $data['created_by'] ?? null;
        $this->updated_by = $data['updated_by'] ?? null;
        $this->governorate_name_ar = $data['governorate_name_ar'] ?? null;
        $this->governorate_name_en = $data['governorate_name_en'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var District $district */
        $district = $model;
        return new self([
            'id' => $district->id,
            'name_ar' => $district->name_ar,
            'name_en' => $district->name_en,
            'is_active' => $district->is_active,
            'governorate_id' => $district->governorate_id,
            'created_by' => $district->created_by,
            'updated_by' => $district->updated_by,
            'governorate_name_ar' => $district->governorate?->name_ar ?? null,
            'governorate_name_en' => $district->governorate?->name_en ?? null,
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'is_active' => $this->is_active,
            'governorate_id' => $this->governorate_id,
            'governorate_name_ar' => $this->governorate_name_ar,
            'governorate_name_en' => $this->governorate_name_en,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'is_active' => $this->is_active,
            'governorate_id' => $this->governorate_id,
            'governorate_name_ar' => $this->governorate_name_ar,
            'governorate_name_en' => $this->governorate_name_en,
        ];
    }
}
