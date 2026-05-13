<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$userId = $argv[1] ?? 8;

echo "معلومات المستخدم {$userId}...\n";
echo str_repeat("=", 60) . "\n\n";

$user = App\Models\User::with(['office'])->find($userId);

if (!$user) {
    echo "❌ المستخدم غير موجود\n";
    exit(1);
}

echo "معلومات المستخدم:\n";
echo "- ID: {$user->id}\n";
echo "- الاسم: {$user->name}\n";
echo "- البريد: {$user->email}\n";
echo "- نوع المستخدم: {$user->user_type}\n";
echo "- الدور: {$user->role}\n";
echo "- Office ID: " . ($user->office_id ?? 'NULL') . "\n";
echo "- نشط: " . ($user->is_active ? 'نعم' : 'لا') . "\n";
echo "\n";

if ($user->office) {
    echo "معلومات المكتب:\n";
    echo "- ID: {$user->office->id}\n";
    echo "- الاسم: {$user->office->name}\n";
    echo "- البريد: {$user->office->email}\n";
    echo "- الحالة: {$user->office->status}\n";
    echo "\n";
}

// عرض جميع مستخدمي نفس المكتب
if ($user->office_id) {
    echo "جميع مستخدمي المكتب {$user->office_id}:\n";
    echo str_repeat("-", 60) . "\n";
    
    $officeUsers = App\Models\User::where('office_id', $user->office_id)->get();
    
    foreach ($officeUsers as $u) {
        echo "- ID: {$u->id} | {$u->name} | {$u->user_type} | {$u->role}\n";
    }
}
