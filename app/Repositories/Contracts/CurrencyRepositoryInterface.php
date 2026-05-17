<?php

namespace App\Repositories\Contracts;

interface CurrencyRepositoryInterface extends BaseRepositoryInterface
{
    public function getActive();
    public function setDefault(int $id);
    public function getDefault();
    public function clearDefault(): void;
}
