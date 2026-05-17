<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();

            // المعلومات الأساسية
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->comment('صورة البانر');
            $table->string('link')->nullable()->comment('رابط عند النقر');

            // الموقع والعرض
            $table->enum('position', ['home_top', 'home_middle', 'home_bottom', 'search_page', 'property_page', 'sidebar'])
                  ->default('home_top')
                  ->comment('موقع عرض الإعلان');
            $table->integer('order')->default(0)->comment('ترتيب العرض');

            // المكتب (إعلان مدفوع من مكتب أو إعلان من الإدارة)
            $table->foreignId('office_id')->nullable()->constrained('offices')->nullOnDelete()
                  ->comment('المكتب المعلن - null يعني إعلان من الإدارة');

            // المدة
            $table->date('start_date');
            $table->date('end_date');

            // الإحصائيات
            $table->integer('views_count')->default(0);
            $table->integer('clicks_count')->default(0);

            // الحالة
            $table->boolean('is_active')->default(true);
            $table->enum('status', ['active', 'expired', 'paused', 'pending'])->default('pending');

            // التتبع
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['position', 'status', 'is_active']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
