<?php

namespace App\Repositories;

use App\Models\Neighborhood;
use App\Repositories\Contracts\NeighborhoodRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class NeighborhoodRepository extends BaseRepository implements NeighborhoodRepositoryInterface
{
    protected array $defaultWith = [
        'district' => ['id', 'name_ar', 'name_en'],
    ];

    public function __construct(Neighborhood $model)
    {
        parent::__construct($model);
    }

    public function getByDistrict($districtId)
    {
        return $this->query()
            ->where('district_id', $districtId)
            ->where('is_active', true)
            ->orderBy('name_ar', 'asc')
            ->get();
    }

    /**
     * الحصول على قائمة الأحياء للاختيار (dropdown)
     */
    public function getSelectList(): Collection
    {
        return $this->model->select('id', 'name_ar', 'name_en')->orderBy('name_ar')->get();
    }
}
