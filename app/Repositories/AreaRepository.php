<?php

namespace App\Repositories;

use App\Models\Area;
use App\Repositories\Eloquent\BaseRepository;

class AreaRepository extends BaseRepository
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
}
