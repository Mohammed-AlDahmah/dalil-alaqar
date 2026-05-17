<?php

namespace App\Repositories;

use App\Models\Plan;
use App\Repositories\Contracts\PlanRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class PlanRepository extends BaseRepository implements PlanRepositoryInterface
{
    public function __construct(Plan $model)
    {
        parent::__construct($model);
    }

    /**
     * الحصول على الباقات مع العلاقات
     */
    public function getAllWithRelations(array $filters = [])
    {
        $query = $this->model->with(['creator', 'updater', 'currency:id,name,code,symbol'])->withCount('subscriptions');

        // فلترة حسب الحالة
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        // فلترة حسب الرؤية
        if (isset($filters['is_visible'])) {
            $query->where('is_visible', $filters['is_visible']);
        }

        // البحث
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // الترتيب
        $sortBy = $filters['sort_by'] ?? 'priority_level';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query;
    }

    /**
     * الحصول على الباقات النشطة
     */
    public function getActive(): Collection
    {
        return $this->model->active()->get();
    }

    /**
     * الحصول على الباقات المرئية
     */
    public function getVisible()
    {
        return $this->model->visible()->get();
    }

    /**
     * الحصول على الباقات النشطة والمرئية
     */
    public function getActiveAndVisible()
    {
        return $this->model->active()->visible()->get();
    }

    /**
     * الحصول على باقة مع جميع العلاقات
     */
    public function findWithRelations($id)
    {
        return $this->model->with([
            'subscriptions.office',
            'creator',
            'updater'
        ])->withCount('subscriptions')->findOrFail($id);
    }

    /**
     * إنشاء باقة جديدة
     */
    public function create(array $data)
    {
        // توليد slug تلقائياً من الاسم
        if (!isset($data['slug']) && isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // تحويل features من string إلى array إذا لزم الأمر
        if (isset($data['features']) && is_string($data['features'])) {
            $data['features'] = json_decode($data['features'], true);
        }

        return parent::create($data);
    }

    /**
     * تحديث باقة
     */
    public function update($id, array $data)
    {
        // تحديث slug إذا تم تغيير الاسم
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // تحويل features من string إلى array إذا لزم الأمر
        if (isset($data['features']) && is_string($data['features'])) {
            $data['features'] = json_decode($data['features'], true);
        }

        return parent::update($id, $data);
    }
}
