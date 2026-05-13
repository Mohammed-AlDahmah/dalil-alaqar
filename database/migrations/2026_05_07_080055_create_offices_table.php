<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            
            // معلومات أساسية
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('whatsapp_number')->nullable();
            $table->string('commercial_license')->nullable();
            $table->text('description')->nullable();
            
            // روابط التواصل الاجتماعي
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            
            // معلومات الموقع
            $table->foreignId('governorate_id')->constrained('governorates')->onDelete('cascade');
            $table->foreignId('district_id')->nullable()->constrained('districts')->onDelete('set null');
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // معلومات الاشتراك (للوصول السريع)
            $table->string('subscription_type')->nullable();
            $table->date('subscription_start_date')->nullable();
            $table->date('subscription_end_date')->nullable();
            $table->integer('max_properties')->default(0);
            
            // التوثيق
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verification_date')->nullable();
            
            // الإحصائيات
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('total_ratings')->default(0);
            $table->integer('total_properties')->default(0);
            $table->integer('total_views')->default(0);
            
            // الحالة
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            
            // التتبع
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offices');
    }
};
