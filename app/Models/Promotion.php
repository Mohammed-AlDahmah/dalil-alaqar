<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\HasMediaCollections;

class Promotion extends BaseModel implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasMediaCollections;

    /**
     * تسجيل مجموعات الوسائط
     */
    public function registerMediaCollections(): void
    {
        $this->registerDefaultMediaCollections();
    }

    protected $fillable = [
        'title',
        'description',
        'image',
        'type',
        'discount_value',
        'office_id',
        'property_id',
        'plan_id',
        'start_date',
        'end_date',
        'terms',
        'max_usage',
        'usage_count',
        'is_active',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
            'discount_value' => 'decimal:2',
            'max_usage' => 'integer',
            'usage_count' => 'integer',
        ];
    }

    // العلاقات
    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('status', 'active')
                     ->where('start_date', '<=', now())
                     ->where('end_date', '>=', now());
    }

    public function scopeForOffice($query, int $officeId)
    {
        return $query->where('office_id', $officeId);
    }

    // Helper Methods
    public function isExpired(): bool
    {
        return $this->end_date->isPast();
    }

    public function isAvailable(): bool
    {
        if (!$this->is_active || $this->status !== 'active') return false;
        if ($this->isExpired()) return false;
        if ($this->max_usage && $this->usage_count >= $this->max_usage) return false;
        return true;
    }

    public function getDiscountLabel(): string
    {
        return match ($this->type) {
            'percentage' => $this->discount_value . '%',
            'fixed_amount' => $this->discount_value . ' ر.ي',
            'free_feature' => 'ميزة مجانية',
            default => '',
        };
    }

    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }
}
