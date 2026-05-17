<?php

namespace App\Repositories;

use App\Models\Currency;
use App\Repositories\Contracts\CurrencyRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class CurrencyRepository extends BaseRepository implements CurrencyRepositoryInterface
{
    public function __construct(Currency $model)
    {
        parent::__construct($model);
    }

    /**
     * الحصول على العملات النشطة
     */
    public function getActive()
    {
        return $this->model->where('is_active', true)->orderBy('is_default', 'desc')->get();
    }

    /**
     * تعيين عملة كافتراضية (وإلغاء الافتراضية من الباقي)
     */
    public function setDefault(int $id): Currency
    {
        // إلغاء الافتراضية من جميع العملات
        $this->model->where('is_default', true)->update(['is_default' => false]);

        // تعيين العملة المحددة كافتراضية
        $currency = $this->findOrFail($id);
        $currency->update(['is_default' => true]);

        return $currency;
    }

    /**
     * الحصول على العملة الافتراضية
     */
    public function getDefault(): ?Currency
    {
        return $this->model->where('is_default', true)->first();
    }

    /**
     * إلغاء الافتراضية من جميع العملات
     */
    public function clearDefault(): void
    {
        $this->model->where('is_default', true)->update(['is_default' => false]);
    }
}
