<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // حذف حقول معلومات الاتصال - سيتم الاعتماد على معلومات المكتب مباشرة
            $table->dropColumn(['contact_name', 'contact_phone', 'contact_whatsapp']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // استرجاع الحقول في حالة التراجع
            $table->string('contact_name')->after('longitude')->comment('اسم جهة الاتصال');
            $table->string('contact_phone')->after('contact_name')->comment('رقم الهاتف');
            $table->string('contact_whatsapp')->nullable()->after('contact_phone')->comment('رقم الواتساب');
        });
    }
};
