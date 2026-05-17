<?php

namespace App\Services;

use App\Repositories\Contracts\CurrencyRepositoryInterface;
use App\Models\Currency;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CurrencyService
{
    public function __construct(protected CurrencyRepositoryInterface $currencyRepository)
    {
    }

    public function paginate(int $perPage = 15, array $with = []): LengthAwarePaginator
    {
        return $this->currencyRepository->paginate($perPage, $with);
    }

    public function getActive(): Collection
    {
        return $this->currencyRepository->getActive();
    }

    public function find(int $id): Currency
    {
        return $this->currencyRepository->findOrFail($id);
    }

    public function create(array $data): Currency
    {
        // إذا كانت هذه أول عملة أو تم تحديدها كافتراضية
        if (!empty($data['is_default'])) {
            $this->currencyRepository->clearDefault();
        }

        return $this->currencyRepository->create($data);
    }

    public function update(int $id, array $data): Currency
    {
        if (!empty($data['is_default'])) {
            $this->currencyRepository->clearDefault();
        }

        return $this->currencyRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $currency = $this->currencyRepository->findOrFail($id);

        if ($currency->is_default) {
            throw new \Exception('لا يمكن حذف العملة الافتراضية');
        }

        return $this->currencyRepository->delete($id);
    }

    public function setDefault(int $id): Currency
    {
        return $this->currencyRepository->setDefault($id);
    }

    public function activate(int $id): Currency
    {
        return $this->currencyRepository->activate($id);
    }

    public function deactivate(int $id): Currency
    {
        return $this->currencyRepository->deactivate($id);
    }
}
