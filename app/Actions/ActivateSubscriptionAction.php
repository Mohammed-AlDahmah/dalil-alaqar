<?php

namespace App\Actions;

use App\Models\Subscription;
use App\Repositories\Contracts\SubscriptionRepositoryInterface;
use App\Repositories\Contracts\OfficeRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ActivateSubscriptionAction
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptionRepository,
        private OfficeRepositoryInterface $officeRepository,
    ) {}

    /**
     * تفعيل اشتراك (بعد تأكيد الدفع) مع إلغاء الاشتراكات النشطة الأخرى
     */
    public function execute(Subscription $subscription, ?int $updatedBy = null): bool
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
}
