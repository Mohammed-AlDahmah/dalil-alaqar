<?php

namespace App\DTOs;

use App\Models\OfferType;

class OfferTypeDTO extends BaseDTO
{
    public ?int $id;
    public ?string $name;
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
        /** @var OfferType $offerType */
        $offerType = $model;
        return new self([
            'id' => $offerType->id,
            'name' => $offerType->name,
            'is_active' => $offerType->is_active,
            'created_by' => $offerType->created_by,
            'updated_by' => $offerType->updated_by,
            'created_at' => $offerType->created_at?->toDateTimeString(),
            'updated_at' => $offerType->updated_at?->toDateTimeString(),
            'deleted_at' => $offerType->deleted_at?->toDateTimeString(),
            'creator' => $offerType->creator ? [
                'id' => $offerType->creator->id,
                'name' => $offerType->creator->name,
            ] : null,
            'updater' => $offerType->updater ? [
                'id' => $offerType->updater->id,
                'name' => $offerType->updater->name,
            ] : null,
        ]);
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
