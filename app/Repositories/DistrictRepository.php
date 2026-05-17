<?php

namespace App\Repositories;

use App\Models\District;
use App\Repositories\Contracts\DistrictRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class DistrictRepository extends BaseRepository implements DistrictRepositoryInterface
{
    protected array $defaultWith = [
        'governorate' => ['id', 'name_ar', 'name_en'],
    ];

    public function __construct(District $model)
    {
        parent::__construct($model);
    }

    public function getByGovernorate(int $governorateId): Collection
    {
        return $this->query()
            ->where('governorate_id', $governorateId)
            ->where('is_active', true)
            ->orderBy('name_ar', 'asc')
            ->get();
    }

    /**
     * الحصول على قائمة المديريات للاختيار (dropdown)
     */
    public function getSelectList(): Collection
    {
        return $this->model->select('id', 'name_ar', 'name_en')->orderBy('name_ar')->get();
    }
}
