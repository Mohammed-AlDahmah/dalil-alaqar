<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Advertisement;
use App\Models\Area;
use App\Models\Currency;
use App\Models\District;
use App\Models\Governorate;
use App\Models\Office;
use App\Models\OfferType;
use App\Models\Promotion;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicApiController extends Controller
{
    use ApiResponse;

    // ========================================
    // Properties
    // ========================================

    /**
     * GET /api/public/properties
     * قائمة العقارات المتاحة مع الفلترة (بدون مصادقة)
     */
    public function properties(Request $request): JsonResponse
    {
        $query = Property::available()
            ->published()
            ->with([
                'propertyType',
                'offerType',
                'area.district.governorate',
                'currency',
                'primaryImage',
                'office:id,name',
            ]);

        // Filters
        if ($request->filled('property_type_id')) {
            $query->where('property_type_id', $request->input('property_type_id'));
        }

        if ($request->filled('offer_type_id')) {
            $query->where('offer_type_id', $request->input('offer_type_id'));
        }

        if ($request->filled('governorate_id')) {
            $query->where('governorate_id', $request->input('governorate_id'));
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->input('district_id'));
        }

        if ($request->filled('area_id')) {
            $query->where('area_id', $request->input('area_id'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $properties = $query->orderBy('published_at', 'desc')->paginate(20);

        return $this->paginatedResponse($properties, 'تم جلب العقارات بنجاح');
    }

    /**
     * GET /api/public/properties/{id}
     * تفاصيل عقار محدد مع جميع الصور
     */
    public function showProperty(int $id): JsonResponse
    {
        $property = Property::available()
            ->published()
            ->with([
                'images',
                'office:id,name,phone,whatsapp_number',
                'propertyType',
                'offerType',
                'area.district.governorate',
                'currency',
            ])
            ->find($id);

        if (!$property) {
            return $this->errorResponse('العقار غير موجود', 404);
        }

        // Increment views
        $property->incrementViews();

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
        $query = Office::active()
            ->verified()
            ->with(['governorate', 'district', 'subscription.plan']);

        if ($request->filled('governorate_id')) {
            $query->where('governorate_id', $request->input('governorate_id'));
        }

        $offices = $query->orderBy('rating', 'desc')->paginate(20);

        return $this->paginatedResponse($offices, 'تم جلب المكاتب بنجاح');
    }

    /**
     * GET /api/public/offices/{id}
     * تفاصيل مكتب مع آخر عقاراته
     */
    public function showOffice(int $id): JsonResponse
    {
        $office = Office::active()
            ->verified()
            ->with(['governorate', 'district'])
            ->find($id);

        if (!$office) {
            return $this->errorResponse('المكتب غير موجود', 404);
        }

        // Get latest 10 available properties
        $recentProperties = $office->properties()
            ->available()
            ->published()
            ->with(['propertyType', 'offerType', 'primaryImage', 'currency'])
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
    public function advertisements(): JsonResponse
    {
        $advertisements = Advertisement::active()
            ->orderBy('order')
            ->get();

        // Increment views for all returned ads
        Advertisement::active()->increment('views_count');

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
        $promotions = Promotion::active()
            ->with(['office:id,name', 'property:id,title', 'plan:id,name'])
            ->get();

        return $this->successResponse($promotions, 'تم جلب العروض الترويجية بنجاح');
    }

    // ========================================
    // Public Data (Lookups)
    // ========================================

    /**
     * GET /api/public/data/governorates
     * جميع المحافظات مع عدد الأقضية
     */
    public function governorates(): JsonResponse
    {
        $governorates = Governorate::withCount('districts')->get();

        return $this->successResponse($governorates, 'تم جلب المحافظات بنجاح');
    }

    /**
     * GET /api/public/data/governorates/{id}/districts
     * أقضية محافظة معينة مع عدد المناطق
     */
    public function districts(int $id): JsonResponse
    {
        $governorate = Governorate::find($id);

        if (!$governorate) {
            return $this->errorResponse('المحافظة غير موجودة', 404);
        }

        $districts = District::where('governorate_id', $id)
            ->withCount('areas')
            ->get();

        return $this->successResponse($districts, 'تم جلب الأقضية بنجاح');
    }

    /**
     * GET /api/public/data/districts/{id}/areas
     * مناطق قضاء معين
     */
    public function areas(int $id): JsonResponse
    {
        $district = District::find($id);

        if (!$district) {
            return $this->errorResponse('القضاء غير موجود', 404);
        }

        $areas = Area::where('district_id', $id)->get();

        return $this->successResponse($areas, 'تم جلب المناطق بنجاح');
    }

    /**
     * GET /api/public/data/property-types
     * جميع أنواع العقارات
     */
    public function propertyTypes(): JsonResponse
    {
        $types = PropertyType::orderBy('order')->get();

        return $this->successResponse($types, 'تم جلب أنواع العقارات بنجاح');
    }

    /**
     * GET /api/public/data/offer-types
     * جميع أنواع العروض
     */
    public function offerTypes(): JsonResponse
    {
        $types = OfferType::all();

        return $this->successResponse($types, 'تم جلب أنواع العروض بنجاح');
    }

    /**
     * GET /api/public/data/currencies
     * جميع العملات النشطة
     */
    public function currencies(): JsonResponse
    {
        $currencies = Currency::where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->get();

        return $this->successResponse($currencies, 'تم جلب العملات بنجاح');
    }
}
