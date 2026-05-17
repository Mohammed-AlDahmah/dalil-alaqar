<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;

class Complaint extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'type',
        'subject',
        'message',
        'sender_name',
        'sender_email',
        'sender_phone',
        'office_id',
        'status',
        'admin_reply',
        'replied_at',
        'replied_by',
        'priority',
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function repliedBy()
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    public function scopeComplaints($q)
    {
        return $q->where('type', 'complaint');
    }

    public function scopeSuggestions($q)
    {
        return $q->where('type', 'suggestion');
    }
}
