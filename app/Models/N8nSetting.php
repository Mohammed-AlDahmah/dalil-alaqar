<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class N8nSetting extends Model
{
    protected $fillable = [
        'whatsapp_webhook_url',
        'in_app_webhook_url',
        'api_key',
        'is_enabled',
        'last_tested_at',
        'last_test_status',
        'welcome_message',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'api_key' => 'encrypted',
            'last_tested_at' => 'datetime',
        ];
    }

    /**
     * العلاقات
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
