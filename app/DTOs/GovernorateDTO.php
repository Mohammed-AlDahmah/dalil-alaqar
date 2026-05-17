<?php

namespace App\DTOs;

use App\Models\Governorate;

class GovernorateDTO extends BaseDTO
{
    public $id;
    public $name_ar;
    public $name_en;
    public $is_active;
    public $created_by;
    public $updated_by;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name_ar = $data['name_ar'] ?? null;
        $this->name_en = $data['name_en'] ?? null;
        $this->is_active = $data['is_active'] ?? null;
        $this->created_by = $data['created_by'] ?? null;
        $this->updated_by = $data['updated_by'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var Governorate $gov */
        $gov = $model;
        return new self([
            'id' => $gov->id,
            'name_ar' => $gov->name_ar,
            'name_en' => $gov->name_en,
            'is_active' => $gov->is_active,
            'created_by' => $gov->created_by,
            'updated_by' => $gov->updated_by,
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'is_active' => $this->is_active,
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
        ];
    }
}
