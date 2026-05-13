<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$officeId = $argv[1] ?? 10;

echo "العقارات التابعة للمكتب رقم {$officeId}:\n";
echo str_repeat("=", 60) . "\n";

$properties = App\Models\Property::where('office_id', $officeId)->get(['id', 'title', 'status']);

if ($properties->count() > 0) {
    foreach ($properties as $p) {
        echo "- ID: {$p->id} | العنوان: {$p->title} | الحالة: {$p->status}\n";
    }
    echo "\nالإجمالي: {$properties->count()} عقار\n";
} else {
    echo "❌ لا توجد عقارات لهذا المكتب\n";
    echo "\n💡 الحل: أنشئ عقار جديد باستخدام:\n";
    echo "POST /api/office/properties\n";
}
