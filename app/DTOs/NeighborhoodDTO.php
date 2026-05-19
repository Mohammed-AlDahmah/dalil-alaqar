<?php

namespace App\DTOs;

use App\Models\Neighborhood;

class NeighborhoodDTO extends BaseDTO
{
    public $id;
    public $name_ar;
    public $name_en;
    public $is_active;
    public $district_id;
    public $district_name_ar;
    public $district_name_en;
    public $created_by;
    public $updated_by;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name_ar = $data['name_ar'] ?? null;
        $this->name_en = $data['name_en'] ?? null;
        $this->is_active = $data['is_active'] ?? null;
        $this->district_id = $data['district_id'] ?? null;
        $this->created_by = $data['created_by'] ?? null;
        $this->updated_by = $data['updated_by'] ?? null;
        $this->district_name_ar = $data['district_name_ar'] ?? null;
        $this->district_name_en = $data['district_name_en'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var Neighborhood $neighborhood */
        $neighborhood = $model;
        return new self([
            'id' => $neighborhood->id,
            'name_ar' => $neighborhood->name_ar,
            'name_en' => $neighborhood->name_en,
            'is_active' => $neighborhood->is_active,
            'district_id' => $neighborhood->district_id,
            'created_by' => $neighborhood->created_by,
            'updated_by' => $neighborhood->updated_by,
            'district_name_ar' => $neighborhood->district ? $neighborhood->district->name_ar : null,
            'district_name_en' => $neighborhood->district ? $neighborhood->district->name_en : null,
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'is_active' => $this->is_active,
            'district_id' => $this->district_id,
            'district_name_ar' => $this->district_name_ar,
            'district_name_en' => $this->district_name_en,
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
            'district_id' => $this->district_id,
            'district_name_ar' => $this->district_name_ar,
            'district_name_en' => $this->district_name_en,
        ];
    }
}
