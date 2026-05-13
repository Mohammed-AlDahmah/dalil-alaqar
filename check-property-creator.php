<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$propertyId = $argv[1] ?? 88;

echo "التحقق من معلومات منشئ العقار {$propertyId}...\n";
echo str_repeat("=", 60) . "\n\n";

$property = App\Models\Property::with(['creator', 'updater'])->find($propertyId);

if (!$property) {
    echo "❌ العقار غير موجود\n";
    exit(1);
}

echo "معلومات العقار:\n";
echo "- ID: {$property->id}\n";
echo "- العنوان: {$property->title}\n";
echo "- created_by: " . ($property->created_by ?? 'NULL') . "\n";
echo "- updated_by: " . ($property->updated_by ?? 'NULL') . "\n";
echo "\n";

if ($property->created_by) {
    if ($property->creator) {
        echo "✅ المنشئ موجود:\n";
        echo "   - ID: {$property->creator->id}\n";
        echo "   - الاسم: {$property->creator->name}\n";
        echo "   - البريد: {$property->creator->email}\n";
    } else {
        echo "❌ created_by موجود لكن المستخدم محذوف\n";
        echo "   - created_by: {$property->created_by}\n";
    }
} else {
    echo "❌ created_by = NULL\n";
    echo "\n";
    echo "💡 الحل: قم بتحديث العقار لإضافة created_by\n";
    echo "\n";
    echo "يمكنك تشغيل:\n";
    echo "UPDATE properties SET created_by = 9 WHERE id = {$propertyId};\n";
}

echo "\n";

if ($property->updated_by) {
    if ($property->updater) {
        echo "✅ المحدث موجود:\n";
        echo "   - ID: {$property->updater->id}\n";
        echo "   - الاسم: {$property->updater->name}\n";
        echo "   - البريد: {$property->updater->email}\n";
    } else {
        echo "⚠️ updated_by موجود لكن المستخدم محذوف\n";
        echo "   - updated_by: {$property->updated_by}\n";
    }
} else {
    echo "ℹ️ updated_by = NULL (لم يتم تحديث العقار بعد)\n";
}
