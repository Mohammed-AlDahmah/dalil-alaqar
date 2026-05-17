<?php

namespace App\Services;

use App\Models\Office;
use App\Repositories\OfficeRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OfficeService
{
    protected OfficeRepository $offices;

    public function __construct(OfficeRepository $offices)
    {
        $this->offices = $offices;
    }

    public function all(array $with = []): Collection
    {
        return $this->offices->all($with);
    }

    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->offices->paginate($perPage, $with);
    }

    public function find($id, array $with = []): Office
    {
        return $this->offices->findOrFail($id, $with);
    }

    public function create(array $attributes): Office
    {
        return $this->offices->create($attributes);
    }

    public function update($id, array $attributes): Office
    {
        return $this->offices->update($id, $attributes);
    }

    public function delete($id): bool
    {
        return $this->offices->delete($id);
    }

    public function activate($id): Office
    {
        return $this->offices->changeStatus($id, 'active');
    }

    public function deactivate($id): Office
    {
        return $this->offices->changeStatus($id, 'inactive');
    }

    public function suspend($id): Office
    {
        return $this->offices->changeStatus($id, 'suspended');
    }

    public function verify($id): Office
    {
        return $this->offices->verify($id);
    }

    public function unverify($id): Office
    {
        return $this->offices->unverify($id);
    }
}
