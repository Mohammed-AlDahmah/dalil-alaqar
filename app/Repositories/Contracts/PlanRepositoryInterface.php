<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface PlanRepositoryInterface extends BaseRepositoryInterface
{
    public function getActive(): Collection;
}
