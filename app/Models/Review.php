<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;

class Review extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'office_id',
        'reviewer_name',
        'reviewer_phone',
        'rating',
        'comment',
        'is_approved',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_approved' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function scopeApproved($q)
    {
        return $q->where('is_approved', true);
    }

    public function scopeForOffice($q, $id)
    {
        return $q->where('office_id', $id);
    }
}
