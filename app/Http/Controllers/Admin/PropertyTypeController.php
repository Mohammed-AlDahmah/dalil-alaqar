<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyTypeRequest;
use App\Http\Requests\UpdatePropertyTypeRequest;
use App\Services\PropertyTypeService;
use App\DTOs\PropertyTypeDTO;
use App\Models\PropertyType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PropertyTypeController extends Controller
{
    public function __construct(
        protected PropertyTypeService $propertyTypeService
    ) {
        $this->middleware('permission:property-types.view')->only(['index', 'show']);
        $this->middleware('permission:property-types.create')->only(['create', 'store']);
        $this->middleware('permission:property-types.update')->only(['edit', 'update', 'activate', 'deactivate']);
        $this->middleware('permission:property-types.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $propertyTypes = $this->propertyTypeService->paginate($perPage);

        $propertyTypes->getCollection()->transform(function ($propertyType) {
            return PropertyTypeDTO::fromModel($propertyType)->toIndexArray();
        });

        return Inertia::render('Admin/PropertyType/Index', [
            'propertyTypes' => $propertyTypes,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/PropertyType/Create');
    }

    public function store(StorePropertyTypeRequest $request)
    {
        $this->propertyTypeService->create($request->validated());

        return redirect()
            ->route('admin.property-types.index')
            ->with('success', 'تم إضافة نوع العقار بنجاح');
    }

    public function show(PropertyType $propertyType)
    {
        $propertyTypeDTO = PropertyTypeDTO::fromModel($propertyType)->toArray();

        return Inertia::render('Admin/PropertyType/Show', [
            'propertyType' => $propertyTypeDTO,
        ]);
    }

    public function edit(PropertyType $propertyType)
    {
        $propertyTypeDTO = PropertyTypeDTO::fromModel($propertyType)->toArray();

        return Inertia::render('Admin/PropertyType/Edit', [
            'propertyType' => $propertyTypeDTO,
        ]);
    }

    public function update(UpdatePropertyTypeRequest $request, PropertyType $propertyType)
    {
        $this->propertyTypeService->update($propertyType->id, $request->validated());

        return redirect()
            ->route('admin.property-types.index')
            ->with('success', 'تم تحديث نوع العقار بنجاح');
    }

    public function destroy(PropertyType $propertyType)
    {
        $this->propertyTypeService->delete($propertyType->id);

        return redirect()
            ->route('admin.property-types.index')
            ->with('success', 'تم حذف نوع العقار بنجاح');
    }

    public function activate($id)
    {
        $this->propertyTypeService->activate($id);

        return back()->with('success', 'تم تفعيل نوع العقار بنجاح');
    }

    public function deactivate($id)
    {
        $this->propertyTypeService->deactivate($id);

        return back()->with('success', 'تم تعطيل نوع العقار بنجاح');
    }
}
