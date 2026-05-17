<?php

namespace App\Observers;

use App\Models\Governorate;
use App\Services\CacheService;

class GovernorateObserver
{
    public function __construct(private CacheService $cacheService)
    {
    }

    /**
     * Handle the Governorate "saved" event.
     * إبطال كاش المحافظات عند الحفظ
     */
    public function saved(Governorate $governorate): void
    {
        $this->cacheService->invalidateGovernorates();
    }

    /**
     * Handle the Governorate "deleted" event.
     * إبطال كاش المحافظات عند الحذف
     */
    public function deleted(Governorate $governorate): void
    {
        $this->cacheService->invalidateGovernorates();
    }
}
