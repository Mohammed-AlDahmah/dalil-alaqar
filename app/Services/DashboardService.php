<?php

namespace App\Services;

use App\Repositories\Contracts\OfficeRepositoryInterface;
use App\Repositories\Contracts\SubscriptionRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Spatie\Activitylog\Models\Activity;
use Carbon\Carbon;

class DashboardService
{
    public function __construct(
        private OfficeRepositoryInterface $officeRepository,
        private SubscriptionRepositoryInterface $subscriptionRepository,
        private PaymentRepositoryInterface $paymentRepository,
        private PropertyRepositoryInterface $propertyRepository,
    ) {}

    /**
     * الحصول على جميع إحصائيات Dashboard
     */
    public function getDashboardStats(): array
    {
        return [
            'offices' => $this->getOfficesStats(),
            'subscriptions' => $this->getSubscriptionsStats(),
            'payments' => $this->getPaymentsStats(),
            'properties' => $this->getPropertiesStats(),
        ];
    }

    /**
     * إحصائيات المكاتب
     */
    private function getOfficesStats(): array
    {
        // استعلام واحد مع GROUP BY بدلاً من 4 استعلامات منفصلة
        $stats = $this->officeRepository->getStatsByStatus();
        $newThisMonth = $this->officeRepository->countNewThisMonth();

        $total = ($stats['active'] ?? 0) + ($stats['inactive'] ?? 0) + ($stats['suspended'] ?? 0);
        $active = $stats['active'] ?? 0;

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $stats['inactive'] ?? 0,
            'suspended' => $stats['suspended'] ?? 0,
            'new_this_month' => $newThisMonth,
            'active_percentage' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
        ];
    }

    /**
     * إحصائيات الاشتراكات
     */
    private function getSubscriptionsStats(): array
    {
        // استعلام واحد مع GROUP BY بدلاً من 3 استعلامات منفصلة
        $stats = $this->subscriptionRepository->countByStatus();

        // الاشتراكات القريبة من الانتهاء (خلال 7 أيام)
        $expiringSoon = $this->subscriptionRepository->countExpiringSoon(7);

        // الاشتراكات القريبة من الانتهاء (خلال 30 يوم)
        $expiringThisMonth = $this->subscriptionRepository->countExpiringSoon(30);

        return [
            'active' => $stats['active'] ?? 0,
            'expired' => $stats['expired'] ?? 0,
            'cancelled' => $stats['cancelled'] ?? 0,
            'expiring_soon' => $expiringSoon,
            'expiring_this_month' => $expiringThisMonth,
        ];
    }

    /**
     * إحصائيات الدفعات
     */
    private function getPaymentsStats(): array
    {
        // استعلام واحد مع GROUP BY بدلاً من 3 استعلامات منفصلة
        $stats = $this->paymentRepository->getStatsByStatus();

        // إجمالي الإيرادات هذا الشهر
        $revenueThisMonth = $this->paymentRepository->getRevenueThisMonth();

        return [
            'pending' => $stats['pending'] ?? 0,
            'confirmed' => $stats['confirmed'] ?? 0,
            'rejected' => $stats['rejected'] ?? 0,
            'pending_amount' => $stats['pending_amount'] ?? 0,
            'confirmed_this_month' => $stats['confirmed_this_month'] ?? 0,
            'revenue_this_month' => $revenueThisMonth,
        ];
    }

    /**
     * إحصائيات العقارات
     */
    private function getPropertiesStats(): array
    {
        // استعلام واحد مع GROUP BY بدلاً من 5 استعلامات منفصلة
        $stats = $this->propertyRepository->countByStatus();

        $total = ($stats['available'] ?? 0) + ($stats['reserved'] ?? 0)
            + ($stats['sold'] ?? 0) + ($stats['rented'] ?? 0);

        return [
            'total' => $total,
            'available' => $stats['available'] ?? 0,
            'reserved' => $stats['reserved'] ?? 0,
            'sold' => $stats['sold'] ?? 0,
            'rented' => $stats['rented'] ?? 0,
            'new_this_month' => $this->propertyRepository->countNewThisMonth(),
        ];
    }

    /**
     * الحصول على آخر النشاطات
     */
    public function getRecentActivities(int $limit = 10): array
    {
        $activities = Activity::with(['causer', 'subject'])
            ->latest()
            ->take($limit)
            ->get()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'description' => $activity->description,
                    'subject_type' => class_basename($activity->subject_type),
                    'subject_id' => $activity->subject_id,
                    'causer_name' => $activity->causer ? $activity->causer->name : 'النظام',
                    'causer_id' => $activity->causer_id,
                    'created_at' => $activity->created_at,
                    'created_at_human' => $activity->created_at->diffForHumans(),
                ];
            });

        return $activities->toArray();
    }

    /**
     * الحصول على بيانات الرسوم البيانية
     */
    public function getChartData(): array
    {
        return [
            'subscriptions_monthly' => $this->getSubscriptionsMonthlyChart(),
            'offices_by_status' => $this->getOfficesByStatusChart(),
            'revenue_monthly' => $this->getRevenueMonthlyChart(),
        ];
    }

    /**
     * رسم بياني: الاشتراكات الشهرية (آخر 6 أشهر) - استعلام واحد مع GROUP BY
     */
    private function getSubscriptionsMonthlyChart(): array
    {
        $monthlyData = $this->subscriptionRepository->getMonthlySubscriptions(6);

        $months = [];
        $data = [];

        foreach ($monthlyData as $monthKey => $count) {
            $date = Carbon::createFromFormat('Y-m', $monthKey);
            $months[] = $date->locale('ar')->translatedFormat('F');
            $data[] = $count;
        }

        return [
            'labels' => $months,
            'data' => $data,
        ];
    }

    /**
     * رسم بياني: توزيع المكاتب حسب الحالة - يستخدم نفس بيانات getStatsByStatus
     */
    private function getOfficesByStatusChart(): array
    {
        $stats = $this->officeRepository->getStatsByStatus();

        return [
            'labels' => ['نشطة', 'معطلة', 'معلقة'],
            'data' => [
                $stats['active'] ?? 0,
                $stats['inactive'] ?? 0,
                $stats['suspended'] ?? 0,
            ],
        ];
    }

    /**
     * رسم بياني: الإيرادات الشهرية (آخر 6 أشهر) - استعلام واحد مع GROUP BY
     */
    private function getRevenueMonthlyChart(): array
    {
        $monthlyData = $this->paymentRepository->getMonthlyRevenue(6);

        $months = [];
        $data = [];

        foreach ($monthlyData as $monthKey => $revenue) {
            $date = Carbon::createFromFormat('Y-m', $monthKey);
            $months[] = $date->locale('ar')->translatedFormat('F');
            $data[] = $revenue;
        }

        return [
            'labels' => $months,
            'data' => $data,
        ];
    }

    /**
     * الحصول على التنبيهات المهمة
     */
    public function getAlerts(): array
    {
        $paymentStats = $this->paymentRepository->getStatsByStatus();
        $officeStats = $this->officeRepository->getStatsByStatus();

        return [
            'pending_payments' => $paymentStats['pending'] ?? 0,
            'expiring_subscriptions' => $this->subscriptionRepository->countExpiringSoon(7),
            'inactive_offices' => $officeStats['inactive'] ?? 0,
            'suspended_offices' => $officeStats['suspended'] ?? 0,
        ];
    }
}
