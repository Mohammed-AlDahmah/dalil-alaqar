<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface GovernorateRepositoryInterface extends BaseRepositoryInterface
{
    public function getSelectList(): Collection;
}
