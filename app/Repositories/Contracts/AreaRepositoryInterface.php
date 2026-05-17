<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface AreaRepositoryInterface extends BaseRepositoryInterface
{
    public function getSelectList(): Collection;
}
