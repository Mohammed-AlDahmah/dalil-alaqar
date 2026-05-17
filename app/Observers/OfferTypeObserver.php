<?php

namespace App\Observers;

use App\Models\OfferType;
use App\Services\CacheService;

class OfferTypeObserver
{
    public function __construct(private CacheService $cacheService)
    {
    }

    /**
     * Handle the OfferType "saved" event.
     * إبطال كاش أنواع العروض عند الحفظ
     */
    public function saved(OfferType $offerType): void
    {
        $this->cacheService->invalidateOfferTypes();
    }

    /**
     * Handle the OfferType "deleted" event.
     * إبطال كاش أنواع العروض عند الحذف
     */
    public function deleted(OfferType $offerType): void
    {
        $this->cacheService->invalidateOfferTypes();
    }
}
