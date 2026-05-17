<?php

namespace App\Traits;

/**
 * Trait يُضاف لأي Model يحتاج نظام الوسائط المركزي
 * يسجّل المجموعات الافتراضية: صورة رئيسية + معرض + فيديو
 *
 * الاستخدام:
 * 1. Model يطبّق HasMedia interface
 * 2. Model يستخدم InteractsWithMedia + HasMediaCollections traits
 * 3. Model يعرّف registerMediaCollections() ويستدعي $this->registerDefaultMediaCollections()
 */
trait HasMediaCollections
{
    /**
     * تسجيل المجموعات الافتراضية — يُستدعى من registerMediaCollections() في الـ Model
     */
    protected function registerDefaultMediaCollections(): void
    {
        $disk = config('media.disk', 'public');

        // صورة رئيسية (واحدة فقط)
        $this->addMediaCollection('primary_image')
            ->singleFile()
            ->useDisk($disk)
            ->acceptsMimeTypes(config('media.collections.primary_image.accepted_mimes', []))
            ->useFallbackUrl(config('media.collections.primary_image.fallback_url', ''));

        // معرض صور (متعدد)
        $this->addMediaCollection('gallery')
            ->useDisk($disk)
            ->acceptsMimeTypes(config('media.collections.gallery.accepted_mimes', []));

        // فيديو (واحد فقط)
        $this->addMediaCollection('video')
            ->singleFile()
            ->useDisk($disk)
            ->acceptsMimeTypes(config('media.collections.video.accepted_mimes', []));
    }

    /**
     * Helper: الحصول على URL الصورة الرئيسية
     */
    public function getPrimaryImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('primary_image') ?: config('media.collections.primary_image.fallback_url');
    }

    /**
     * Helper: الحصول على URL الفيديو
     */
    public function getVideoUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('video') ?: null;
    }

    /**
     * Helper: الحصول على عدد صور المعرض
     */
    public function getGalleryCountAttribute(): int
    {
        return $this->getMedia('gallery')->count();
    }
}
