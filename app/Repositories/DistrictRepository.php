<?php

namespace App\Repositories;

use App\Models\District;
use App\Repositories\Eloquent\BaseRepository;

class DistrictRepository extends BaseRepository
{
    protected array $defaultWith = [
        'governorate' => ['id', 'name_ar', 'name_en'],
    ];
    
    public function __construct(District $model)
    {
        parent::__construct($model);
    }

    public function getByGovernorate($governorateId)
    {
        return $this->query()
            ->where('governorate_id', $governorateId)
            ->where('is_active', true)
            ->orderBy('name_ar', 'asc')
            ->get();
    }
}
