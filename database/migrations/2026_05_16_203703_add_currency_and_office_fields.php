<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // إضافة حقول للمكاتب: رقم الترخيص والمالك
        Schema::table('offices', function (Blueprint $table) {
            $table->string('license_number')->nullable()->after('commercial_license')->comment('رقم الترخيص');
            $table->string('owner_name')->nullable()->after('name')->comment('اسم مالك المكتب');
        });

        // إضافة العملة للمدفوعات
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('currency_id')->nullable()->after('amount')
                  ->constrained('currencies')->nullOnDelete()
                  ->comment('العملة المستخدمة في الدفع');
        });

        // إضافة العملة للعقارات
        Schema::table('properties', function (Blueprint $table) {
            $table->foreignId('currency_id')->nullable()->after('price')
                  ->constrained('currencies')->nullOnDelete()
                  ->comment('عملة سعر العقار');
        });

        // إضافة العملة للباقات
        Schema::table('plans', function (Blueprint $table) {
            $table->foreignId('currency_id')->nullable()->after('id')
                  ->constrained('currencies')->nullOnDelete()
                  ->comment('عملة أسعار الباقة');
        });
    }

    public function down(): void
    {
        Schema::table('offices', function (Blueprint $table) {
            $table->dropColumn(['license_number', 'owner_name']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['currency_id']);
            $table->dropColumn('currency_id');
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['currency_id']);
            $table->dropColumn('currency_id');
        });

        Schema::table('plans', function (Blueprint $table) {
            $table->dropForeign(['currency_id']);
            $table->dropColumn('currency_id');
        });
    }
};
