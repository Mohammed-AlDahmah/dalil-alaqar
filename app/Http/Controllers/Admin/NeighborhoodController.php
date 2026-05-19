<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

use App\Services\NeighborhoodService;
use App\Repositories\Contracts\DistrictRepositoryInterface;
use App\Http\Requests\StoreNeighborhoodRequest;
use App\Http\Requests\UpdateNeighborhoodRequest;

use App\DTOs\NeighborhoodDTO;
use App\Models\Neighborhood;

class NeighborhoodController extends Controller
{
    public function __construct(
        private DistrictRepositoryInterface $districtRepository
    ) {
        $this->middleware('permission:neighborhoods.view')->only(['index', 'show']);
        $this->middleware('permission:neighborhoods.create')->only(['create', 'store']);
        $this->middleware('permission:neighborhoods.update')->only(['edit', 'update' , 'activate', 'deactivate']);
        $this->middleware('permission:neighborhoods.delete')->only(['destroy']);
    }

    public function index(Request $request, NeighborhoodService $neighborhoodService)
    {
        $perPage = (int) $request->input('per_page', 10);
        $neighborhoods = $neighborhoodService->paginate($perPage);

        $neighborhoods->getCollection()->transform(function ($neighborhood) {
            return NeighborhoodDTO::fromModel($neighborhood)->toIndexArray();
        });

        return Inertia::render('Admin/Neighborhood/Index', [
            'neighborhoods' => $neighborhoods,
        ]);
    }

    public function create()
    {
        $districts = $this->districtRepository->getSelectList();

        return Inertia::render('Admin/Neighborhood/Create', [
            'districts' => $districts,
        ]);
    }

    public function store(StoreNeighborhoodRequest $request, NeighborhoodService $neighborhoodService)
    {
        $data = $request->validated();
        $neighborhoodService->create($data);

        return redirect()->route('admin.neighborhoods.index');
    }

    public function show(Neighborhood $neighborhood)
    {
        $neighborhood->loadMissing(['district:id,name_ar,name_en']);

        $dto = NeighborhoodDTO::fromModel($neighborhood)->toArray();

        return Inertia::render('Admin/Neighborhood/Show', [
            'neighborhood' => $dto,
        ]);
    }

    public function edit(Neighborhood $neighborhood)
    {
        $neighborhood->loadMissing(['district:id,name_ar,name_en']);

        $districts = $this->districtRepository->getSelectList();
        $dto = NeighborhoodDTO::fromModel($neighborhood)->toArray();

        return Inertia::render('Admin/Neighborhood/Edit', [
            'neighborhood' => $dto,
            'districts' => $districts,
        ]);
    }

    public function update(UpdateNeighborhoodRequest $request, NeighborhoodService $neighborhoodService, Neighborhood $neighborhood)
    {
        $data = $request->validated();
        $neighborhoodService->update($neighborhood->id, $data);

        return redirect()->route('admin.neighborhoods.index');
    }

    public function destroy(NeighborhoodService $neighborhoodService, Neighborhood $neighborhood)
    {
        $neighborhoodService->delete($neighborhood->id);

        return redirect()->route('admin.neighborhoods.index');
    }

    public function activate(NeighborhoodService $neighborhoodService, $id)
    {
        $neighborhoodService->activate($id);

        return back()->with('success', 'Neighborhood activated successfully');
    }

    public function deactivate(NeighborhoodService $neighborhoodService, $id)
    {
        $neighborhoodService->deactivate($id);

        return back()->with('success', 'Neighborhood deactivated successfully');
    }
}
