<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;

class Currency extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'name_en',
        'code',
        'symbol',
        'exchange_rate',
        'is_default',
        'is_active',
        'decimal_places',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'exchange_rate' => 'decimal:4',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'decimal_places' => 'integer',
        ];
    }

    // العلاقات
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function plans()
    {
        return $this->hasMany(Plan::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    // Helper Methods
    public static function getDefault(): ?self
    {
        return static::where('is_default', true)->first();
    }

    /**
     * تنسيق المبلغ بالعملة
     */
    public function format(float $amount): string
    {
        $formatted = number_format($amount, $this->decimal_places, '.', ',');

        if ($this->position === 'before') {
            return $this->symbol . ' ' . $formatted;
        }

        return $formatted . ' ' . $this->symbol;
    }
}
