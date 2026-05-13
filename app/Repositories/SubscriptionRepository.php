<?php

namespace App\Repositories;

use App\Models\Subscription;
use App\Repositories\Eloquent\BaseRepository;

class SubscriptionRepository extends BaseRepository
{
    public function __construct(Subscription $model)
    {
        parent::__construct($model);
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
    public function getExpiringSoon(int $days = 7)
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
}
