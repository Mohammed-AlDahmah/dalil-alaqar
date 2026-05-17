<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('👤 إنشاء المستخدمين...');

        // 1. Super Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@aqar.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $superAdminRole = Role::where('name', 'super-admin')->first();
        if ($superAdminRole) {
            $superAdmin->assignRole($superAdminRole);
            $this->command->info('✅ تم إنشاء Super Admin: admin@aqar.com / password');
        }

        // 2. Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin2@aqar.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $admin->assignRole($adminRole);
            $this->command->info('✅ تم إنشاء Admin: admin2@aqar.com / password');
        }

        // 3. Manager
        $manager = User::updateOrCreate(
            ['email' => 'manager@aqar.com'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $managerRole = Role::where('name', 'manager')->first();
        if ($managerRole) {
            $manager->assignRole($managerRole);
            $this->command->info('✅ تم إنشاء Manager: manager@aqar.com / password');
        }

        // 4. Editor
        $editor = User::updateOrCreate(
            ['email' => 'editor@aqar.com'],
            [
                'name' => 'Editor User',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $editorRole = Role::where('name', 'editor')->first();
        if ($editorRole) {
            $editor->assignRole($editorRole);
            $this->command->info('✅ تم إنشاء Editor: editor@aqar.com / password');
        }

        // 5. Data Entry
        $dataEntry = User::updateOrCreate(
            ['email' => 'dataentry@aqar.com'],
            [
                'name' => 'Data Entry User',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $dataEntryRole = Role::where('name', 'data-entry')->first();
        if ($dataEntryRole) {
            $dataEntry->assignRole($dataEntryRole);
            $this->command->info('✅ تم إنشاء Data Entry: dataentry@aqar.com / password');
        }

        // 6. Viewer
        $viewer = User::updateOrCreate(
            ['email' => 'viewer@aqar.com'],
            [
                'name' => 'Viewer User',
                'password' => Hash::make('password'),
                'user_type' => 'admin',
                'is_active' => true,
            ]
        );
        $viewerRole = Role::where('name', 'viewer')->first();
        if ($viewerRole) {
            $viewer->assignRole($viewerRole);
            $this->command->info('✅ تم إنشاء Viewer: viewer@aqar.com / password');
        }

        $this->command->info('');
        $this->command->info('📊 ملخص المستخدمين المُنشأين:');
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
