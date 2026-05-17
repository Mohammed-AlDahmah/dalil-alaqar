<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Repositories\DistrictRepository;
use App\Repositories\AreaRepository;
use App\Services\CacheService;
use Illuminate\Http\JsonResponse;

class PublicDataController extends Controller
{
    use ApiResponse;

    protected DistrictRepository $districtRepository;
    protected AreaRepository $areaRepository;
    protected CacheService $cacheService;

    public function __construct(
        DistrictRepository $districtRepository,
        AreaRepository $areaRepository,
        CacheService $cacheService
    ) {
        $this->districtRepository = $districtRepository;
        $this->areaRepository = $areaRepository;
        $this->cacheService = $cacheService;
    }

    /**
     * عرض جميع المحافظات
     */
    public function governorates(): JsonResponse
    {
        $governorates = $this->cacheService->getGovernorates();

        return $this->successResponse($governorates->map(function ($governorate) {
            return [
                'id' => $governorate->id,
                'name_ar' => $governorate->name_ar,
                'name_en' => $governorate->name_en,
            ];
        }));
    }

    /**
     * عرض المديريات حسب المحافظة
     */
    public function districts($governorateId): JsonResponse
    {
        $districts = $this->districtRepository->getByGovernorate($governorateId);

        return $this->successResponse($districts->map(function ($district) {
            return [
                'id' => $district->id,
                'governorate_id' => $district->governorate_id,
                'name_ar' => $district->name_ar,
                'name_en' => $district->name_en,
            ];
        }));
    }

    /**
     * عرض المناطق حسب المديرية
     */
    public function areas($districtId): JsonResponse
    {
        $areas = $this->areaRepository->getByDistrict($districtId);

        return $this->successResponse($areas->map(function ($area) {
            return [
                'id' => $area->id,
                'district_id' => $area->district_id,
                'name_ar' => $area->name_ar,
                'name_en' => $area->name_en,
            ];
        }));
    }

    /**
     * عرض جميع أنواع العقارات
     */
    public function propertyTypes(): JsonResponse
    {
        $propertyTypes = $this->cacheService->getPropertyTypes();

        return $this->successResponse($propertyTypes->map(function ($type) {
            return [
                'id' => $type->id,
                'name' => $type->name,
                'icon' => $type->icon,
                'order' => $type->order,
            ];
        }));
    }

    /**
     * عرض جميع أنواع العروض
     */
    public function offerTypes(): JsonResponse
    {
        $offerTypes = $this->cacheService->getOfferTypes();

        return $this->successResponse($offerTypes->map(function ($type) {
            return [
                'id' => $type->id,
                'name' => $type->name,
            ];
        }));
    }

    /**
     * عرض العملات النشطة
     */
    public function currencies(): JsonResponse
    {
        $currencies = \App\Models\Currency::where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->get(['id', 'name', 'name_en', 'code', 'symbol', 'is_default', 'decimal_places', 'position']);

        return $this->successResponse($currencies);
    }
}
