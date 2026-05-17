<?php

namespace App\Repositories;

use App\Models\PropertyType;
use App\Repositories\Contracts\PropertyTypeRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class PropertyTypeRepository extends BaseRepository implements PropertyTypeRepositoryInterface
{
    public function __construct(PropertyType $model)
    {
        parent::__construct($model);
    }

    public function getActive()
    {
        return $this->query()
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function getAllWithCreator()
    {
        return $this->query()
            ->with(['creator', 'updater'])
            ->orderBy('order', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function findWithRelations(int $id)
    {
        return $this->query()
            ->with(['creator', 'updater'])
            ->findOrFail($id);
    }

    public function activate(int|string $id)
    {
        return parent::activate($id);
    }

    public function deactivate(int|string $id)
    {
        return parent::deactivate($id);
    }

    public function updateOrder(int $id, int $order): bool
    {
        return $this->update($id, ['order' => $order]);
    }
}
