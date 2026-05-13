<?php

namespace App\Services;

use App\Repositories\OfficeRepository;

class OfficeService
{
    protected OfficeRepository $offices;

    public function __construct(OfficeRepository $offices)
    {
        $this->offices = $offices;
    }

    public function all(array $with = [])
    {
        return $this->offices->all($with);
    }

    public function paginate(int $perPage = 15, array $with = [])
    {
        return $this->offices->paginate($perPage, $with);
    }

    public function find($id, array $with = [])
    {
        return $this->offices->findOrFail($id, $with);
    }

    public function create(array $attributes)
    {
        return $this->offices->create($attributes);
    }

    public function update($id, array $attributes)
    {
        return $this->offices->update($id, $attributes);
    }

    public function delete($id)
    {
        return $this->offices->delete($id);
    }

    public function activate($id)
    {
        return $this->offices->changeStatus($id, 'active');
    }

    public function deactivate($id)
    {
        return $this->offices->changeStatus($id, 'inactive');
    }

    public function suspend($id)
    {
        return $this->offices->changeStatus($id, 'suspended');
    }

    public function verify($id)
    {
        return $this->offices->verify($id);
    }

    public function unverify($id)
    {
        return $this->offices->unverify($id);
    }
}
