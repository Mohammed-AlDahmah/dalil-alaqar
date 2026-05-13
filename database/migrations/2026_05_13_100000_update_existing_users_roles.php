<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // تحديث دور أصحاب المكاتب إلى owner
        DB::table('users')
            ->where('user_type', 'office_owner')
            ->update(['role' => 'owner']);

        // تحديث دور موظفي المكاتب إلى employee (إذا كان null)
        DB::table('users')
            ->where('user_type', 'office_employee')
            ->whereNull('role')
            ->update(['role' => 'employee']);

        // تحديث دور المستخدمين الإداريين إلى manager (إذا كان null)
        DB::table('users')
            ->where('user_type', 'admin')
            ->whereNull('role')
            ->update(['role' => 'manager']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // لا حاجة للتراجع
    }
};
