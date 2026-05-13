<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء مستخدم Super Admin افتراضي
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@aqar.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'phone_number' => '777777777',
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $superAdmin->assignRole('super-admin');

        // إنشاء مستخدم Admin عادي
        $admin = User::updateOrCreate(
            ['email' => 'manager@aqar.com'],
            [
                'name' => 'Manager',
                'password' => Hash::make('password'),
                'phone_number' => '777777778',
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // إنشاء مستخدم Viewer للاختبار
        $viewer = User::updateOrCreate(
            ['email' => 'viewer@aqar.com'],
            [
                'name' => 'Viewer User',
                'password' => Hash::make('password'),
                'phone_number' => '777777779',
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $viewer->assignRole('viewer');

        // إنشاء مستخدمين عشوائيين للاختبار (اختياري)
        // User::factory(10)->create();
    }
}
