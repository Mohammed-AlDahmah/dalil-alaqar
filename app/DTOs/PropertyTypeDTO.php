<?php

namespace App\DTOs;

use App\Models\PropertyType;

class PropertyTypeDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $icon = null,
        public ?string $description = null,
        public ?int $order = 0,
        public ?bool $is_active = true,
        public ?int $created_by = null,
        public ?int $updated_by = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $deleted_at = null,
        public ?array $creator = null,
        public ?array $updater = null,
    ) {}

    public static function fromModel(PropertyType $propertyType): self
    {
        return new self(
            id: $propertyType->id,
            name: $propertyType->name,
            icon: $propertyType->icon,
            description: $propertyType->description,
            order: $propertyType->order,
            is_active: $propertyType->is_active,
            created_by: $propertyType->created_by,
            updated_by: $propertyType->updated_by,
            created_at: $propertyType->created_at?->toDateTimeString(),
            updated_at: $propertyType->updated_at?->toDateTimeString(),
            deleted_at: $propertyType->deleted_at?->toDateTimeString(),
            creator: $propertyType->creator ? [
                'id' => $propertyType->creator->id,
                'name' => $propertyType->creator->name,
            ] : null,
            updater: $propertyType->updater ? [
                'id' => $propertyType->updater->id,
                'name' => $propertyType->updater->name,
            ] : null,
        );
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
