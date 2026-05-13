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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            
            // العلاقات الأساسية
            $table->foreignId('office_id')->constrained('offices')->cascadeOnDelete()
                  ->comment('المكتب المالك للعقار');
            $table->foreignId('property_type_id')->constrained('property_types')->restrictOnDelete()
                  ->comment('نوع العقار');
            $table->foreignId('offer_type_id')->constrained('offer_types')->restrictOnDelete()
                  ->comment('نوع العرض (بيع/إيجار)');
            
            // المعلومات الأساسية
            $table->string('title')->comment('عنوان الإعلان');
            $table->text('description')->comment('وصف تفصيلي كامل');
            $table->string('reference_number')->unique()->comment('رقم الإعلان (تلقائي)');
            
            // معلومات السعر
            $table->decimal('price', 15, 2)->comment('السعر');
            $table->boolean('price_negotiable')->default(false)->comment('قابل للتفاوض');
            
            // معلومات الموقع
            $table->foreignId('governorate_id')->constrained('governorates')->restrictOnDelete()
                  ->comment('المحافظة');
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete()
                  ->comment('المديرية');
            $table->foreignId('area_id')->nullable()->constrained('areas')->nullOnDelete()
                  ->comment('المنطقة');
            $table->text('address')->nullable()->comment('العنوان التفصيلي');
            $table->decimal('latitude', 10, 8)->nullable()->comment('خط العرض (للخريطة)');
            $table->decimal('longitude', 11, 8)->nullable()->comment('خط الطول (للخريطة)');
            
            // معلومات الاتصال: تم الاعتماد على معلومات المكتب (office_id)
            // لا حاجة لتكرار معلومات الاتصال - يتم استخدام معلومات المكتب مباشرة
            
            // الحالة والإحصائيات
            $table->enum('status', ['available', 'reserved', 'sold', 'rented'])
                  ->default('available')
                  ->comment('حالة العقار');
            $table->unsignedInteger('views_count')->default(0)->comment('عدد المشاهدات');
            $table->timestamp('published_at')->nullable()->comment('تاريخ النشر');
            
            // التتبع
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes للبحث السريع
            $table->index(['office_id', 'status']);
            $table->index(['property_type_id', 'offer_type_id']);
            $table->index(['governorate_id', 'district_id', 'area_id']);
            $table->index('status');
            $table->index('published_at');
            $table->index('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
