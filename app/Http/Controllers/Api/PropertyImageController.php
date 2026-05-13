<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PropertyImageService;
use App\Repositories\PropertyRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PropertyImageController extends Controller
{
    protected PropertyImageService $imageService;
    protected PropertyRepository $propertyRepository;

    public function __construct(
        PropertyImageService $imageService,
        PropertyRepository $propertyRepository
    ) {
        $this->imageService = $imageService;
        $this->propertyRepository = $propertyRepository;
    }

    /**
     * رفع صورة واحدة
     */
    public function store(Request $request, $propertyId): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من أن العقار تابع للمكتب
        $property = $this->propertyRepository->findOfficeProperty($propertyId, $office->id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بتعديله'
            ], 404);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('images.upload')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك برفع الصور'
            ], 403);
        }

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // 5MB
            'is_primary' => ['boolean']
        ]);

        try {
            $image = $this->imageService->uploadImage(
                $propertyId,
                $request->file('image'),
                $request->boolean('is_primary', false)
            );

            return response()->json([
                'success' => true,
                'message' => 'تم رفع الصورة بنجاح',
                'data' => [
                    'id' => $image->id,
                    'image_path' => $image->image_path,
                    'is_primary' => $image->is_primary,
                    'order' => $image->order,
                ]
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل رفع الصورة: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * رفع عدة صور
     */
    public function storeMultiple(Request $request, $propertyId): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من أن العقار تابع للمكتب
        $property = $this->propertyRepository->findOfficeProperty($propertyId, $office->id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بتعديله'
            ], 404);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('images.upload')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك برفع الصور'
            ], 403);
        }

        $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // 5MB
        ]);

        try {
            $uploadedImages = $this->imageService->uploadMultipleImages(
                $propertyId,
                $request->file('images')
            );

            return response()->json([
                'success' => true,
                'message' => 'تم رفع الصور بنجاح',
                'data' => array_map(function ($image) {
                    return [
                        'id' => $image->id,
                        'image_path' => $image->image_path,
                        'is_primary' => $image->is_primary,
                        'order' => $image->order,
                    ];
                }, $uploadedImages)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل رفع الصور: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * عرض صور العقار
     */
    public function index($propertyId): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من أن العقار تابع للمكتب
        $property = $this->propertyRepository->findOfficeProperty($propertyId, $office->id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بعرضه'
            ], 404);
        }

        $images = $this->imageService->getPropertyImages($propertyId);

        return response()->json([
            'success' => true,
            'data' => $images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'image_path' => $image->image_path,
                    'is_primary' => $image->is_primary,
                    'order' => $image->order,
                ];
            })
        ]);
    }

    /**
     * تعيين صورة كرئيسية
     */
    public function setPrimary($propertyId, $imageId): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من أن العقار تابع للمكتب
        $property = $this->propertyRepository->findOfficeProperty($propertyId, $office->id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بتعديله'
            ], 404);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('images.upload')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتعديل الصور'
            ], 403);
        }

        try {
            $result = $this->imageService->setPrimary($imageId, $propertyId);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تعيين الصورة كرئيسية بنجاح'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل تعيين الصورة كرئيسية'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * حذف صورة
     */
    public function destroy($propertyId, $imageId): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من أن العقار تابع للمكتب
        $property = $this->propertyRepository->findOfficeProperty($propertyId, $office->id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بتعديله'
            ], 404);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('images.upload')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بحذف الصور'
            ], 403);
        }

        try {
            $result = $this->imageService->deleteImage($imageId, $propertyId);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم حذف الصورة بنجاح'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'الصورة غير موجودة'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * إعادة ترتيب الصور
     */
    public function reorder(Request $request, $propertyId): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // التحقق من أن العقار تابع للمكتب
        $property = $this->propertyRepository->findOfficeProperty($propertyId, $office->id);

        if (!$property) {
            return response()->json([
                'success' => false,
                'message' => 'العقار غير موجود أو غير مصرح لك بتعديله'
            ], 404);
        }

        // التحقق من الصلاحيات
        if (!auth()->user()->hasPermission('images.upload')) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بتعديل الصور'
            ], 403);
        }

        $request->validate([
            'image_ids' => ['required', 'array'],
            'image_ids.*' => ['required', 'integer', 'exists:property_images,id']
        ]);

        try {
            $result = $this->imageService->reorderImages($propertyId, $request->image_ids);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إعادة ترتيب الصور بنجاح'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'فشل إعادة ترتيب الصور'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
}
