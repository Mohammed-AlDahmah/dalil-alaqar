<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('🚀 بدء تشغيل جميع Seeders...');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('');

        // 1. الأدوار والصلاحيات
        $this->command->info('1️⃣ تشغيل RolesPermissionsSeeder...');
        $this->call(RolesPermissionsSeeder::class);
        $this->command->info('');

        // 2. المستخدمين
        $this->command->info('2️⃣ تشغيل UsersSeeder...');
        $this->call(UsersSeeder::class);
        $this->command->info('');

        // 3. البيانات التجريبية الشاملة
        $this->command->info('3️⃣ تشغيل ComprehensiveTestDataSeeder...');
        $this->call(ComprehensiveTestDataSeeder::class);
        $this->command->info('');

        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('✅ تم تشغيل جميع Seeders بنجاح!');
        $this->command->info('');
        $this->command->info('🔐 بيانات تسجيل الدخول:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('👤 Super Admin: admin@aqar.com / password');
        $this->command->info('👤 Admin: admin2@aqar.com / password');
        $this->command->info('👤 Manager: manager@aqar.com / password');
        $this->command->info('👤 Editor: editor@aqar.com / password');
        $this->command->info('👤 Data Entry: dataentry@aqar.com / password');
        $this->command->info('👤 Viewer: viewer@aqar.com / password');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('');
    }
}
