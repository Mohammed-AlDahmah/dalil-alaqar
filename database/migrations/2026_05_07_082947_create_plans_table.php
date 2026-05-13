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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique()->comment('اسم الباقة');
            $table->string('slug')->unique()->comment('معرف الباقة');
            $table->text('description')->nullable()->comment('وصف الباقة');
            
            // الأسعار حسب الفترة (بالريال اليمني)
            $table->decimal('price_monthly', 10, 2)->default(0)->comment('السعر الشهري');
            $table->decimal('price_quarterly', 10, 2)->default(0)->comment('السعر الربع سنوي');
            $table->decimal('price_semi_annual', 10, 2)->default(0)->comment('السعر النصف سنوي');
            $table->decimal('price_annual', 10, 2)->default(0)->comment('السعر السنوي');
            
            // الحدود والقيود
            $table->integer('max_properties')->default(0)->comment('الحد الأقصى للعقارات (0 = غير محدود)');
            $table->integer('max_employees')->default(1)->comment('الحد الأقصى للموظفين');
            $table->integer('trial_days')->default(0)->comment('عدد أيام التجربة المجانية');
            
            // المميزات (JSON)
            $table->json('features')->nullable()->comment('مميزات الباقة');
            
            // الأولوية في نتائج البحث
            $table->integer('priority_level')->default(1)->comment('مستوى الأولوية في البحث (1-10)');
            
            // الحالة والظهور
            $table->boolean('is_active')->default(true)->comment('الباقة نشطة');
            $table->boolean('is_visible')->default(true)->comment('ظاهرة للمكاتب');
            
            // التتبع
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
