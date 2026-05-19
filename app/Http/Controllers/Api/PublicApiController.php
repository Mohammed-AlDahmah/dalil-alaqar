<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Repositories\AdvertisementRepository;
use App\Repositories\NeighborhoodRepository;
use App\Repositories\CurrencyRepository;
use App\Repositories\DistrictRepository;
use App\Repositories\GovernorateRepository;
use App\Repositories\OfferTypeRepository;
use App\Repositories\OfficeRepository;
use App\Repositories\PromotionRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\PropertyTypeRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicApiController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected PropertyRepository $propertyRepository,
        protected OfficeRepository $officeRepository,
        protected AdvertisementRepository $advertisementRepository,
        protected PromotionRepository $promotionRepository,
        protected GovernorateRepository $governorateRepository,
        protected DistrictRepository $districtRepository,
        protected NeighborhoodRepository $neighborhoodRepository,
        protected PropertyTypeRepository $propertyTypeRepository,
        protected OfferTypeRepository $offerTypeRepository,
        protected CurrencyRepository $currencyRepository,
    ) {}

    // ========================================
    // Properties
    // ========================================

    /**
     * GET /api/public/properties
     * قائمة العقارات المتاحة مع الفلترة (بدون مصادقة)
     */
    public function properties(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'property_type_id',
            'offer_type_id',
            'governorate_id',
            'district_id',
            'neighborhood_id',
        ]);

        // Map public API filter names to repository filter names
        if ($request->filled('min_price')) {
            $filters['price_min'] = $request->input('min_price');
        }
        if ($request->filled('max_price')) {
            $filters['price_max'] = $request->input('max_price');
        }

        // Only show available published properties
        $filters['status'] = 'available';

        $perPage = $request->input('per_page', 20);
        $properties = $this->propertyRepository->getAllWithRelations($filters, $perPage);

        return $this->paginatedResponse($properties, 'تم جلب العقارات بنجاح');
    }

    /**
     * GET /api/public/properties/{id}
     * تفاصيل عقار محدد مع جميع الصور
     */
    public function showProperty(int $id): JsonResponse
    {
        $property = $this->propertyRepository->findWithRelations($id);

        if (!$property) {
            return $this->errorResponse('العقار غير موجود', 404);
        }

        // Only show available published properties
        if ($property->status !== 'available' || !$property->published_at) {
            return $this->errorResponse('العقار غير موجود', 404);
        }

        // Increment views via repository
        $this->propertyRepository->incrementViews($id);

        return $this->successResponse($property, 'تم جلب تفاصيل العقار بنجاح');
    }

    // ========================================
    // Offices
    // ========================================

    /**
     * GET /api/public/offices
     * قائمة المكاتب النشطة والموثقة
     */
    public function offices(Request $request): JsonResponse
    {
        $query = $this->officeRepository->query()
            ->where('status', 'active')
            ->where('is_verified', true)
            ->with(['governorate:id,name_ar', 'district:id,name_ar']);

        if ($request->filled('governorate_id')) {
            $query->where('governorate_id', $request->input('governorate_id'));
        }

        $offices = $query->orderBy('rating', 'desc')
            ->paginate($request->input('per_page', 20));

        return $this->paginatedResponse($offices, 'تم جلب المكاتب بنجاح');
    }

    /**
     * GET /api/public/offices/{id}
     * تفاصيل مكتب مع آخر عقاراته
     */
    public function showOffice(int $id): JsonResponse
    {
        $office = $this->officeRepository->query()
            ->where('status', 'active')
            ->where('is_verified', true)
            ->with(['governorate:id,name_ar', 'district:id,name_ar'])
            ->find($id);

        if (!$office) {
            return $this->errorResponse('المكتب غير موجود', 404);
        }

        // Get latest 10 available properties via PropertyRepository
        $recentProperties = $this->propertyRepository->query()
            ->where('office_id', $office->id)
            ->where('status', 'available')
            ->whereNotNull('published_at')
            ->with(['propertyType:id,name', 'offerType:id,name', 'primaryImage', 'currency:id,symbol'])
            ->orderBy('published_at', 'desc')
            ->take(10)
            ->get();

        $officeData = $office->toArray();
        $officeData['recent_properties'] = $recentProperties;

        return $this->successResponse($officeData, 'تم جلب تفاصيل المكتب بنجاح');
    }

    // ========================================
    // Advertisements
    // ========================================

    /**
     * GET /api/public/advertisements
     * الإعلانات النشطة
     */
    public function advertisements(Request $request): JsonResponse
    {
        $position = $request->input('position');
        $advertisements = $this->advertisementRepository->getActive($position);

        return $this->successResponse($advertisements, 'تم جلب الإعلانات بنجاح');
    }

    // ========================================
    // Promotions
    // ========================================

    /**
     * GET /api/public/promotions
     * العروض الترويجية النشطة
     */
    public function promotions(): JsonResponse
    {
        $promotions = $this->promotionRepository->getActive();

        return $this->successResponse($promotions, 'تم جلب العروض الترويجية بنجاح');
    }

    // ========================================
    // Public Data (Lookups)
    // ========================================

    /**
     * GET /api/public/data/governorates
     * جميع المحافظات مع عدد المديريات
     */
    public function governorates(): JsonResponse
    {
        $governorates = $this->governorateRepository->query()
            ->withCount('districts')
            ->get();

        return $this->successResponse($governorates, 'تم جلب المحافظات بنجاح');
    }

    /**
     * GET /api/public/data/governorates/{id}/districts
     * مديريات محافظة معينة مع عدد الأحياء
     */
    public function districts(int $id): JsonResponse
    {
        $governorate = $this->governorateRepository->find($id);

        if (!$governorate) {
            return $this->errorResponse('المحافظة غير موجودة', 404);
        }

        $districts = $this->districtRepository->getByGovernorate($id);

        return $this->successResponse($districts, 'تم جلب المديريات بنجاح');
    }

    /**
     * GET /api/public/data/districts/{id}/neighborhoods
     * أحياء مديرية معينة
     */
    public function neighborhoods(int $id): JsonResponse
    {
        $district = $this->districtRepository->find($id);

        if (!$district) {
            return $this->errorResponse('المديرية غير موجودة', 404);
        }

        $neighborhoods = $this->neighborhoodRepository->getByDistrict($id);

        return $this->successResponse($neighborhoods, 'تم جلب الأحياء بنجاح');
    }

    /**
     * GET /api/public/data/property-types
     * جميع أنواع العقارات النشطة
     */
    public function propertyTypes(): JsonResponse
    {
        $types = $this->propertyTypeRepository->getActive();

        return $this->successResponse($types, 'تم جلب أنواع العقارات بنجاح');
    }

    /**
     * GET /api/public/data/offer-types
     * جميع أنواع العروض النشطة
     */
    public function offerTypes(): JsonResponse
    {
        $types = $this->offerTypeRepository->getActive();

        return $this->successResponse($types, 'تم جلب أنواع العروض بنجاح');
    }

    /**
     * GET /api/public/data/currencies
     * جميع العملات النشطة
     */
    public function currencies(): JsonResponse
    {
        $currencies = $this->currencyRepository->getActive();

        return $this->successResponse($currencies, 'تم جلب العملات بنجاح');
    }
}
