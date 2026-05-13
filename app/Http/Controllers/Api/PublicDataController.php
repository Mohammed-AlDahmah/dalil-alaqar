<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\GovernorateRepository;
use App\Repositories\DistrictRepository;
use App\Repositories\AreaRepository;
use App\Repositories\PropertyTypeRepository;
use App\Repositories\OfferTypeRepository;
use Illuminate\Http\JsonResponse;

class PublicDataController extends Controller
{
    protected GovernorateRepository $governorateRepository;
    protected DistrictRepository $districtRepository;
    protected AreaRepository $areaRepository;
    protected PropertyTypeRepository $propertyTypeRepository;
    protected OfferTypeRepository $offerTypeRepository;

    public function __construct(
        GovernorateRepository $governorateRepository,
        DistrictRepository $districtRepository,
        AreaRepository $areaRepository,
        PropertyTypeRepository $propertyTypeRepository,
        OfferTypeRepository $offerTypeRepository
    ) {
        $this->governorateRepository = $governorateRepository;
        $this->districtRepository = $districtRepository;
        $this->areaRepository = $areaRepository;
        $this->propertyTypeRepository = $propertyTypeRepository;
        $this->offerTypeRepository = $offerTypeRepository;
    }

    /**
     * عرض جميع المحافظات
     */
    public function governorates(): JsonResponse
    {
        $governorates = $this->governorateRepository->getActive();

        return response()->json([
            'success' => true,
            'data' => $governorates->map(function ($governorate) {
                return [
                    'id' => $governorate->id,
                    'name_ar' => $governorate->name_ar,
                    'name_en' => $governorate->name_en,
                ];
            })
        ]);
    }

    /**
     * عرض المديريات حسب المحافظة
     */
    public function districts($governorateId): JsonResponse
    {
        $districts = $this->districtRepository->getByGovernorate($governorateId);

        return response()->json([
            'success' => true,
            'data' => $districts->map(function ($district) {
                return [
                    'id' => $district->id,
                    'governorate_id' => $district->governorate_id,
                    'name_ar' => $district->name_ar,
                    'name_en' => $district->name_en,
                ];
            })
        ]);
    }

    /**
     * عرض المناطق حسب المديرية
     */
    public function areas($districtId): JsonResponse
    {
        $areas = $this->areaRepository->getByDistrict($districtId);

        return response()->json([
            'success' => true,
            'data' => $areas->map(function ($area) {
                return [
                    'id' => $area->id,
                    'district_id' => $area->district_id,
                    'name_ar' => $area->name_ar,
                    'name_en' => $area->name_en,
                ];
            })
        ]);
    }

    /**
     * عرض جميع أنواع العقارات
     */
    public function propertyTypes(): JsonResponse
    {
        $propertyTypes = $this->propertyTypeRepository->getActive();

        return response()->json([
            'success' => true,
            'data' => $propertyTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'icon' => $type->icon,
                    'order' => $type->order,
                ];
            })
        ]);
    }

    /**
     * عرض جميع أنواع العروض
     */
    public function offerTypes(): JsonResponse
    {
        $offerTypes = $this->offerTypeRepository->getActive();

        return response()->json([
            'success' => true,
            'data' => $offerTypes->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                ];
            })
        ]);
    }
}
