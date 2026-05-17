<?php

namespace App\Observers;

use App\Models\PropertyType;
use App\Services\CacheService;

class PropertyTypeObserver
{
    public function __construct(private CacheService $cacheService)
    {
    }

    /**
     * Handle the PropertyType "saved" event.
     * إبطال كاش أنواع العقارات عند الحفظ
     */
    public function saved(PropertyType $propertyType): void
    {
        $this->cacheService->invalidatePropertyTypes();
    }

    /**
     * Handle the PropertyType "deleted" event.
     * إبطال كاش أنواع العقارات عند الحذف
     */
    public function deleted(PropertyType $propertyType): void
    {
        $this->cacheService->invalidatePropertyTypes();
    }
}
