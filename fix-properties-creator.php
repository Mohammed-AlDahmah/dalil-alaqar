<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "إصلاح created_by للعقارات...\n";
echo str_repeat("=", 60) . "\n\n";

// الحصول على جميع العقارات التي ليس لها created_by
$properties = App\Models\Property::whereNull('created_by')->get();

if ($properties->count() === 0) {
    echo "✅ جميع العقارات لديها created_by\n";
    exit(0);
}

echo "تم العثور على {$properties->count()} عقار بدون created_by\n\n";

foreach ($properties as $property) {
    echo "العقار #{$property->id}: {$property->title}\n";
    echo "  - Office ID: {$property->office_id}\n";
    
    // الحصول على صاحب المكتب
    $office = App\Models\Office::find($property->office_id);
    
    if (!$office) {
        echo "  ❌ المكتب غير موجود\n\n";
        continue;
    }
    
    // الحصول على صاحب المكتب (office_owner)
    $owner = App\Models\User::where('office_id', $office->id)
                            ->where('user_type', 'office_owner')
                            ->first();
    
    if (!$owner) {
        echo "  ❌ صاحب المكتب غير موجود\n\n";
        continue;
    }
    
    // تحديث created_by
    $property->created_by = $owner->id;
    $property->save();
    
    echo "  ✅ تم التحديث: created_by = {$owner->id} ({$owner->name})\n\n";
}

echo str_repeat("=", 60) . "\n";
echo "✅ تم إصلاح جميع العقارات بنجاح!\n";
