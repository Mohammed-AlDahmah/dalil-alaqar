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
        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete()
                  ->comment('العقار');
            
            $table->string('image_path')->comment('مسار الصورة');
            $table->boolean('is_primary')->default(false)->comment('الصورة الرئيسية');
            $table->unsignedInteger('order')->default(0)->comment('ترتيب العرض');
            
            $table->timestamps();
            
            // Indexes
            $table->index(['property_id', 'is_primary']);
            $table->index(['property_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_images');
    }
};
