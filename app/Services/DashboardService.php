<?php

namespace App\Services;

use App\Models\Office;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Property;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardService
{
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
        $total = Office::count();
        $active = Office::where('status', 'active')->count();
        $inactive = Office::where('status', 'inactive')->count();
        $suspended = Office::where('status', 'suspended')->count();
        
        // المكاتب الجديدة هذا الشهر
        $newThisMonth = Office::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'suspended' => $suspended,
            'new_this_month' => $newThisMonth,
            'active_percentage' => $total > 0 ? round(($active / $total) * 100, 1) : 0,
        ];
    }

    /**
     * إحصائيات الاشتراكات
     */
    private function getSubscriptionsStats(): array
    {
        $active = Subscription::where('status', 'active')->count();
        $expired = Subscription::where('status', 'expired')->count();
        $cancelled = Subscription::where('status', 'cancelled')->count();
        
        // الاشتراكات القريبة من الانتهاء (خلال 7 أيام)
        $expiringSoon = Subscription::where('status', 'active')
            ->where('end_date', '<=', Carbon::now()->addDays(7))
            ->where('end_date', '>=', Carbon::now())
            ->count();
        
        // الاشتراكات القريبة من الانتهاء (خلال 30 يوم)
        $expiringThisMonth = Subscription::where('status', 'active')
            ->where('end_date', '<=', Carbon::now()->addDays(30))
            ->where('end_date', '>=', Carbon::now())
            ->count();

        return [
            'active' => $active,
            'expired' => $expired,
            'cancelled' => $cancelled,
            'expiring_soon' => $expiringSoon, // خلال 7 أيام
            'expiring_this_month' => $expiringThisMonth, // خلال 30 يوم
        ];
    }

    /**
     * إحصائيات الدفعات
     */
    private function getPaymentsStats(): array
    {
        $pending = Payment::where('payment_status', 'pending')->count();
        $confirmed = Payment::where('payment_status', 'confirmed')->count();
        $rejected = Payment::where('payment_status', 'rejected')->count();
        
        // المبالغ المعلقة
        $pendingAmount = Payment::where('payment_status', 'pending')->sum('amount');
        
        // الدفعات المؤكدة هذا الشهر
        $confirmedThisMonth = Payment::where('payment_status', 'confirmed')
            ->whereMonth('confirmed_at', Carbon::now()->month)
            ->whereYear('confirmed_at', Carbon::now()->year)
            ->count();
        
        // إجمالي الإيرادات هذا الشهر
        $revenueThisMonth = Payment::where('payment_status', 'confirmed')
            ->whereMonth('confirmed_at', Carbon::now()->month)
            ->whereYear('confirmed_at', Carbon::now()->year)
            ->sum('amount');

        return [
            'pending' => $pending,
            'confirmed' => $confirmed,
            'rejected' => $rejected,
            'pending_amount' => $pendingAmount,
            'confirmed_this_month' => $confirmedThisMonth,
            'revenue_this_month' => $revenueThisMonth,
        ];
    }

    /**
     * إحصائيات العقارات
     */
    private function getPropertiesStats(): array
    {
        $total = Property::count();
        $available = Property::where('status', 'available')->count();
        $reserved = Property::where('status', 'reserved')->count();
        $sold = Property::where('status', 'sold')->count();
        $rented = Property::where('status', 'rented')->count();
        
        // العقارات الجديدة هذا الشهر
        $newThisMonth = Property::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        return [
            'total' => $total,
            'available' => $available,
            'reserved' => $reserved,
            'sold' => $sold,
            'rented' => $rented,
            'new_this_month' => $newThisMonth,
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
     * رسم بياني: الاشتراكات الشهرية (آخر 6 أشهر)
     */
    private function getSubscriptionsMonthlyChart(): array
    {
        $months = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->locale('ar')->translatedFormat('F');
            
            $count = Subscription::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();

            $months[] = $monthName;
            $data[] = $count;
        }

        return [
            'labels' => $months,
            'data' => $data,
        ];
    }

    /**
     * رسم بياني: توزيع المكاتب حسب الحالة
     */
    private function getOfficesByStatusChart(): array
    {
        $active = Office::where('status', 'active')->count();
        $inactive = Office::where('status', 'inactive')->count();
        $suspended = Office::where('status', 'suspended')->count();

        return [
            'labels' => ['نشطة', 'معطلة', 'معلقة'],
            'data' => [$active, $inactive, $suspended],
        ];
    }

    /**
     * رسم بياني: الإيرادات الشهرية (آخر 6 أشهر)
     */
    private function getRevenueMonthlyChart(): array
    {
        $months = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->locale('ar')->translatedFormat('F');
            
            $revenue = Payment::where('payment_status', 'confirmed')
                ->whereMonth('confirmed_at', $date->month)
                ->whereYear('confirmed_at', $date->year)
                ->sum('amount');

            $months[] = $monthName;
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
        return [
            'pending_payments' => Payment::where('payment_status', 'pending')->count(),
            'expiring_subscriptions' => Subscription::where('status', 'active')
                ->where('end_date', '<=', Carbon::now()->addDays(7))
                ->where('end_date', '>=', Carbon::now())
                ->count(),
            'inactive_offices' => Office::where('status', 'inactive')->count(),
            'suspended_offices' => Office::where('status', 'suspended')->count(),
        ];
    }
}
