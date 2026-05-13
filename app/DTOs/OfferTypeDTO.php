<?php

namespace App\DTOs;

use App\Models\OfferType;

class OfferTypeDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?bool $is_active = true,
        public ?int $created_by = null,
        public ?int $updated_by = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?string $deleted_at = null,
        public ?array $creator = null,
        public ?array $updater = null,
    ) {}

    public static function fromModel(OfferType $offerType): self
    {
        return new self(
            id: $offerType->id,
            name: $offerType->name,
            is_active: $offerType->is_active,
            created_by: $offerType->created_by,
            updated_by: $offerType->updated_by,
            created_at: $offerType->created_at?->toDateTimeString(),
            updated_at: $offerType->updated_at?->toDateTimeString(),
            deleted_at: $offerType->deleted_at?->toDateTimeString(),
            creator: $offerType->creator ? [
                'id' => $offerType->creator->id,
                'name' => $offerType->creator->name,
            ] : null,
            updater: $offerType->updater ? [
                'id' => $offerType->updater->id,
                'name' => $offerType->updater->name,
            ] : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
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
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
        ];
    }
}
