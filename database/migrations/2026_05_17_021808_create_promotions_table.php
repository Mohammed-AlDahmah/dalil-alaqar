<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();

            // المعلومات الأساسية
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable()->comment('صورة العرض');

            // نوع العرض
            $table->enum('type', ['percentage', 'fixed_amount', 'free_feature'])
                  ->default('percentage')
                  ->comment('نوع الخصم');
            $table->decimal('discount_value', 10, 2)->nullable()
                  ->comment('قيمة الخصم (نسبة أو مبلغ)');

            // الربط
            $table->foreignId('office_id')->nullable()->constrained('offices')->nullOnDelete()
                  ->comment('المكتب صاحب العرض - null يعني عرض عام من الإدارة');
            $table->foreignId('property_id')->nullable()->constrained('properties')->nullOnDelete()
                  ->comment('عقار محدد مرتبط بالعرض');
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete()
                  ->comment('باقة مرتبطة بالعرض');

            // المدة
            $table->date('start_date');
            $table->date('end_date');

            // الشروط
            $table->text('terms')->nullable()->comment('شروط وأحكام العرض');
            $table->integer('max_usage')->nullable()->comment('الحد الأقصى للاستخدام - null يعني غير محدود');
            $table->integer('usage_count')->default(0)->comment('عدد مرات الاستخدام');

            // الحالة
            $table->boolean('is_active')->default(true);
            $table->enum('status', ['active', 'expired', 'paused', 'scheduled'])->default('scheduled');

            // التتبع
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['status', 'is_active']);
            $table->index(['start_date', 'end_date']);
            $table->index('office_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
