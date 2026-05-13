<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Repositories\Eloquent\BaseRepository;

class PaymentRepository extends BaseRepository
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
}
