<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;

class PropertyType extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'description',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    // Scope للأنواع النشطة
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope للترتيب
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('name', 'asc');
    }
}
