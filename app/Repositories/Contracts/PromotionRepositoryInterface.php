<?php

namespace App\Repositories\Contracts;

interface PromotionRepositoryInterface extends BaseRepositoryInterface
{
    public function getActive();
    public function getForOffice(int $officeId);
    public function incrementUsage(int $id): bool;
}
