<?php

namespace App\Repositories;

use App\Models\PropertyImage;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Support\Facades\Storage;

class PropertyImageRepository extends BaseRepository
{
    public function __construct(PropertyImage $model)
    {
        parent::__construct($model);
    }

    /**
     * رفع صورة لعقار
     */
    public function uploadImage(int $propertyId, $imageFile, bool $isPrimary = false): PropertyImage
    {
        // رفع الصورة
        $path = $imageFile->store('properties/images', 'public');

        // الحصول على آخر ترتيب
        $lastOrder = $this->model->where('property_id', $propertyId)->max('order') ?? 0;

        // إذا كانت الصورة الأولى، تصبح رئيسية تلقائياً
        $isFirstImage = $this->model->where('property_id', $propertyId)->count() === 0;

        return $this->model->create([
            'property_id' => $propertyId,
            'image_path' => $path,
            'is_primary' => $isPrimary || $isFirstImage,
            'order' => $lastOrder + 1,
        ]);
    }

    /**
     * تعيين صورة كرئيسية
     */
    public function setPrimary(int $imageId, int $propertyId): bool
    {
        // إلغاء الرئيسية السابقة
        $this->model->where('property_id', $propertyId)
            ->where('is_primary', true)
            ->update(['is_primary' => false]);

        // تعيين الجديدة كرئيسية
        return $this->model->where('id', $imageId)
            ->where('property_id', $propertyId)
            ->update(['is_primary' => true]);
    }

    /**
     * حذف صورة
     */
    public function deleteImage(int $imageId, int $propertyId): bool
    {
        $image = $this->model->where('id', $imageId)
            ->where('property_id', $propertyId)
            ->first();

        if (!$image) {
            return false;
        }

        // حذف الملف من التخزين
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        // إذا كانت الصورة رئيسية، جعل أول صورة أخرى رئيسية
        if ($image->is_primary) {
            $nextImage = $this->model->where('property_id', $propertyId)
                ->where('id', '!=', $imageId)
                ->orderBy('order')
                ->first();

            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return $image->delete();
    }

    /**
     * الحصول على صور عقار
     */
    public function getPropertyImages(int $propertyId)
    {
        return $this->model->where('property_id', $propertyId)
            ->orderBy('order')
            ->get();
    }

    /**
     * إعادة ترتيب الصور
     */
    public function reorderImages(int $propertyId, array $imageIds): bool
    {
        foreach ($imageIds as $order => $imageId) {
            $this->model->where('id', $imageId)
                ->where('property_id', $propertyId)
                ->update(['order' => $order + 1]);
        }

        return true;
    }

    /**
     * حذف جميع صور عقار
     */
    public function deleteAllPropertyImages(int $propertyId): bool
    {
        $images = $this->model->where('property_id', $propertyId)->get();

        foreach ($images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
            $image->delete();
        }

        return true;
    }
}
