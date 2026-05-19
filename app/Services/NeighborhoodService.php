<?php

namespace App\Services;

use App\Repositories\Contracts\NeighborhoodRepositoryInterface;

class NeighborhoodService
{
    protected NeighborhoodRepositoryInterface $neighborhoods;

    public function __construct(NeighborhoodRepositoryInterface $neighborhoods)
    {
        $this->neighborhoods = $neighborhoods;
    }

    public function all(array $with = [])
    {
        return $this->neighborhoods->all($with);
    }

    public function paginate(int $perPage = 15, array $with = [])
    {
        return $this->neighborhoods->paginate($perPage, $with);
    }

    public function find($id, array $with = [])
    {
        return $this->neighborhoods->findOrFail($id, $with);
    }

    public function create(array $attributes)
    {
        return $this->neighborhoods->create($attributes);
    }

    public function update($id, array $attributes)
    {
        return $this->neighborhoods->update($id, $attributes);
    }

    public function delete($id)
    {
        return $this->neighborhoods->delete($id);
    }

    public function activate($id)
    {
        return $this->neighborhoods->activate($id);
    }

    public function deactivate($id)
    {
        return $this->neighborhoods->deactivate($id);
    }
}
