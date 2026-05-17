<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Office;
use App\Models\Plan;
use App\Repositories\Contracts\SubscriptionRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function __construct(
        protected SubscriptionRepositoryInterface $subscriptionRepository
    ) {}

    /**
     * إنشاء اشتراك جديد
     */
    public function create(Office $office, Plan $plan, string $billingPeriod, ?int $createdBy = null): Subscription
    {
        $startDate = now();
        $endDate = $this->calculateEndDate($startDate, $billingPeriod);
        $trialEndsAt = $plan->trial_days > 0 ? now()->addDays($plan->trial_days) : null;

        return $this->subscriptionRepository->create([
            'office_id' => $office->id,
            'plan_id' => $plan->id,
            'billing_period' => $billingPeriod,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'trial_ends_at' => $trialEndsAt,
            'status' => 'pending',
            'created_by' => $createdBy,
        ]);
    }

    /**
     * تجديد اشتراك
     */
    public function renew(Subscription $subscription, string $billingPeriod, ?int $createdBy = null): Subscription
    {
        // إنهاء الاشتراك الحالي
        $subscription->update([
            'status' => 'expired',
            'updated_by' => $createdBy,
        ]);

        // إنشاء اشتراك جديد
        $startDate = now();
        $endDate = $this->calculateEndDate($startDate, $billingPeriod);

        return $this->subscriptionRepository->create([
            'office_id' => $subscription->office_id,
            'plan_id' => $subscription->plan_id,
            'billing_period' => $billingPeriod,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'trial_ends_at' => null,
            'status' => 'pending',
            'created_by' => $createdBy,
        ]);
    }

    /**
     * تفعيل اشتراك (بعد تأكيد الدفع)
     */
    public function activate(Subscription $subscription, ?int $updatedBy = null): bool
    {
        return DB::transaction(function () use ($subscription, $updatedBy) {
            // إلغاء أي اشتراكات نشطة أخرى لنفس المكتب
            $this->subscriptionRepository->cancelActiveForOffice(
                $subscription->office_id,
                $subscription->id,
                $updatedBy
            );

            // تفعيل الاشتراك الجديد
            $subscription->update([
                'status' => 'active',
                'updated_by' => $updatedBy,
            ]);

            // تحديث معلومات المكتب
            $subscription->office->update([
                'subscription_type' => $subscription->plan->name,
                'subscription_start_date' => $subscription->start_date,
                'subscription_end_date' => $subscription->end_date,
                'max_properties' => $subscription->plan->max_properties,
            ]);

            return true;
        });
    }

    /**
     * إلغاء اشتراك
     */
    public function cancel(Subscription $subscription, ?string $reason = null, ?int $cancelledBy = null): bool
    {
        return $subscription->update([
            'status' => 'cancelled',
            'notes' => $reason,
            'cancelled_by' => $cancelledBy,
            'cancelled_at' => now(),
        ]);
    }

    /**
     * حساب تاريخ الانتهاء بناءً على فترة الدفع
     */
    public function calculateEndDate(Carbon $startDate, string $billingPeriod): Carbon
    {
        return match($billingPeriod) {
            'trial' => $startDate->copy()->addDays(7),
            'monthly' => $startDate->copy()->addMonth(),
            'quarterly' => $startDate->copy()->addMonths(3),
            'semi_annual' => $startDate->copy()->addMonths(6),
            'annual' => $startDate->copy()->addYear(),
            default => $startDate->copy()->addMonth(),
        };
    }

    /**
     * التحقق من الاشتراكات المنتهية وتحديث حالتها
     */
    public function checkExpiredSubscriptions(): int
    {
        return $this->subscriptionRepository->expireOverdue();
    }

    /**
     * تحديث اشتراك
     */
    public function updateSubscription(int $id, array $data): mixed
    {
        return $this->subscriptionRepository->update($id, $data);
    }

    /**
     * حذف اشتراك
     */
    public function deleteSubscription(int $id): bool
    {
        return $this->subscriptionRepository->delete($id);
    }

    /**
     * الحصول على الاشتراكات القريبة من الانتهاء
     */
    public function getExpiringSoon(int $days = 7): \Illuminate\Database\Eloquent\Collection
    {
        return $this->subscriptionRepository->getExpiringSoon($days);
    }
}
