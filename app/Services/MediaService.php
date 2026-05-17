<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Collection;

/**
 * خدمة مركزية لإدارة الوسائط (صور + فيديو)
 *
 * تغليف Spatie Media Library بطبقة واحدة تسهّل:
 * - التبديل بين أنظمة التخزين (Local, S3, R2)
 * - توحيد العمليات عبر جميع الكيانات
 * - إدارة الصورة الرئيسية والمعرض والفيديو
 */
class MediaService
{
    /**
     * الـ disk المستخدم للتخزين (من config/media.php)
     */
    protected string $disk;

    public function __construct()
    {
        $this->disk = config('media.disk', 'public');
    }

    /**
     * رفع صورة رئيسية لكيان
     */
    public function uploadPrimaryImage(HasMedia $model, UploadedFile $file): Media
    {
        // حذف الصورة الرئيسية القديمة (single file)
        $model->clearMediaCollection('primary_image');

        return $model->addMedia($file)
            ->usingFileName($this->generateFileName($file))
            ->toMediaCollection('primary_image', $this->disk);
    }

    /**
     * إضافة صورة للمعرض
     */
    public function addToGallery(HasMedia $model, UploadedFile $file): Media
    {
        $maxFiles = config('media.collections.gallery.max_files', 20);
        $currentCount = $model->getMedia('gallery')->count();

        if ($currentCount >= $maxFiles) {
            throw new \Exception("تم الوصول للحد الأقصى من الصور ({$maxFiles})");
        }

        return $model->addMedia($file)
            ->usingFileName($this->generateFileName($file))
            ->toMediaCollection('gallery', $this->disk);
    }

    /**
     * إضافة عدة صور للمعرض
     */
    public function addMultipleToGallery(HasMedia $model, array $files): array
    {
        $uploaded = [];
        foreach ($files as $file) {
            $uploaded[] = $this->addToGallery($model, $file);
        }
        return $uploaded;
    }

    /**
     * رفع فيديو لكيان
     */
    public function uploadVideo(HasMedia $model, UploadedFile $file): Media
    {
        // حذف الفيديو القديم (single file)
        $model->clearMediaCollection('video');

        return $model->addMedia($file)
            ->usingFileName($this->generateFileName($file))
            ->toMediaCollection('video', $this->disk);
    }

    /**
     * رفع شعار (logo)
     */
    public function uploadLogo(HasMedia $model, UploadedFile $file): Media
    {
        $model->clearMediaCollection('logo');

        return $model->addMedia($file)
            ->usingFileName($this->generateFileName($file))
            ->toMediaCollection('logo', $this->disk);
    }

    /**
     * رفع بانر (banner)
     */
    public function uploadBanner(HasMedia $model, UploadedFile $file): Media
    {
        $model->clearMediaCollection('banner');

        return $model->addMedia($file)
            ->usingFileName($this->generateFileName($file))
            ->toMediaCollection('banner', $this->disk);
    }

    /**
     * الحصول على URL الصورة الرئيسية
     */
    public function getPrimaryImageUrl(HasMedia $model): ?string
    {
        $media = $model->getFirstMedia('primary_image');
        return $media?->getUrl() ?? config('media.collections.primary_image.fallback_url');
    }

    /**
     * الحصول على صور المعرض
     */
    public function getGallery(HasMedia $model): Collection
    {
        return $model->getMedia('gallery')->map(function (Media $media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'name' => $media->file_name,
                'size' => $media->size,
                'order' => $media->order_column,
            ];
        });
    }

    /**
     * الحصول على URL الفيديو
     */
    public function getVideoUrl(HasMedia $model): ?string
    {
        return $model->getFirstMediaUrl('video') ?: null;
    }

    /**
     * الحصول على URL الشعار
     */
    public function getLogoUrl(HasMedia $model): ?string
    {
        $media = $model->getFirstMedia('logo');
        return $media?->getUrl() ?? config('media.collections.logo.fallback_url');
    }

    /**
     * حذف وسيط محدد بالـ ID
     */
    public function deleteMedia(int $mediaId): bool
    {
        $media = Media::find($mediaId);
        if ($media) {
            $media->delete();
            return true;
        }
        return false;
    }

    /**
     * حذف جميع وسائط مجموعة معينة
     */
    public function clearCollection(HasMedia $model, string $collection): void
    {
        $model->clearMediaCollection($collection);
    }

    /**
     * إعادة ترتيب صور المعرض
     */
    public function reorderGallery(HasMedia $model, array $mediaIds): void
    {
        Media::setNewOrder($mediaIds);
    }

    /**
     * تعيين صورة من المعرض كصورة رئيسية
     */
    public function setAsPrimary(HasMedia $model, int $mediaId): Media
    {
        $media = $model->getMedia('gallery')->firstWhere('id', $mediaId);

        if (!$media) {
            throw new \Exception('الصورة غير موجودة في المعرض');
        }

        // نقل الصورة الرئيسية الحالية للمعرض
        $currentPrimary = $model->getFirstMedia('primary_image');
        if ($currentPrimary) {
            $currentPrimary->move($model, 'gallery', $this->disk);
        }

        // نقل الصورة المختارة لتكون رئيسية
        $media->move($model, 'primary_image', $this->disk);

        return $media->fresh();
    }

    /**
     * الحصول على جميع الوسائط لكيان (ملخص)
     */
    public function getAllMedia(HasMedia $model): array
    {
        return [
            'primary_image' => $this->getPrimaryImageUrl($model),
            'gallery' => $this->getGallery($model),
            'video' => $this->getVideoUrl($model),
        ];
    }

    /**
     * توليد اسم ملف فريد
     */
    protected function generateFileName(UploadedFile $file): string
    {
        return \Illuminate\Support\Str::uuid() . '.' . $file->getClientOriginalExtension();
    }

    /**
     * الحصول على الـ disk الحالي
     */
    public function getDisk(): string
    {
        return $this->disk;
    }

    /**
     * تغيير الـ disk (للاختبار أو التبديل الديناميكي)
     */
    public function setDisk(string $disk): self
    {
        $this->disk = $disk;
        return $this;
    }
}
