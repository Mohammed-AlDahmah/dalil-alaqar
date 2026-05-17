<?php

namespace App\Actions;

use App\Models\Subscription;
use App\Repositories\Contracts\SubscriptionRepositoryInterface;
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\DB;

class RenewSubscriptionAction
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptionRepository,
        private SubscriptionService $subscriptionService,
    ) {}

    /**
     * تجديد اشتراك — إنهاء الحالي وإنشاء اشتراك جديد
     */
    public function execute(Subscription $subscription, string $billingPeriod, ?int $createdBy = null): Subscription
    {
        return DB::transaction(function () use ($subscription, $billingPeriod, $createdBy) {
            // إنهاء الاشتراك الحالي
            $subscription->update([
                'status' => 'expired',
                'updated_by' => $createdBy,
            ]);

            // حساب تواريخ الاشتراك الجديد
            $startDate = now();
            $endDate = $this->subscriptionService->calculateEndDate($startDate, $billingPeriod);

            // إنشاء اشتراك جديد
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
        });
    }
}
