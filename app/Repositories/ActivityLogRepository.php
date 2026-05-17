<?php

namespace App\Repositories;

use Spatie\Activitylog\Models\Activity;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;

class ActivityLogRepository extends BaseRepository implements ActivityLogRepositoryInterface
{
    public function __construct(Activity $model)
    {
        parent::__construct($model);
    }
}
