<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface OfficeRepositoryInterface extends BaseRepositoryInterface
{
    public function verify(int|string $id);

    public function unverify(int|string $id);

    public function changeStatus(int|string $id, string $status);

    public function getStatsByStatus(): array;

    public function countNewThisMonth(): int;

    public function getActiveList(): Collection;
}
