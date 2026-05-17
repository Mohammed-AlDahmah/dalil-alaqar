<?php

namespace App\Repositories;

use App\Models\Advertisement;
use App\Repositories\Contracts\AdvertisementRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class AdvertisementRepository extends BaseRepository implements AdvertisementRepositoryInterface
{
    public function __construct(Advertisement $model)
    {
        parent::__construct($model);
    }

    public function getActive(string $position = null)
    {
        $query = $this->model->where('is_active', true)
            ->where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());

        if ($position) {
            $query->where('position', $position);
        }

        return $query->orderBy('order')->get();
    }

    public function incrementViews(int $id): bool
    {
        return (bool) $this->model->where('id', $id)->increment('views_count');
    }

    public function incrementClicks(int $id): bool
    {
        return (bool) $this->model->where('id', $id)->increment('clicks_count');
    }
}
