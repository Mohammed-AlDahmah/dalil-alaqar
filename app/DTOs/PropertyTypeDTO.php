<?php

namespace App\DTOs;

use App\Models\PropertyType;

class PropertyTypeDTO extends BaseDTO
{
    public ?int $id;
    public ?string $name;
    public ?string $icon;
    public ?string $description;
    public ?int $order;
    public ?bool $is_active;
    public ?int $created_by;
    public ?int $updated_by;
    public ?string $created_at;
    public ?string $updated_at;
    public ?string $deleted_at;
    public ?array $creator;
    public ?array $updater;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->icon = $data['icon'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->order = $data['order'] ?? 0;
        $this->is_active = $data['is_active'] ?? true;
        $this->created_by = $data['created_by'] ?? null;
        $this->updated_by = $data['updated_by'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
        $this->deleted_at = $data['deleted_at'] ?? null;
        $this->creator = $data['creator'] ?? null;
        $this->updater = $data['updater'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var PropertyType $propertyType */
        $propertyType = $model;
        return new self([
            'id' => $propertyType->id,
            'name' => $propertyType->name,
            'icon' => $propertyType->icon,
            'description' => $propertyType->description,
            'order' => $propertyType->order,
            'is_active' => $propertyType->is_active,
            'created_by' => $propertyType->created_by,
            'updated_by' => $propertyType->updated_by,
            'created_at' => $propertyType->created_at?->toDateTimeString(),
            'updated_at' => $propertyType->updated_at?->toDateTimeString(),
            'deleted_at' => $propertyType->deleted_at?->toDateTimeString(),
            'creator' => $propertyType->creator ? [
                'id' => $propertyType->creator->id,
                'name' => $propertyType->creator->name,
            ] : null,
            'updater' => $propertyType->updater ? [
                'id' => $propertyType->updater->id,
                'name' => $propertyType->updater->name,
            ] : null,
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->icon,
            'description' => $this->description,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'creator' => $this->creator,
            'updater' => $this->updater,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->icon,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
        ];
    }
}
