<?php

namespace App\Observers;

use App\Models\Property;

class PropertyObserver
{
    /**
     * Handle the Property "created" event.
     * تحديث عداد العقارات في المكتب عند إنشاء عقار جديد
     */
    public function created(Property $property): void
    {
        $property->office()->increment('total_properties');
    }

    /**
     * Handle the Property "deleted" event.
     * تحديث عداد العقارات في المكتب عند حذف عقار
     */
    public function deleted(Property $property): void
    {
        $property->office()->decrement('total_properties');
    }
}
