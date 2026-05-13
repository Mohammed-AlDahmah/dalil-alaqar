<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'image_path',
        'is_primary',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'order' => 'integer',
        ];
    }

    // العلاقات
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    // Helper Methods
    public function isPrimary(): bool
    {
        return $this->is_primary;
    }

    public function getFullUrl(): string
    {
        return asset('storage/' . $this->image_path);
    }

    // Auto-set primary if first image
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($image) {
            // إذا كانت أول صورة للعقار، اجعلها رئيسية تلقائياً
            if (!PropertyImage::where('property_id', $image->property_id)->exists()) {
                $image->is_primary = true;
                $image->order = 0;
            } else {
                // إذا تم تحديدها كرئيسية، ألغِ الرئيسية السابقة
                if ($image->is_primary) {
                    PropertyImage::where('property_id', $image->property_id)
                                 ->where('is_primary', true)
                                 ->update(['is_primary' => false]);
                }
                
                // احسب الترتيب التلقائي
                if ($image->order === 0) {
                    $maxOrder = PropertyImage::where('property_id', $image->property_id)
                                             ->max('order');
                    $image->order = $maxOrder + 1;
                }
            }
        });

        static::updating(function ($image) {
            // إذا تم تحديدها كرئيسية، ألغِ الرئيسية السابقة
            if ($image->is_primary && $image->isDirty('is_primary')) {
                PropertyImage::where('property_id', $image->property_id)
                             ->where('id', '!=', $image->id)
                             ->where('is_primary', true)
                             ->update(['is_primary' => false]);
            }
        });
    }
}
