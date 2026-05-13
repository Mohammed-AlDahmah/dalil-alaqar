<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "تحديث منشئ عقارات المكتب 10...\n";
echo str_repeat("=", 60) . "\n\n";

// الحصول على المستخدم الصحيح (أحمد محمد المحدث - s@gmail.com)
$correctOwner = App\Models\User::where('email', 's@gmail.com')->first();

if (!$correctOwner) {
    echo "❌ المستخدم s@gmail.com غير موجود\n";
    exit(1);
}

echo "المنشئ الصحيح:\n";
echo "- ID: {$correctOwner->id}\n";
echo "- الاسم: {$correctOwner->name}\n";
echo "- البريد: {$correctOwner->email}\n";
echo "- Office ID: {$correctOwner->office_id}\n";
echo "\n";

// الحصول على جميع عقارات المكتب 10
$properties = App\Models\Property::where('office_id', 10)->get();

echo "عقارات المكتب 10:\n";
echo str_repeat("-", 60) . "\n";

foreach ($properties as $property) {
    $oldCreatorId = $property->created_by;
    
    echo "العقار #{$property->id}: {$property->title}\n";
    echo "  - created_by القديم: " . ($oldCreatorId ?? 'NULL') . "\n";
    
    // تحديث created_by
    $property->created_by = $correctOwner->id;
    $property->save();
    
    echo "  ✅ created_by الجديد: {$correctOwner->id} ({$correctOwner->name})\n\n";
}

echo str_repeat("=", 60) . "\n";
echo "✅ تم تحديث جميع العقارات بنجاح!\n";
