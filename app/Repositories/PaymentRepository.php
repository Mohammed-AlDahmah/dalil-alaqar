<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PaymentRepository extends BaseRepository implements PaymentRepositoryInterface
{
    public function __construct(Payment $model)
    {
        parent::__construct($model);
    }

    /**
     * جلب جميع الدفعات مع العلاقات
     */
    public function getAllWithRelations(array $filters = [])
    {
        $query = $this->model->with([
            'office:id,name',
            'plan:id,name',
            'subscription:id,office_id,plan_id',
            'confirmedBy:id,name',
            'creator:id,name',
        ]);

        // فلترة حسب الحالة
        if (isset($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        // فلترة حسب المكتب
        if (isset($filters['office_id'])) {
            $query->where('office_id', $filters['office_id']);
        }

        // فلترة حسب الباقة
        if (isset($filters['plan_id'])) {
            $query->where('plan_id', $filters['plan_id']);
        }

        // فلترة حسب طريقة الدفع
        if (isset($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        // البحث
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->whereHas('office', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('plan', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhere('amount', 'like', "%{$search}%");
            });
        }

        // الترتيب
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query;
    }

    /**
     * جلب دفعة واحدة مع العلاقات
     */
    public function findWithRelations(int $id)
    {
        return $this->model->with([
            'office:id,name,email,phone',
            'plan:id,name,price_monthly,price_quarterly,price_semi_annual,price_annual',
            'subscription:id,office_id,plan_id,billing_period,start_date,end_date,status',
            'confirmedBy:id,name',
            'creator:id,name',
            'updater:id,name',
        ])->findOrFail($id);
    }

    /**
     * جلب الدفعات المعلقة
     */
    public function getPending(array $filters = [])
    {
        return $this->getAllWithRelations(array_merge($filters, ['payment_status' => 'pending']));
    }

    /**
     * جلب الدفعات المؤكدة
     */
    public function getConfirmed(array $filters = [])
    {
        return $this->getAllWithRelations(array_merge($filters, ['payment_status' => 'confirmed']));
    }

    /**
     * جلب الدفعات المرفوضة
     */
    public function getRejected(array $filters = [])
    {
        return $this->getAllWithRelations(array_merge($filters, ['payment_status' => 'rejected']));
    }

    /**
     * تأكيد دفعة
     */
    public function confirm(int $id, int $confirmedBy): bool
    {
        $payment = $this->findOrFail($id);

        return $payment->update([
            'payment_status' => 'confirmed',
            'confirmed_by' => $confirmedBy,
            'confirmed_at' => now(),
        ]);
    }

    /**
     * رفض دفعة
     */
    public function reject(int $id, string $reason): bool
    {
        $payment = $this->findOrFail($id);

        return $payment->update([
            'payment_status' => 'rejected',
            'rejection_reason' => $reason,
        ]);
    }

    /**
     * إحصائيات الدفعات حسب الحالة باستخدام GROUP BY (استعلام واحد)
     * يشمل: عدد كل حالة، المبالغ المعلقة، والدفعات المؤكدة هذا الشهر
     */
    public function getStatsByStatus(): array
    {
        $counts = $this->model
            ->select('payment_status', DB::raw('COUNT(*) as count'))
            ->groupBy('payment_status')
            ->pluck('count', 'payment_status')
            ->toArray();

        // المبالغ المعلقة
        $pendingAmount = $this->model
            ->where('payment_status', 'pending')
            ->sum('amount');

        // الدفعات المؤكدة هذا الشهر
        $confirmedThisMonth = $this->model
            ->where('payment_status', 'confirmed')
            ->whereMonth('confirmed_at', Carbon::now()->month)
            ->whereYear('confirmed_at', Carbon::now()->year)
            ->count();

        return [
            'pending' => $counts['pending'] ?? 0,
            'confirmed' => $counts['confirmed'] ?? 0,
            'rejected' => $counts['rejected'] ?? 0,
            'pending_amount' => (float) $pendingAmount,
            'confirmed_this_month' => $confirmedThisMonth,
        ];
    }

    /**
     * إجمالي الإيرادات هذا الشهر (الدفعات المؤكدة فقط)
     */
    public function getRevenueThisMonth(): float
    {
        return (float) $this->model
            ->where('payment_status', 'confirmed')
            ->whereMonth('confirmed_at', Carbon::now()->month)
            ->whereYear('confirmed_at', Carbon::now()->year)
            ->sum('amount');
    }

    /**
     * الإيرادات الشهرية لآخر عدد محدد من الأشهر (استعلام واحد مع GROUP BY)
     */
    public function getMonthlyRevenue(int $months = 6): array
    {
        $results = $this->model
            ->select(
                DB::raw("DATE_FORMAT(confirmed_at, '%Y-%m') as month"),
                DB::raw('SUM(amount) as total')
            )
            ->where('payment_status', 'confirmed')
            ->where('confirmed_at', '>=', Carbon::now()->subMonths($months)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // ملء الأشهر المفقودة بقيمة صفر
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthKey = Carbon::now()->subMonths($i)->format('Y-m');
            $data[$monthKey] = (float) ($results[$monthKey] ?? 0);
        }

        return $data;
    }
}
