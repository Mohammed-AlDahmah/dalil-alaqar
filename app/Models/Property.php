<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\HasMediaCollections;

class Property extends BaseModel implements HasMedia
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
        'office_id',
        'property_type_id',
        'offer_type_id',
        'title',
        'description',
        'reference_number',
        'price',
        'currency_id',
        'price_negotiable',
        'governorate_id',
        'district_id',
        'neighborhood_id',
        'address',
        'latitude',
        'longitude',
        'status',
        'views_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'price_negotiable' => 'boolean',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'views_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    // العلاقات
    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function propertyType()
    {
        return $this->belongsTo(PropertyType::class);
    }

    public function offerType()
    {
        return $this->belongsTo(OfferType::class);
    }

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function neighborhood()
    {
        return $this->belongsTo(Neighborhood::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_primary', true);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }

    public function scopeForSale($query)
    {
        return $query->whereHas('offerType', function ($q) {
            $q->where('name', 'للبيع');
        });
    }

    public function scopeForRent($query)
    {
        return $query->whereHas('offerType', function ($q) {
            $q->where('name', 'للإيجار');
        });
    }

    public function scopeInGovernorate($query, $governorateId)
    {
        return $query->where('governorate_id', $governorateId);
    }

    public function scopeInDistrict($query, $districtId)
    {
        return $query->where('district_id', $districtId);
    }

    public function scopeInNeighborhood($query, $neighborhoodId)
    {
        return $query->where('neighborhood_id', $neighborhoodId);
    }

    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function scopeOrderByPriority($query)
    {
        return $query->join('offices', 'properties.office_id', '=', 'offices.id')
                     ->join('subscriptions', function ($join) {
                         $join->on('offices.id', '=', 'subscriptions.office_id')
                              ->where('subscriptions.status', 'active');
                     })
                     ->join('plans', 'subscriptions.plan_id', '=', 'plans.id')
                     ->select('properties.*')
                     ->orderBy('offices.rating', 'desc')
                     ->orderBy('plans.priority_level', 'desc')
                     ->orderBy('properties.published_at', 'desc');
    }

    // Helper Methods
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isReserved(): bool
    {
        return $this->status === 'reserved';
    }

    public function isSold(): bool
    {
        return $this->status === 'sold';
    }

    public function isRented(): bool
    {
        return $this->status === 'rented';
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null;
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function getPrimaryImageUrl(): ?string
    {
        return $this->primaryImage?->image_path;
    }

    public function hasLocation(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    // Auto-generate reference number
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($property) {
            if (empty($property->reference_number)) {
                $property->reference_number = self::generateReferenceNumber();
            }
        });
    }

    public static function generateReferenceNumber(): string
    {
        $year = now()->year;
        $lastProperty = self::whereYear('created_at', $year)
                            ->orderBy('id', 'desc')
                            ->first();

        $number = $lastProperty ? (int) substr($lastProperty->reference_number, -3) + 1 : 1;

        return sprintf('AQ-%d-%03d', $year, $number);
    }
}
