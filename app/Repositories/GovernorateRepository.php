<?php

namespace App\Repositories;

use App\Models\Governorate;
use App\Repositories\Contracts\GovernorateRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class GovernorateRepository extends BaseRepository implements GovernorateRepositoryInterface
{
    public function __construct(Governorate $model)
    {
        parent::__construct($model);
    }

    // مثال توسيع مخصص:
    public function active()
    {
        return $this->query()->where('is_active', true)->get();
    }

    public function getActive()
    {
        return $this->active();
    }

    /**
     * الحصول على قائمة المحافظات للاختيار (dropdown)
     */
    public function getSelectList(): Collection
    {
        return $this->model->select('id', 'name_ar', 'name_en')->orderBy('name_ar')->get();
    }
}
