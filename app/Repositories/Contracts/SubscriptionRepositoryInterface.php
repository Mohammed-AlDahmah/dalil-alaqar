<?php

namespace App\Repositories\Contracts;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Collection;

interface SubscriptionRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveForOffice(int $officeId): ?Subscription;

    public function countByStatus(): array;

    public function getExpiringSoon(int $days = 7): Collection;

    public function expireOverdue(): int;

    public function getMonthlySubscriptions(int $months = 6): array;

    public function countExpiringSoon(int $days = 7): int;

    public function cancelActiveForOffice(int $officeId, int $excludeId, ?int $cancelledBy = null): int;

    public function getPendingForOffice(int $officeId): Collection;
}
