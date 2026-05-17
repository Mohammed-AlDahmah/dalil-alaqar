<?php

namespace App\Repositories\Contracts;

use App\Models\Property;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PropertyRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllWithRelations(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findWithRelations(int $id): ?Property;

    public function countByStatus(): array;

    public function countNewThisMonth(): int;

    public function getMostViewed(int $limit = 10): Collection;

    public function updateStatus(int $id, string $status): bool;

    public function incrementViews(int $id): bool;

    public function getOfficeProperties(int $officeId, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findOfficeProperty(int $id, int $officeId): ?Property;

    public function countOfficePropertiesByStatus(int $officeId): array;
}
