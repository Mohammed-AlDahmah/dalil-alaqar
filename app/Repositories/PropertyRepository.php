<?php

namespace App\Repositories;

use App\Models\Property;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PropertyRepository extends BaseRepository implements PropertyRepositoryInterface
{
    public function __construct(Property $model)
    {
        parent::__construct($model);
    }

    /**
     * الحصول على جميع العقارات مع العلاقات (مع Pagination)
     */
    public function getAllWithRelations(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with([
            'office:id,name,slug',
            'propertyType:id,name',
            'offerType:id,name',
            'governorate:id,name_ar',
            'district:id,name_ar',
            'neighborhood:id,name_ar',
            'primaryImage:id,property_id,image_path',
            'creator:id,name',
            'updater:id,name',
        ]);

        // تطبيق الفلاتر
        $query = $this->applyFilters($query, $filters);

        // الترتيب الافتراضي (الأحدث أولاً)
        $query->latest();

        return $query->paginate($perPage);
    }

    /**
     * الحصول على عقار واحد مع جميع العلاقات
     */
    public function findWithRelations(int $id): ?Property
    {
        return $this->model->with([
            'office:id,name,slug,email,phone,whatsapp_number',
            'propertyType:id,name,icon',
            'offerType:id,name',
            'governorate:id,name_ar',
            'district:id,name_ar',
            'neighborhood:id,name_ar',
            'images',
            'primaryImage',
            'creator:id,name',
            'updater:id,name',
        ])->find($id);
    }

    /**
     * تطبيق الفلاتر على الاستعلام
     */
    private function applyFilters(Builder $query, array $filters): Builder
    {
        // البحث في العنوان أو رقم الإعلان
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // فلتر حسب المكتب
        if (!empty($filters['office_id'])) {
            $query->where('office_id', $filters['office_id']);
        }

        // فلتر حسب نوع العقار
        if (!empty($filters['property_type_id'])) {
            $query->where('property_type_id', $filters['property_type_id']);
        }

        // فلتر حسب نوع العرض
        if (!empty($filters['offer_type_id'])) {
            $query->where('offer_type_id', $filters['offer_type_id']);
        }

        // فلتر حسب الحالة
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // فلتر حسب المحافظة
        if (!empty($filters['governorate_id'])) {
            $query->where('governorate_id', $filters['governorate_id']);
        }

        // فلتر حسب المديرية
        if (!empty($filters['district_id'])) {
            $query->where('district_id', $filters['district_id']);
        }

        // فلتر حسب الحي
        if (!empty($filters['neighborhood_id'])) {
            $query->where('neighborhood_id', $filters['neighborhood_id']);
        }

        // فلتر حسب نطاق السعر
        if (!empty($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (!empty($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        // فلتر حسب تاريخ النشر
        if (!empty($filters['published_from'])) {
            $query->whereDate('published_at', '>=', $filters['published_from']);
        }

        if (!empty($filters['published_to'])) {
            $query->whereDate('published_at', '<=', $filters['published_to']);
        }

        return $query;
    }

    /**
     * الحصول على عدد العقارات حسب الحالة (استعلام واحد مع GROUP BY)
     */
    public function countByStatus(): array
    {
        $counts = $this->model
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'available' => $counts['available'] ?? 0,
            'reserved' => $counts['reserved'] ?? 0,
            'sold' => $counts['sold'] ?? 0,
            'rented' => $counts['rented'] ?? 0,
        ];
    }

    /**
     * عدد العقارات الجديدة هذا الشهر
     */
    public function countNewThisMonth(): int
    {
        return $this->model
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
    }

    /**
     * الحصول على العقارات الأكثر مشاهدة
     */
    public function getMostViewed(int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->with([
            'office:id,name',
            'propertyType:id,name',
            'primaryImage',
        ])
            ->where('status', 'available')
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * تحديث حالة العقار
     */
    public function updateStatus(int $id, string $status): bool
    {
        return $this->model->where('id', $id)->update(['status' => $status]);
    }

    /**
     * زيادة عدد المشاهدات
     */
    public function incrementViews(int $id): bool
    {
        return $this->model->where('id', $id)->increment('views_count');
    }

    /**
     * الحصول على عقارات مكتب معين مع Pagination
     */
    public function getOfficeProperties(int $officeId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with([
            'propertyType:id,name',
            'offerType:id,name',
            'governorate:id,name_ar',
            'district:id,name_ar',
            'neighborhood:id,name_ar',
            'primaryImage:id,property_id,image_path',
            'images',
        ])
            ->where('office_id', $officeId);

        // تطبيق الفلاتر
        $query = $this->applyFilters($query, $filters);

        // الترتيب الافتراضي (الأحدث أولاً)
        $query->latest();

        return $query->paginate($perPage);
    }

    /**
     * الحصول على عقار لمكتب معين
     */
    public function findOfficeProperty(int $id, int $officeId): ?Property
    {
        return $this->model->with([
            'propertyType:id,name,icon',
            'offerType:id,name',
            'governorate:id,name_ar',
            'district:id,name_ar',
            'neighborhood:id,name_ar',
            'images',
            'primaryImage',
        ])
            ->where('id', $id)
            ->where('office_id', $officeId)
            ->first();
    }

    /**
     * عدد عقارات مكتب معين
     */
    public function countOfficeProperties(int $officeId): int
    {
        return $this->model->where('office_id', $officeId)->count();
    }

    /**
     * عدد عقارات مكتب معين حسب الحالة (استعلام واحد مع GROUP BY)
     */
    public function countOfficePropertiesByStatus(int $officeId): array
    {
        $counts = $this->model
            ->where('office_id', $officeId)
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $available = $counts['available'] ?? 0;
        $reserved = $counts['reserved'] ?? 0;
        $sold = $counts['sold'] ?? 0;
        $rented = $counts['rented'] ?? 0;

        return [
            'total' => $available + $reserved + $sold + $rented,
            'available' => $available,
            'reserved' => $reserved,
            'sold' => $sold,
            'rented' => $rented,
        ];
    }
}
