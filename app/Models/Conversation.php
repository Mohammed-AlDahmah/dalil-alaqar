<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;

class Conversation extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'type',
        'subject',
        'office_id',
        'guest_name',
        'guest_phone',
        'guest_email',
        'status',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latest();
    }

    public function scopeOpen($q)
    {
        return $q->where('status', 'open');
    }
}
