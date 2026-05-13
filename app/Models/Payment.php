<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Payment extends BaseModel implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'office_id',
        'subscription_id',
        'plan_id',
        'billing_period',
        'amount',
        'payment_method',
        'payment_proof',
        'payment_date',
        'payment_status',
        'confirmed_by',
        'confirmed_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'confirmed_at' => 'datetime',
        ];
    }

    // العلاقات
    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function confirmedBy()
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('payment_status', 'confirmed');
    }

    public function scopeRejected($query)
    {
        return $query->where('payment_status', 'rejected');
    }

    // Helper Methods
    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->payment_status === 'confirmed';
    }

    public function isRejected(): bool
    {
        return $this->payment_status === 'rejected';
    }

    // Media Library Collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('payment_proof')
             ->singleFile()
             ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'application/pdf']);
    }
}
