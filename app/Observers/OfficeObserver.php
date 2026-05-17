<?php

namespace App\Observers;

use App\Models\Office;
use Illuminate\Support\Str;

class OfficeObserver
{
    /**
     * Handle the Office "creating" event.
     * توليد slug تلقائياً من الاسم عند إنشاء مكتب جديد
     */
    public function creating(Office $office): void
    {
        if (empty($office->slug) && !empty($office->name)) {
            $office->slug = Str::slug($office->name);
        }
    }
}
