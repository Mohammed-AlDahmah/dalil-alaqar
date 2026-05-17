<?php

namespace App\Repositories;

use App\Models\Office;
use App\Repositories\Contracts\OfficeRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OfficeRepository extends BaseRepository implements OfficeRepositoryInterface
{
    public function __construct(Office $model)
    {
        parent::__construct($model);
    }

    public function verify($id)
    {
        $office = $this->findOrFail($id);
        $office->update([
            'is_verified' => true,
            'verification_date' => now(),
        ]);
        return $office;
    }

    public function unverify($id)
    {
        $office = $this->findOrFail($id);
        $office->update([
            'is_verified' => false,
            'verification_date' => null,
        ]);
        return $office;
    }

    public function changeStatus($id, string $status)
    {
        $office = $this->findOrFail($id);
        $office->update(['status' => $status]);
        return $office;
    }

    /**
     * إحصائيات المكاتب حسب الحالة باستخدام GROUP BY (استعلام واحد)
     */
    public function getStatsByStatus(): array
    {
        $counts = $this->model
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        return [
            'active' => $counts['active'] ?? 0,
            'inactive' => $counts['inactive'] ?? 0,
            'suspended' => $counts['suspended'] ?? 0,
        ];
    }

    /**
     * عدد المكاتب الجديدة هذا الشهر
     */
    public function countNewThisMonth(): int
    {
        return $this->model
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
    }

    /**
     * الحصول على قائمة المكاتب النشطة (dropdown)
     */
    public function getActiveList(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model
            ->where('status', 'active')
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();
    }
}
