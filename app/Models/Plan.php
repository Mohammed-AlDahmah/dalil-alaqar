<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\BaseModel;

class Plan extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'currency_id',
        'price_monthly',
        'price_quarterly',
        'price_semi_annual',
        'price_annual',
        'max_properties',
        'max_employees',
        'trial_days',
        'features',
        'priority_level',
        'is_active',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'price_monthly' => 'decimal:2',
            'price_quarterly' => 'decimal:2',
            'price_semi_annual' => 'decimal:2',
            'price_annual' => 'decimal:2',
            'max_properties' => 'integer',
            'max_employees' => 'integer',
            'trial_days' => 'integer',
            'priority_level' => 'integer',
            'features' => 'array',
            'is_active' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    // العلاقات
    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    // Helper Methods
    public function getPriceForPeriod(string $period): float
    {
        return match($period) {
            'trial' => 0,
            'monthly' => $this->price_monthly,
            'quarterly' => $this->price_quarterly,
            'semi_annual' => $this->price_semi_annual,
            'annual' => $this->price_annual,
            default => 0,
        };
    }

    public function isUnlimitedProperties(): bool
    {
        return $this->max_properties === 0;
    }

    public function isUnlimitedEmployees(): bool
    {
        return $this->max_employees === 0;
    }

    public function hasTrial(): bool
    {
        return $this->trial_days > 0;
    }
}
