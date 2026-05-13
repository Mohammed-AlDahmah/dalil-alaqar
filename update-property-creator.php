<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$propertyId = $argv[1] ?? null;
$newCreatorId = $argv[2] ?? null;

if (!$propertyId || !$newCreatorId) {
    echo "❌ الاستخدام: php update-property-creator.php <property_id> <new_creator_id>\n";
    echo "مثال: php update-property-creator.php 88 9\n";
    exit(1);
}

echo "تحديث منشئ العقار...\n";
echo str_repeat("=", 60) . "\n\n";

// التحقق من العقار
$property = App\Models\Property::find($propertyId);

if (!$property) {
    echo "❌ العقار غير موجود (ID: {$propertyId})\n";
    exit(1);
}

echo "العقار الحالي:\n";
echo "- ID: {$property->id}\n";
echo "- العنوان: {$property->title}\n";
echo "- created_by القديم: " . ($property->created_by ?? 'NULL') . "\n";
echo "\n";

// التحقق من المستخدم الجديد
$newCreator = App\Models\User::find($newCreatorId);

if (!$newCreator) {
    echo "❌ المستخدم الجديد غير موجود (ID: {$newCreatorId})\n";
    exit(1);
}

echo "المنشئ الجديد:\n";
echo "- ID: {$newCreator->id}\n";
echo "- الاسم: {$newCreator->name}\n";
echo "- البريد: {$newCreator->email}\n";
echo "- نوع المستخدم: {$newCreator->user_type}\n";
echo "- Office ID: {$newCreator->office_id}\n";
echo "\n";

// التحقق من أن المستخدم تابع لنفس المكتب
if ($property->office_id !== $newCreator->office_id) {
    echo "⚠️ تحذير: المستخدم الجديد تابع لمكتب مختلف!\n";
    echo "- مكتب العقار: {$property->office_id}\n";
    echo "- مكتب المستخدم: {$newCreator->office_id}\n";
    echo "\n";
    echo "هل تريد المتابعة؟ (y/n): ";
    $confirm = trim(fgets(STDIN));
    
    if (strtolower($confirm) !== 'y') {
        echo "تم الإلغاء\n";
        exit(0);
    }
}

// تحديث created_by
$property->created_by = $newCreatorId;
$property->save();

echo "✅ تم التحديث بنجاح!\n";
echo "- created_by الجديد: {$property->created_by}\n";
echo "- اسم المنشئ: {$newCreator->name}\n";
