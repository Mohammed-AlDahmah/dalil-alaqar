<?php

namespace App\DTOs;

abstract class BaseDTO
{
    public function __construct(array $data = [])
    {
        $this->fill($data);
    }

    /**
     * Fill the DTO properties from an array of data.
     */
    abstract protected function fill(array $data): void;

    /**
     * Convert the DTO to an array.
     */
    abstract public function toArray(): array;

    /**
     * Create a DTO instance from an Eloquent model.
     */
    public static function fromModel($model): static
    {
        return new static($model->toArray());
    }

    /**
     * Create a DTO instance from an array.
     */
    public static function fromArray(array $data): static
    {
        return new static($data);
    }

    /**
     * Generate a full URL for a stored file path.
     */
    protected function fileUrl(?string $path): ?string
    {
        return $path ? asset('storage/' . $path) : null;
    }
}
