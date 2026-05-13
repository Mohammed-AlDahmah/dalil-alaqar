<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Office;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * إنشاء دفعة جديدة
     */
    public function create(
        Office $office,
        Plan $plan,
        string $billingPeriod,
        float $amount,
        string $paymentMethod = 'bank_transfer',
        ?string $paymentProof = null,
        ?string $paymentDate = null,
        ?Subscription $subscription = null,
        ?int $createdBy = null
    ): Payment {
        return Payment::create([
            'office_id' => $office->id,
            'subscription_id' => $subscription?->id,
            'plan_id' => $plan->id,
            'billing_period' => $billingPeriod,
            'amount' => $amount,
            'payment_method' => $paymentMethod,
            'payment_proof' => $paymentProof,
            'payment_date' => $paymentDate ?? now(),
            'payment_status' => 'pending',
            'created_by' => $createdBy,
        ]);
    }

    /**
     * تأكيد دفعة وتفعيل الاشتراك
     */
    public function confirm(Payment $payment, ?int $confirmedBy = null): bool
    {
        return DB::transaction(function () use ($payment, $confirmedBy) {
            // تحديث حالة الدفع
            $payment->update([
                'payment_status' => 'confirmed',
                'confirmed_by' => $confirmedBy,
                'confirmed_at' => now(),
            ]);

            // إذا كانت الدفعة لاشتراك موجود، تفعيله
            if ($payment->subscription_id) {
                $this->subscriptionService->activate($payment->subscription, $confirmedBy);
            } else {
                // إنشاء اشتراك جديد وتفعيله
                $subscription = $this->subscriptionService->create(
                    $payment->office,
                    $payment->plan,
                    $payment->billing_period,
                    $confirmedBy
                );

                // ربط الدفعة بالاشتراك
                $payment->update(['subscription_id' => $subscription->id]);

                // تفعيل الاشتراك
                $this->subscriptionService->activate($subscription, $confirmedBy);
            }

            return true;
        });
    }

    /**
     * رفض دفعة
     */
    public function reject(Payment $payment, string $reason, ?int $rejectedBy = null): bool
    {
        return $payment->update([
            'payment_status' => 'rejected',
            'rejection_reason' => $reason,
            'confirmed_by' => $rejectedBy,
            'confirmed_at' => now(),
        ]);
    }

    /**
     * الحصول على الدفعات المعلقة
     */
    public function getPendingPayments()
    {
        return Payment::with(['office', 'plan', 'subscription'])
            ->pending()
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * حساب المبلغ المطلوب بناءً على الباقة والفترة
     */
    public function calculateAmount(Plan $plan, string $billingPeriod): float
    {
        return $plan->getPriceForPeriod($billingPeriod);
    }
}
