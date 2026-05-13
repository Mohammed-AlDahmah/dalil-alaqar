<?php

namespace App\Services;

use App\Repositories\PropertyImageRepository;
use App\Repositories\PropertyRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PropertyImageService
{
    protected PropertyImageRepository $imageRepository;
    protected PropertyRepository $propertyRepository;

    public function __construct(
        PropertyImageRepository $imageRepository,
        PropertyRepository $propertyRepository
    ) {
        $this->imageRepository = $imageRepository;
        $this->propertyRepository = $propertyRepository;
    }

    /**
     * رفع صورة لعقار
     */
    public function uploadImage(int $propertyId, $imageFile, bool $isPrimary = false)
    {
        try {
            DB::beginTransaction();

            $image = $this->imageRepository->uploadImage($propertyId, $imageFile, $isPrimary);

            // تسجيل النشاط
            $property = $this->propertyRepository->find($propertyId);
            activity()
                ->performedOn($property)
                ->causedBy(auth()->user())
                ->withProperties(['image_id' => $image->id])
                ->log('تم رفع صورة للعقار');

            DB::commit();

            return $image;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error uploading property image: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * رفع عدة صور
     */
    public function uploadMultipleImages(int $propertyId, array $imageFiles)
    {
        $uploadedImages = [];

        foreach ($imageFiles as $imageFile) {
            try {
                $uploadedImages[] = $this->uploadImage($propertyId, $imageFile);
            } catch (\Exception $e) {
                Log::error('Error uploading image: ' . $e->getMessage());
                // نكمل رفع باقي الصور
            }
        }

        return $uploadedImages;
    }

    /**
     * تعيين صورة كرئيسية
     */
    public function setPrimary(int $imageId, int $propertyId): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->imageRepository->setPrimary($imageId, $propertyId);

            if ($result) {
                // تسجيل النشاط
                $property = $this->propertyRepository->find($propertyId);
                activity()
                    ->performedOn($property)
                    ->causedBy(auth()->user())
                    ->withProperties(['image_id' => $imageId])
                    ->log('تم تعيين صورة رئيسية للعقار');

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error setting primary image: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * حذف صورة
     */
    public function deleteImage(int $imageId, int $propertyId): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->imageRepository->deleteImage($imageId, $propertyId);

            if ($result) {
                // تسجيل النشاط
                $property = $this->propertyRepository->find($propertyId);
                activity()
                    ->performedOn($property)
                    ->causedBy(auth()->user())
                    ->withProperties(['image_id' => $imageId])
                    ->log('تم حذف صورة من العقار');

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting property image: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * الحصول على صور عقار
     */
    public function getPropertyImages(int $propertyId)
    {
        return $this->imageRepository->getPropertyImages($propertyId);
    }

    /**
     * إعادة ترتيب الصور
     */
    public function reorderImages(int $propertyId, array $imageIds): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->imageRepository->reorderImages($propertyId, $imageIds);

            if ($result) {
                // تسجيل النشاط
                $property = $this->propertyRepository->find($propertyId);
                activity()
                    ->performedOn($property)
                    ->causedBy(auth()->user())
                    ->log('تم إعادة ترتيب صور العقار');

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error reordering images: ' . $e->getMessage());
            throw $e;
        }
    }
}
