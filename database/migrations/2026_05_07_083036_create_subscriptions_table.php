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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            
            // العلاقات
            $table->foreignId('office_id')->constrained('offices')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('plans')->restrictOnDelete();
            
            // فترة الدفع
            $table->enum('billing_period', ['trial', 'monthly', 'quarterly', 'semi_annual', 'annual'])
                  ->comment('فترة الدفع');
            
            // التواريخ
            $table->date('start_date')->comment('تاريخ البداية');
            $table->date('end_date')->comment('تاريخ الانتهاء');
            $table->timestamp('trial_ends_at')->nullable()->comment('تاريخ انتهاء الفترة التجريبية');
            
            // الحالة
            $table->enum('status', ['active', 'expired', 'cancelled', 'pending'])
                  ->default('pending')
                  ->comment('حالة الاشتراك');
            
            // ملاحظات
            $table->text('notes')->nullable()->comment('ملاحظات إدارية');
            
            // التتبع
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable()->comment('تاريخ الإلغاء');
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['office_id', 'status']);
            $table->index('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
