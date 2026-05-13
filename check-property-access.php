<?php

/**
 * سكريبت للتحقق من إمكانية الوصول للعقار
 * 
 * الاستخدام:
 * php check-property-access.php <property_id> <user_email>
 * 
 * مثال:
 * php check-property-access.php 1 owner@test.com
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// الحصول على المعاملات
$propertyId = $argv[1] ?? null;
$userEmail = $argv[2] ?? null;

if (!$propertyId || !$userEmail) {
    echo "❌ الاستخدام: php check-property-access.php <property_id> <user_email>\n";
    echo "مثال: php check-property-access.php 1 owner@test.com\n";
    exit(1);
}

echo "🔍 التحقق من إمكانية الوصول للعقار...\n";
echo str_repeat("=", 60) . "\n\n";

// 1. التحقق من المستخدم
echo "1️⃣ التحقق من المستخدم:\n";
$user = App\Models\User::where('email', $userEmail)->first();

if (!$user) {
    echo "   ❌ المستخدم غير موجود: {$userEmail}\n";
    exit(1);
}

echo "   ✅ المستخدم موجود\n";
echo "   - ID: {$user->id}\n";
echo "   - الاسم: {$user->name}\n";
echo "   - النوع: {$user->user_type}\n";
echo "   - الدور: {$user->role}\n";
echo "   - Office ID: " . ($user->office_id ?? 'NULL') . "\n";
echo "\n";

// 2. التحقق من المكتب
echo "2️⃣ التحقق من المكتب:\n";
if (!$user->office_id) {
    echo "   ❌ المستخدم غير مرتبط بمكتب (office_id = NULL)\n";
    echo "   💡 الحل: قم بربط المستخدم بمكتب\n";
    exit(1);
}

$office = $user->office;
if (!$office) {
    echo "   ❌ المكتب غير موجود (ID: {$user->office_id})\n";
    exit(1);
}

echo "   ✅ المكتب موجود\n";
echo "   - ID: {$office->id}\n";
echo "   - الاسم: {$office->name}\n";
echo "   - الحالة: {$office->status}\n";
echo "\n";

// 3. التحقق من الاشتراك
echo "3️⃣ التحقق من الاشتراك:\n";
$hasActiveSubscription = $office->hasActiveSubscription();
echo "   " . ($hasActiveSubscription ? "✅" : "❌") . " الاشتراك " . ($hasActiveSubscription ? "نشط" : "غير نشط") . "\n";

if (!$hasActiveSubscription) {
    echo "   💡 الحل: قم بتجديد الاشتراك\n";
}
echo "\n";

// 4. التحقق من العقار
echo "4️⃣ التحقق من العقار:\n";
$property = App\Models\Property::find($propertyId);

if (!$property) {
    echo "   ❌ العقار غير موجود (ID: {$propertyId})\n";
    echo "   💡 الحل: أنشئ عقار جديد أو استخدم ID صحيح\n";
    exit(1);
}

echo "   ✅ العقار موجود\n";
echo "   - ID: {$property->id}\n";
echo "   - العنوان: {$property->title}\n";
echo "   - Office ID: {$property->office_id}\n";
echo "   - الحالة: {$property->status}\n";
echo "\n";

// 5. التحقق من الملكية
echo "5️⃣ التحقق من الملكية:\n";
if ($property->office_id !== $user->office_id) {
    echo "   ❌ العقار لا ينتمي لمكتبك\n";
    echo "   - مكتب العقار: {$property->office_id}\n";
    echo "   - مكتبك: {$user->office_id}\n";
    echo "   💡 الحل: استخدم عقار تابع لمكتبك أو أنشئ عقار جديد\n";
    exit(1);
}

echo "   ✅ العقار ينتمي لمكتبك\n";
echo "\n";

// 6. التحقق من الصلاحيات
echo "6️⃣ التحقق من الصلاحيات:\n";
$canUploadImages = $user->hasPermission('images.upload');
echo "   " . ($canUploadImages ? "✅" : "❌") . " صلاحية رفع الصور: " . ($canUploadImages ? "موجودة" : "غير موجودة") . "\n";

if (!$canUploadImages) {
    echo "   💡 الحل: غيّر دور المستخدم إلى owner أو manager أو employee\n";
    echo "   الدور الحالي: {$user->role}\n";
}
echo "\n";

// النتيجة النهائية
echo str_repeat("=", 60) . "\n";
if ($hasActiveSubscription && $property->office_id === $user->office_id && $canUploadImages) {
    echo "✅ يمكنك رفع صور لهذا العقار!\n";
    echo "\n";
    echo "استخدم هذا الـ endpoint:\n";
    echo "POST /api/office/properties/{$propertyId}/images\n";
    echo "Authorization: Bearer YOUR_TOKEN\n";
    echo "Content-Type: multipart/form-data\n";
    echo "\n";
    echo "Body:\n";
    echo "image: [ملف صورة]\n";
    echo "is_primary: true\n";
} else {
    echo "❌ لا يمكنك رفع صور لهذا العقار\n";
    echo "\n";
    echo "المشاكل:\n";
    if (!$hasActiveSubscription) {
        echo "- الاشتراك غير نشط\n";
    }
    if ($property->office_id !== $user->office_id) {
        echo "- العقار لا ينتمي لمكتبك\n";
    }
    if (!$canUploadImages) {
        echo "- ليس لديك صلاحية رفع الصور\n";
    }
}
echo str_repeat("=", 60) . "\n";
