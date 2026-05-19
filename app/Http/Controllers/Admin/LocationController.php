<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\GovernorateRepositoryInterface;
use App\Repositories\Contracts\DistrictRepositoryInterface;
use App\Repositories\Contracts\NeighborhoodRepositoryInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LocationController extends Controller
{
    public function __construct(
        protected GovernorateRepositoryInterface $governorateRepository,
        protected DistrictRepositoryInterface $districtRepository,
        protected NeighborhoodRepositoryInterface $neighborhoodRepository,
    ) {}

    /**
     * عرض صفحة المواقع الجغرافية الموحدة (محافظات + مديريات + مناطق)
     */
    public function index(Request $request): Response
    {
        $perPage = $request->input('per_page', 10);

        return Inertia::render('Admin/Location/Index', [
            'governorates' => $this->governorateRepository->paginate($perPage),
            'districts' => $this->districtRepository->paginate($perPage, ['governorate']),
            'neighborhoods' => $this->neighborhoodRepository->paginate($perPage, ['district']),
            'activeTab' => $request->input('tab', 'governorates'),
        ]);
    }
}
