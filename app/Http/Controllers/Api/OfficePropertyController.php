<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OfficePropertyController extends Controller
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
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        $perPage = $request->input('per_page', 15);
        $filters = $request->only([
            'search',
            'property_type_id',
            'offer_type_id',
            'status',
            'governorate_id',
            'district_id',
            'area_id',
            'price_min',
            'price_max',
        ]);

        $properties = $this->propertyService->getOfficeProperties($office->id, $filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $properties
        ]);
    }

    /**
     * إضافة عقار جديد
     */
    public function store(StorePropertyRequest $request): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من الاشتراك النشط
        if (!$office->hasActiveSubscription()) {
            return response()->json([
                'success' => false,
                'message' => 'الاشتراك غير نشط. يرجى تجديد الاشتراك لإضافة عقارات.'
            ], 403);
        }

        // التحقق من الحد الأقصى للعقارات
        if (!$office->canAddProperty()) {
            return response()->json([
                'success' => false,
                'message' => 'تم الوصول للحد الأقصى من العقارات. قم بترقية الباقة للمزيد.'
            ], 403);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.create')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بإضافة عقارات'
            ], 403);
        }

        $data = $request->validated();
        $property = $this->propertyService->createOfficeProperty($office->id, $data);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة العقار بنجاح',
            'data' => $property
        ], 201);
    }

    /**
     * عرض تفاصيل عقار
     */
    public function show($id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        $property = $this->propertyService->getPropertyById($id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود'
            ], 404);
        }

        // التحقق من أن العقار تابع لنفس المكتب
        if ($property->office_id !== $office->id) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بعرض هذا العقار'
            ], 403);
        }

        // زيادة عدد المشاهدات
        $this->propertyService->incrementViews($id);

        return response()->json([
            'success' => true,
            'data' => $property
        ]);
    }

    /**
     * تحديث عقار
     */
    public function update(UpdatePropertyRequest $request, $id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.update')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتعديل العقارات'
            ], 403);
        }

        $data = $request->validated();
        $property = $this->propertyService->updateOfficeProperty($id, $office->id, $data);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بتعديله'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث العقار بنجاح',
            'data' => $property
        ]);
    }

    /**
     * حذف عقار
     */
    public function destroy($id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.delete')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بحذف العقارات'
            ], 403);
        }

        $deleted = $this->propertyService->deleteOfficeProperty($id, $office->id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بحذفه'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حذف العقار بنجاح'
        ]);
    }

    /**
     * تحديث حالة العقار
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('properties.update')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتعديل حالة العقارات'
            ], 403);
        }

        $request->validate([
            'status' => ['required', 'in:available,reserved,sold,rented']
        ]);

        $property = $this->propertyService->updateOfficeProperty(
            $id,
            $office->id,
            ['status' => $request->status]
        );

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بتعديله'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة العقار بنجاح',
            'data' => $property
        ]);
    }

    /**
     * إحصائيات عقارات المكتب
     */
    public function stats(): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        $stats = $this->propertyService->getOfficeStatistics($office->id);

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
