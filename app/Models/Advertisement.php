<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\HasMediaCollections;

class Advertisement extends BaseModel implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasMediaCollections;

    /**
     * تسجيل مجموعات الوسائط
     */
    public function registerMediaCollections(): void
    {
        $this->registerDefaultMediaCollections();

        // بانر الإعلان
        $this->addMediaCollection('banner')
            ->singleFile()
            ->useDisk(config('media.disk', 'public'))
            ->acceptsMimeTypes(config('media.collections.banner.accepted_mimes', []));
    }

    protected $fillable = [
        'title',
        'description',
        'image',
        'link',
        'position',
        'order',
        'office_id',
        'start_date',
        'end_date',
        'views_count',
        'clicks_count',
        'is_active',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
            'views_count' => 'integer',
            'clicks_count' => 'integer',
            'order' => 'integer',
        ];
    }

    // العلاقات
    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('status', 'active')
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now());
    }

    public function scopePosition($query, string $position)
    {
        return $query->where('position', $position);
    }

    // Helper Methods
    public function isExpired(): bool
    {
        return $this->end_date->isPast();
    }

    public function isRunning(): bool
    {
        return $this->is_active
            && $this->status === 'active'
            && $this->start_date->isPast()
            && $this->end_date->isFuture();
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function incrementClicks(): void
    {
        $this->increment('clicks_count');
    }
}
