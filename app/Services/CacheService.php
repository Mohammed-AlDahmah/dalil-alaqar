<?php

namespace App\Services;

use App\Models\Governorate;
use App\Models\PropertyType;
use App\Models\OfferType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    private const TTL_HOURS = 24;

    /**
     * الحصول على المحافظات النشطة من الكاش
     */
    public function getGovernorates(): Collection
    {
        return Cache::remember('governorates.active', now()->addHours(self::TTL_HOURS), function () {
            return Governorate::where('is_active', true)->get();
        });
    }

    /**
     * الحصول على أنواع العقارات النشطة من الكاش
     */
    public function getPropertyTypes(): Collection
    {
        return Cache::remember('property_types.active', now()->addHours(self::TTL_HOURS), function () {
            return PropertyType::where('is_active', true)->ordered()->get();
        });
    }

    /**
     * الحصول على أنواع العروض النشطة من الكاش
     */
    public function getOfferTypes(): Collection
    {
        return Cache::remember('offer_types.active', now()->addHours(self::TTL_HOURS), function () {
            return OfferType::where('is_active', true)->get();
        });
    }

    /**
     * إبطال كاش المحافظات
     */
    public function invalidateGovernorates(): void
    {
        Cache::forget('governorates.active');
    }

    /**
     * إبطال كاش أنواع العقارات
     */
    public function invalidatePropertyTypes(): void
    {
        Cache::forget('property_types.active');
    }

    /**
     * إبطال كاش أنواع العروض
     */
    public function invalidateOfferTypes(): void
    {
        Cache::forget('offer_types.active');
    }
}
