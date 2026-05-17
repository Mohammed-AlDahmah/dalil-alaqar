<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ReorderImagesRequest;
use App\Http\Requests\UploadImageRequest;
use App\Http\Requests\UploadMultipleImagesRequest;
use App\Services\PropertyImageService;
use Illuminate\Http\JsonResponse;

class PropertyImageController extends BaseOfficeController
{
    protected PropertyImageService $imageService;

    public function __construct(PropertyImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * رفع صورة واحدة
     */
    public function store(UploadImageRequest $request, $propertyId): JsonResponse
    {
        $office = $this->resolveOffice();
        $this->authorizeOfficeProperty($propertyId, $office);

        if (!auth()->user()->hasPermission('images.upload')) {
            return $this->errorResponse('غير مصرح لك برفع الصور', 403);
        }

        try {
            $image = $this->imageService->uploadImage(
                $propertyId,
                $request->file('image'),
                $request->boolean('is_primary', false)
            );

            return $this->successResponse([
                'id' => $image->id,
                'image_path' => $image->image_path,
                'is_primary' => $image->is_primary,
                'order' => $image->order,
            ], 'تم رفع الصورة بنجاح', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء رفع الصورة', 500);
        }
    }

    /**
     * رفع عدة صور
     */
    public function storeMultiple(UploadMultipleImagesRequest $request, $propertyId): JsonResponse
    {
        $office = $this->resolveOffice();
        $this->authorizeOfficeProperty($propertyId, $office);

        if (!auth()->user()->hasPermission('images.upload')) {
            return $this->errorResponse('غير مصرح لك برفع الصور', 403);
        }

        try {
            $uploadedImages = $this->imageService->uploadMultipleImages(
                $propertyId,
                $request->file('images')
            );

            return $this->successResponse(
                array_map(function ($image) {
                    return [
                        'id' => $image->id,
                        'image_path' => $image->image_path,
                        'is_primary' => $image->is_primary,
                        'order' => $image->order,
                    ];
                }, $uploadedImages),
                'تم رفع الصور بنجاح',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء رفع الصور', 500);
        }
    }

    /**
     * عرض صور العقار
     */
    public function index($propertyId): JsonResponse
    {
        $office = $this->resolveOffice();
        $this->authorizeOfficeProperty($propertyId, $office);

        $images = $this->imageService->getPropertyImages($propertyId);

        return $this->successResponse(
            $images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'image_path' => $image->image_path,
                    'is_primary' => $image->is_primary,
                    'order' => $image->order,
                ];
            })
        );
    }

    /**
     * تعيين صورة كرئيسية
     */
    public function setPrimary($propertyId, $imageId): JsonResponse
    {
        $office = $this->resolveOffice();
        $this->authorizeOfficeProperty($propertyId, $office);

        if (!auth()->user()->hasPermission('images.upload')) {
            return $this->errorResponse('غير مصرح لك بتعديل الصور', 403);
        }

        try {
            $result = $this->imageService->setPrimary($imageId, $propertyId);

            if ($result) {
                return $this->successResponse(null, 'تم تعيين الصورة كرئيسية بنجاح');
            }

            return $this->errorResponse('فشل تعيين الصورة كرئيسية', 500);
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء تعيين الصورة كرئيسية', 500);
        }
    }

    /**
     * حذف صورة
     */
    public function destroy($propertyId, $imageId): JsonResponse
    {
        $office = $this->resolveOffice();
        $this->authorizeOfficeProperty($propertyId, $office);

        if (!auth()->user()->hasPermission('images.upload')) {
            return $this->errorResponse('غير مصرح لك بحذف الصور', 403);
        }

        try {
            $result = $this->imageService->deleteImage($imageId, $propertyId);

            if ($result) {
                return $this->successResponse(null, 'تم حذف الصورة بنجاح');
            }

            return $this->errorResponse('الصورة غير موجودة', 404);
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء حذف الصورة', 500);
        }
    }

    /**
     * إعادة ترتيب الصور
     */
    public function reorder(ReorderImagesRequest $request, $propertyId): JsonResponse
    {
        $office = $this->resolveOffice();
        $this->authorizeOfficeProperty($propertyId, $office);

        if (!auth()->user()->hasPermission('images.upload')) {
            return $this->errorResponse('غير مصرح لك بتعديل الصور', 403);
        }

        try {
            $result = $this->imageService->reorderImages($propertyId, $request->validated('image_ids'));

            if ($result) {
                return $this->successResponse(null, 'تم إعادة ترتيب الصور بنجاح');
            }

            return $this->errorResponse('فشل إعادة ترتيب الصور', 500);
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء إعادة ترتيب الصور', 500);
        }
    }
}
