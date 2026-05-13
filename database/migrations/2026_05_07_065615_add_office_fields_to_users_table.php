<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // إضافة حقل user_type
            $table->enum('user_type', ['admin', 'office_owner', 'office_employee'])
                  ->default('admin')
                  ->after('email');
            
            // إضافة حقل office_id (بدون foreign key مؤقتاً - سيتم إضافته في المرحلة 6)
            $table->unsignedBigInteger('office_id')
                  ->nullable()
                  ->after('user_type')
                  ->comment('Foreign key will be added after offices table creation');
            
            // إضافة حقل last_login_at
            $table->timestamp('last_login_at')
                  ->nullable()
                  ->after('is_active');
            
            // إعادة تسمية attachment إلى avatar
            $table->renameColumn('attachment', 'avatar');
        });
    }

    
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // حذف الحقول المضافة
            $table->dropColumn(['user_type', 'office_id', 'last_login_at']);
            
            // إعادة تسمية avatar إلى attachment
            $table->renameColumn('avatar', 'attachment');
        });
    }
};
