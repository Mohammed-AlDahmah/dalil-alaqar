<?php

namespace App\Services;

use App\Models\Promotion;
use App\Repositories\Contracts\PromotionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PromotionService
{
    public function __construct(protected PromotionRepositoryInterface $promotionRepository)
    {
    }

    public function paginate(int $perPage = 10, array $with = []): LengthAwarePaginator
    {
        return $this->promotionRepository->paginate($perPage, $with);
    }

    public function find(int $id, array $with = []): Promotion
    {
        return $this->promotionRepository->findOrFail($id, $with);
    }

    public function create(array $data): Promotion
    {
        $data['created_by'] = auth()->id();
        $data['status'] = $data['status'] ?? 'scheduled';
        return $this->promotionRepository->create($data);
    }

    public function update(int $id, array $data): Promotion
    {
        $data['updated_by'] = auth()->id();
        return $this->promotionRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->promotionRepository->delete($id);
    }

    public function activate(int $id): Promotion
    {
        return $this->promotionRepository->update($id, ['is_active' => true, 'status' => 'active']);
    }

    public function deactivate(int $id): Promotion
    {
        return $this->promotionRepository->update($id, ['is_active' => false, 'status' => 'paused']);
    }

    public function getActive(): Collection
    {
        return $this->promotionRepository->getActive();
    }

    public function getForOffice(int $officeId): Collection
    {
        return $this->promotionRepository->getForOffice($officeId);
    }

    public function incrementUsage(int $id): bool
    {
        return $this->promotionRepository->incrementUsage($id);
    }
}
