<?php

namespace App\Repositories\Contracts;

interface PaymentRepositoryInterface extends BaseRepositoryInterface
{
    public function getStatsByStatus(): array;

    public function getRevenueThisMonth(): float;

    public function getMonthlyRevenue(int $months = 6): array;

    public function getAllWithRelations(array $filters = []);

    public function findWithRelations(int $id);

    public function getPending(array $filters = []);
}
