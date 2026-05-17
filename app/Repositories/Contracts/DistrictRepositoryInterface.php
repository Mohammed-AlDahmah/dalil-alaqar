<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface DistrictRepositoryInterface extends BaseRepositoryInterface
{
    public function getSelectList(): Collection;

    public function getByGovernorate(int $governorateId): Collection;
}
