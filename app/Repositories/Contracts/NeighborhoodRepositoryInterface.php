<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface NeighborhoodRepositoryInterface extends BaseRepositoryInterface
{
    public function getSelectList(): Collection;
}
