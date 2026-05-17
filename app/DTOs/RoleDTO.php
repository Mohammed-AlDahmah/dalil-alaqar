<?php

namespace App\DTOs;

use App\Models\Role;

class RoleDTO extends BaseDTO
{
    public $id;
    public $name;
    public $display_name;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->display_name = $data['display_name'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var Role $r */
        $r = $model;
        return new self([
            'id' => $r->id,
            'name' => $r->name,
            'display_name' => method_exists($r, 'getTranslations') ? $r->getTranslations('display_name') : null,
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'display_name' => $this->display_name,
        ];
    }
}
