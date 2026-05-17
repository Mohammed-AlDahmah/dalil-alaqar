<?php

namespace App\Repositories;

use App\Models\Subscription;
use App\Repositories\Contracts\SubscriptionRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SubscriptionRepository extends BaseRepository implements SubscriptionRepositoryInterface
{
    public function __construct(Subscription $model)
    {
        parent::__construct($model);
    }

    /**
     * عدد الاشتراكات حسب الحالة باستخدام GROUP BY (استعلام واحد)
     */
    public function countByStatus(): array
    {
        $counts = $this->model
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'active' => $counts['active'] ?? 0,
            'expired' => $counts['expired'] ?? 0,
            'cancelled' => $counts['cancelled'] ?? 0,
            'pending' => $counts['pending'] ?? 0,
        ];
    }

    /**
     * تحديث الاشتراكات المتأخرة إلى حالة "منتهية"
     * يُرجع عدد الاشتراكات التي تم تحديثها
     */
    public function expireOverdue(): int
    {
        return $this->model
            ->where('status', 'active')
            ->where('end_date', '<', Carbon::now())
            ->update(['status' => 'expired']);
    }

    /**
     * الحصول على الاشتراك النشط لمكتب معين
     */
    public function getActiveForOffice(int $officeId): ?Subscription
    {
        return $this->model
            ->where('office_id', $officeId)
            ->where('status', 'active')
            ->latest('start_date')
            ->first();
    }

    /**
     * الحصول على الاشتراكات مع العلاقات
     */
    public function getAllWithRelations(array $filters = [])
    {
        $query = $this->model->with(['office', 'plan', 'creator', 'cancelledBy']);

        // فلترة حسب المكتب
        if (isset($filters['office_id'])) {
            $query->where('office_id', $filters['office_id']);
        }

        // فلترة حسب الباقة
        if (isset($filters['plan_id'])) {
            $query->where('plan_id', $filters['plan_id']);
        }

        // فلترة حسب الحالة
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // فلترة حسب فترة الدفع
        if (isset($filters['billing_period'])) {
            $query->where('billing_period', $filters['billing_period']);
        }

        // البحث
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('office', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('plan', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // الترتيب
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query;
    }

    /**
     * الحصول على الاشتراكات النشطة
     */
    public function getActive()
    {
        return $this->model->with(['office', 'plan'])
            ->active()
            ->get();
    }

    /**
     * الحصول على الاشتراكات المنتهية
     */
    public function getExpired()
    {
        return $this->model->with(['office', 'plan'])
            ->expired()
            ->get();
    }

    /**
     * الحصول على الاشتراكات القريبة من الانتهاء
     */
    public function getExpiringSoon(int $days = 7): Collection
    {
        return $this->model->with(['office', 'plan'])
            ->expiringSoon($days)
            ->get();
    }

    /**
     * الحصول على اشتراك مع جميع العلاقات
     */
    public function findWithRelations($id)
    {
        return $this->model->with([
            'office.governorate',
            'office.district',
            'plan',
            'payments',
            'creator',
            'cancelledBy'
        ])->findOrFail($id);
    }

    /**
     * الاشتراكات الشهرية لآخر عدد محدد من الأشهر (استعلام واحد مع GROUP BY)
     */
    public function getMonthlySubscriptions(int $months = 6): array
    {
        $results = $this->model
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths($months)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // ملء الأشهر المفقودة بقيمة صفر
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthKey = Carbon::now()->subMonths($i)->format('Y-m');
            $data[$monthKey] = (int) ($results[$monthKey] ?? 0);
        }

        return $data;
    }

    /**
     * عدد الاشتراكات القريبة من الانتهاء
     */
    public function countExpiringSoon(int $days = 7): int
    {
        return $this->model
            ->where('status', 'active')
            ->where('end_date', '<=', Carbon::now()->addDays($days))
            ->where('end_date', '>=', Carbon::now())
            ->count();
    }

    /**
     * إلغاء الاشتراكات النشطة لمكتب معين (باستثناء اشتراك محدد)
     */
    public function cancelActiveForOffice(int $officeId, int $excludeId, ?int $cancelledBy = null): int
    {
        return $this->model
            ->where('office_id', $officeId)
            ->where('id', '!=', $excludeId)
            ->where('status', 'active')
            ->update([
                'status' => 'cancelled',
                'cancelled_by' => $cancelledBy,
                'cancelled_at' => now(),
            ]);
    }

    /**
     * الحصول على الاشتراكات المعلقة لمكتب معين
     */
    public function getPendingForOffice(int $officeId): Collection
    {
        return $this->model->with('plan')
            ->where('office_id', $officeId)
            ->where('status', 'pending')
            ->get();
    }
}
