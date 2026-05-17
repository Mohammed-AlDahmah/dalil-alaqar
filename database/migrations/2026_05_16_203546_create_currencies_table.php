<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // مثال: ريال يمني
            $table->string('name_en');        // مثال: Yemeni Rial
            $table->string('code', 10);       // مثال: YER
            $table->string('symbol', 10);     // مثال: ﷼
            $table->decimal('exchange_rate', 12, 4)->default(1.0000)->comment('سعر الصرف مقابل العملة الأساسية');
            $table->boolean('is_default')->default(false)->comment('العملة الافتراضية للنظام');
            $table->boolean('is_active')->default(true);
            $table->integer('decimal_places')->default(2);
            $table->enum('position', ['before', 'after'])->default('after')->comment('موقع الرمز قبل أو بعد المبلغ');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->unique('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
