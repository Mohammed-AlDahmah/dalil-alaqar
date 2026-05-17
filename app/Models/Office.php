<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\HasMediaCollections;

class Office extends BaseModel implements HasMedia
{
    use HasFactory, InteractsWithMedia, HasMediaCollections;

    /**
     * تسجيل مجموعات الوسائط
     */
    public function registerMediaCollections(): void
    {
        $this->registerDefaultMediaCollections();

        $disk = config('media.disk', 'public');

        $this->addMediaCollection('logo')
            ->singleFile()
            ->useDisk($disk)
            ->useFallbackUrl('/images/default-office-logo.png');

        $this->addMediaCollection('commercial_license')
            ->singleFile()
            ->useDisk($disk);
    }

    protected $fillable = [
        'name',
        'owner_name',
        'slug',
        'logo',
        'email',
        'phone',
        'mobile_phone',
        'whatsapp_number',
        'commercial_license',
        'license_number',
        'description',
        'website',
        'facebook',
        'instagram',
        'twitter',
        'governorate_id',
        'district_id',
        'address',
        'latitude',
        'longitude',
        'subscription_type',
        'subscription_start_date',
        'subscription_end_date',
        'max_properties',
        'is_verified',
        'verification_date',
        'rating',
        'total_ratings',
        'total_properties',
        'total_views',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'verification_date' => 'datetime',
            'subscription_start_date' => 'date',
            'subscription_end_date' => 'date',
            'rating' => 'decimal:2',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'max_properties' => 'integer',
            'total_ratings' => 'integer',
            'total_properties' => 'integer',
            'total_views' => 'integer',
        ];
    }

    // العلاقات
    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // العلاقات مع الاشتراكات
    public function subscription()
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latest();
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeWithActiveSubscription($query)
    {
        return $query->whereNotNull('subscription_end_date')
                     ->where('subscription_end_date', '>=', now());
    }

    // Helper Methods
    public function hasActiveSubscription()
    {
        return $this->subscription()->exists();
    }

    public function canAddProperty()
    {
        $activeSubscription = $this->subscription;

        if (!$activeSubscription) {
            return false;
        }

        $plan = $activeSubscription->plan;

        if ($plan->max_properties == 0) {
            return true; // unlimited
        }

        return $this->total_properties < $plan->max_properties;
    }

    public function canAddEmployee()
    {
        // التحقق من الاشتراك النشط فقط (لا يوجد حد أقصى للموظفين)
        return $this->hasActiveSubscription();
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isSuspended()
    {
        return $this->status === 'suspended';
    }

}
