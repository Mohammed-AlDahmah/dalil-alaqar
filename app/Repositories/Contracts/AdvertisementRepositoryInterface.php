<?php

namespace App\Repositories\Contracts;

interface AdvertisementRepositoryInterface extends BaseRepositoryInterface
{
    public function getActive(string $position = null);
    public function incrementViews(int $id): bool;
    public function incrementClicks(int $id): bool;
}
