<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOfficeRequest;
use App\Http\Requests\UpdateOfficeRequest;
use Inertia\Inertia;
use App\Services\OfficeService;
use App\Models\Office;
use App\Models\Governorate;
use App\DTOs\OfficeDTO;

class OfficeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:offices.view')->only(['index', 'show']);
        $this->middleware('permission:offices.create')->only(['create', 'store']);
        $this->middleware('permission:offices.update')->only(['edit', 'update', 'activate', 'deactivate', 'verify']);
        $this->middleware('permission:offices.delete')->only(['destroy']);
    }

    public function index(Request $request, OfficeService $officeService)
    {
        $perPage = $request->input('per_page', 10);
        $offices = $officeService->paginate($perPage, ['governorate', 'district', 'subscription.plan']);

        $offices->getCollection()->transform(function ($office) {
            return OfficeDTO::fromModel($office)->toIndexArray();
        });

        return Inertia::render('Admin/Office/Index', [
            'offices' => $offices
        ]);
    }

    public function create()
    {
        $governorates = Governorate::where('is_active', true)->get();

        return Inertia::render('Admin/Office/Create', [
            'governorates' => $governorates,
        ]);
    }

    public function store(StoreOfficeRequest $request, OfficeService $officeService)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo');
        }

        $officeService->create($data);

        return redirect()->route('admin.offices.index');
    }

    public function show(Office $office)
    {
        $office->load(['governorate', 'district', 'subscription.plan', 'users', 'properties']);
        $officeDTO = OfficeDTO::fromModel($office)->toArray();

        return Inertia::render('Admin/Office/Show', [
            'office' => $officeDTO,
        ]);
    }

    public function edit(Office $office)
    {
        $governorates = Governorate::where('is_active', true)->get();
        $officeDTO = OfficeDTO::fromModel($office)->toArray();

        return Inertia::render('Admin/Office/Edit', [
            'office' => $officeDTO,
            'governorates' => $governorates,
        ]);
    }

    public function update(UpdateOfficeRequest $request, OfficeService $officeService, Office $office)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo');
        }

        $officeService->update($office->id, $data);

        return redirect()->route('admin.offices.index');
    }

    public function destroy(OfficeService $officeService, Office $office)
    {
        $officeService->delete($office->id);

        return redirect()->route('admin.offices.index');
    }

    public function activate(OfficeService $officeService, $id)
    {
        $officeService->activate($id);
        return back()->with('success', 'تم تفعيل المكتب بنجاح');
    }

    public function deactivate(OfficeService $officeService, $id)
    {
        $officeService->deactivate($id);
        return back()->with('success', 'تم تعطيل المكتب بنجاح');
    }

    public function verify(OfficeService $officeService, $id)
    {
        $officeService->verify($id);
        return back()->with('success', 'تم توثيق المكتب بنجاح');
    }
}
