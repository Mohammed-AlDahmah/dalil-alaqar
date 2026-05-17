<?php

namespace App\Services;

use App\Models\Advertisement;
use App\Repositories\Contracts\AdvertisementRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AdvertisementService
{
    public function __construct(protected AdvertisementRepositoryInterface $advertisementRepository)
    {
    }

    public function paginate(int $perPage = 10, array $with = []): LengthAwarePaginator
    {
        return $this->advertisementRepository->paginate($perPage, $with);
    }

    public function find(int $id, array $with = []): Advertisement
    {
        return $this->advertisementRepository->findOrFail($id, $with);
    }

    public function create(array $data): Advertisement
    {
        $data['created_by'] = auth()->id();
        $data['status'] = $data['status'] ?? 'active';
        return $this->advertisementRepository->create($data);
    }

    public function update(int $id, array $data): Advertisement
    {
        $data['updated_by'] = auth()->id();
        return $this->advertisementRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->advertisementRepository->delete($id);
    }

    public function activate(int $id): Advertisement
    {
        return $this->advertisementRepository->update($id, ['is_active' => true, 'status' => 'active']);
    }

    public function deactivate(int $id): Advertisement
    {
        return $this->advertisementRepository->update($id, ['is_active' => false, 'status' => 'paused']);
    }

    public function getActive(string $position = null): Collection
    {
        return $this->advertisementRepository->getActive($position);
    }

    public function incrementViews(int $id): bool
    {
        return $this->advertisementRepository->incrementViews($id);
    }

    public function incrementClicks(int $id): bool
    {
        return $this->advertisementRepository->incrementClicks($id);
    }
}
