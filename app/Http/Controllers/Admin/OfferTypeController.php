<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferTypeRequest;
use App\Http\Requests\UpdateOfferTypeRequest;
use App\Services\OfferTypeService;
use App\DTOs\OfferTypeDTO;
use App\Models\OfferType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OfferTypeController extends Controller
{
    public function __construct(
        protected OfferTypeService $offerTypeService
    ) {
        $this->middleware('permission:offer-types.view')->only(['index', 'show']);
        $this->middleware('permission:offer-types.create')->only(['create', 'store']);
        $this->middleware('permission:offer-types.update')->only(['edit', 'update', 'activate', 'deactivate']);
        $this->middleware('permission:offer-types.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $offerTypes = $this->offerTypeService->paginate($perPage);

        $offerTypes->getCollection()->transform(function ($offerType) {
            return OfferTypeDTO::fromModel($offerType)->toIndexArray();
        });

        return Inertia::render('Admin/OfferType/Index', [
            'offerTypes' => $offerTypes,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/OfferType/Create');
    }

    public function store(StoreOfferTypeRequest $request)
    {
        $this->offerTypeService->create($request->validated());

        return redirect()
            ->route('admin.offer-types.index')
            ->with('success', 'تم إضافة نوع العرض بنجاح');
    }

    public function show(OfferType $offerType)
    {
        $offerTypeDTO = OfferTypeDTO::fromModel($offerType)->toArray();

        return Inertia::render('Admin/OfferType/Show', [
            'offerType' => $offerTypeDTO,
        ]);
    }

    public function edit(OfferType $offerType)
    {
        $offerTypeDTO = OfferTypeDTO::fromModel($offerType)->toArray();

        return Inertia::render('Admin/OfferType/Edit', [
            'offerType' => $offerTypeDTO,
        ]);
    }

    public function update(UpdateOfferTypeRequest $request, OfferType $offerType)
    {
        $this->offerTypeService->update($offerType->id, $request->validated());

        return redirect()
            ->route('admin.offer-types.index')
            ->with('success', 'تم تحديث نوع العرض بنجاح');
    }

    public function destroy(OfferType $offerType)
    {
        $this->offerTypeService->delete($offerType->id);

        return redirect()
            ->route('admin.offer-types.index')
            ->with('success', 'تم حذف نوع العرض بنجاح');
    }

    public function activate($id)
    {
        $this->offerTypeService->activate($id);

        return back()->with('success', 'تم تفعيل نوع العرض بنجاح');
    }

    public function deactivate($id)
    {
        $this->offerTypeService->deactivate($id);

        return back()->with('success', 'تم تعطيل نوع العرض بنجاح');
    }
}
