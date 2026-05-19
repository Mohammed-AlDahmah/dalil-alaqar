<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Http\Requests\UpdatePropertyStatusRequest;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OfficePropertyController extends BaseOfficeController
{
    protected PropertyService $propertyService;

    public function __construct(PropertyService $propertyService)
    {
        $this->propertyService = $propertyService;
    }

    /**
     * عرض قائمة عقارات المكتب
     */
    public function index(Request $request): JsonResponse
    {
        $office = $this->resolveOffice();

        $perPage = $request->input('per_page', 15);
        $filters = $request->only([
            'search',
            'property_type_id',
            'offer_type_id',
            'status',
            'governorate_id',
            'district_id',
            'neighborhood_id',
            'price_min',
            'price_max',
        ]);

        $properties = $this->propertyService->getOfficeProperties($office->id, $filters, $perPage);

        return $this->paginatedResponse($properties);
    }

    /**
     * إضافة عقار جديد
     */
    public function store(StorePropertyRequest $request): JsonResponse
    {
        $office = $this->resolveOffice();

        // التحقق من الاشتراك النشط
        if (!$office->hasActiveSubscription()) {
            return $this->errorResponse('الاشتراك غير نشط. يرجى تجديد الاشتراك لإضافة عقارات.', 403);
        }

        // التحقق من الحد الأقصى للعقارات
        if (!$office->canAddProperty()) {
            return $this->errorResponse('تم الوصول للحد الأقصى من العقارات. قم بترقية الباقة للمزيد.', 403);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.create')) {
            return $this->errorResponse('غير مصرح لك بإضافة عقارات', 403);
        }

        $data = $request->validated();
        $property = $this->propertyService->createOfficeProperty($office->id, $data);

        return $this->successResponse($property, 'تم إضافة العقار بنجاح', 201);
    }

    /**
     * عرض تفاصيل عقار
     */
    public function show($id): JsonResponse
    {
        $office = $this->resolveOffice();

        // استخدام authorizeOfficeProperty لمنع ثغرة IDOR
        // استعلام واحد يتحقق من property_id و office_id معاً
        $property = $this->authorizeOfficeProperty($id, $office);

        // زيادة عدد المشاهدات
        $this->propertyService->incrementViews($id);

        return $this->successResponse($property);
    }

    /**
     * تحديث عقار
     */
    public function update(UpdatePropertyRequest $request, $id): JsonResponse
    {
        $office = $this->resolveOffice();

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.update')) {
            return $this->errorResponse('غير مصرح لك بتعديل العقارات', 403);
        }

        $data = $request->validated();
        $property = $this->propertyService->updateOfficeProperty($id, $office->id, $data);

        if (!$property) {
            return $this->errorResponse('العقار غير موجود أو غير مصرح لك بتعديله', 404);
        }

        return $this->successResponse($property, 'تم تحديث العقار بنجاح');
    }

    /**
     * حذف عقار
     */
    public function destroy($id): JsonResponse
    {
        $office = $this->resolveOffice();

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.delete')) {
            return $this->errorResponse('غير مصرح لك بحذف العقارات', 403);
        }

        $deleted = $this->propertyService->deleteOfficeProperty($id, $office->id);

        if (!$deleted) {
            return $this->errorResponse('العقار غير موجود أو غير مصرح لك بحذفه', 404);
        }

        return $this->successResponse(null, 'تم حذف العقار بنجاح');
    }

    /**
     * تحديث حالة العقار
     */
    public function updateStatus(UpdatePropertyStatusRequest $request, $id): JsonResponse
    {
        $office = $this->resolveOffice();

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.update')) {
            return $this->errorResponse('غير مصرح لك بتعديل حالة العقارات', 403);
        }

        $property = $this->propertyService->updateOfficeProperty(
            $id,
            $office->id,
            ['status' => $request->validated('status')]
        );

        if (!$property) {
            return $this->errorResponse('العقار غير موجود أو غير مصرح لك بتعديله', 404);
        }

        return $this->successResponse($property, 'تم تحديث حالة العقار بنجاح');
    }

    /**
     * إحصائيات عقارات المكتب
     */
    public function stats(): JsonResponse
    {
        $office = $this->resolveOffice();

        $stats = $this->propertyService->getOfficeStatistics($office->id);

        return $this->successResponse($stats);
    }
}
