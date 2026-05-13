<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\Office;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    /**
     * إنشاء اشتراك جديد
     */
    public function create(Office $office, Plan $plan, string $billingPeriod, ?int $createdBy = null): Subscription
    {
        $startDate = now();
        $endDate = $this->calculateEndDate($startDate, $billingPeriod);
        $trialEndsAt = $plan->trial_days > 0 ? now()->addDays($plan->trial_days) : null;

        return Subscription::create([
            'office_id' => $office->id,
            'plan_id' => $plan->id,
            'billing_period' => $billingPeriod,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'trial_ends_at' => $trialEndsAt,
            'status' => 'pending', // سيتم تفعيله بعد تأكيد الدفع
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

        return Subscription::create([
            'office_id' => $subscription->office_id,
            'plan_id' => $subscription->plan_id,
            'billing_period' => $billingPeriod,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'trial_ends_at' => null, // لا توجد فترة تجريبية للتجديد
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
            Subscription::where('office_id', $subscription->office_id)
                ->where('id', '!=', $subscription->id)
                ->where('status', 'active')
                ->update([
                    'status' => 'cancelled',
                    'cancelled_by' => $updatedBy,
                    'cancelled_at' => now(),
                ]);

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
        $expiredCount = Subscription::where('status', 'active')
            ->where('end_date', '<', now())
            ->update(['status' => 'expired']);

        return $expiredCount;
    }

    /**
     * الحصول على الاشتراكات القريبة من الانتهاء
     */
    public function getExpiringSoon(int $days = 7)
    {
        return Subscription::with(['office', 'plan'])
            ->expiringSoon($days)
            ->get();
    }
}
