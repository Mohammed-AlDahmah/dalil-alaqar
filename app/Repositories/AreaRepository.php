<?php

namespace App\Repositories;

use App\Models\Area;
use App\Repositories\Contracts\AreaRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class AreaRepository extends BaseRepository implements AreaRepositoryInterface
{
    protected array $defaultWith = [
        'district' => ['id', 'name_ar', 'name_en'],
    ];

    public function __construct(Area $model)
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
     * الحصول على قائمة المناطق للاختيار (dropdown)
     */
    public function getSelectList(): Collection
    {
        return $this->model->select('id', 'name_ar', 'name_en')->orderBy('name_ar')->get();
    }
}
