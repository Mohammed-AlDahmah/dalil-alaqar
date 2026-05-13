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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            
            // العلاقات
            $table->foreignId('office_id')->constrained('offices')->cascadeOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained('subscriptions')->nullOnDelete()
                  ->comment('nullable للدفعة الأولى قبل إنشاء الاشتراك');
            $table->foreignId('plan_id')->constrained('plans')->restrictOnDelete();
            
            // فترة الدفع
            $table->enum('billing_period', ['trial', 'monthly', 'quarterly', 'semi_annual', 'annual'])
                  ->comment('فترة الدفع');
            
            // المبلغ
            $table->decimal('amount', 10, 2)->comment('المبلغ المدفوع');
            
            // طريقة الدفع
            $table->enum('payment_method', ['cash', 'bank_transfer'])
                  ->default('bank_transfer')
                  ->comment('طريقة الدفع');
            
            // إثبات الدفع
            $table->string('payment_proof')->nullable()->comment('صورة إيصال الدفع');
            $table->date('payment_date')->nullable()->comment('تاريخ الدفع الفعلي');
            
            // حالة الدفع
            $table->enum('payment_status', ['pending', 'confirmed', 'rejected'])
                  ->default('pending')
                  ->comment('حالة الدفع');
            
            // التأكيد/الرفض
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete()
                  ->comment('المسؤول الذي أكد/رفض الدفع');
            $table->timestamp('confirmed_at')->nullable()->comment('تاريخ التأكيد/الرفض');
            $table->text('rejection_reason')->nullable()->comment('سبب الرفض');
            
            // التتبع
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['office_id', 'payment_status']);
            $table->index('payment_status');
            $table->index('payment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
