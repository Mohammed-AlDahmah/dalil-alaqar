<?php

namespace App\Repositories;

use App\Models\OfferType;
use App\Repositories\Contracts\OfferTypeRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class OfferTypeRepository extends BaseRepository implements OfferTypeRepositoryInterface
{
    public function __construct(OfferType $model)
    {
        parent::__construct($model);
    }

    public function getActive()
    {
        return $this->query()
            ->where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();
    }

    public function getAllWithCreator()
    {
        return $this->query()
            ->with(['creator', 'updater'])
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
}
