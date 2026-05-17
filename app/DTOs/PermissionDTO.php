<?php

namespace App\DTOs;

use App\Models\Permission;

class PermissionDTO extends BaseDTO
{
    public $id;
    public $name;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var Permission $p */
        $p = $model;
        return new self([
            'id' => $p->id,
            'name' => $p->name,
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
