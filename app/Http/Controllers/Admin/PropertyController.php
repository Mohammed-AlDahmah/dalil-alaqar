<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PropertyService;
use App\Repositories\OfficeRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\GovernorateRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class PropertyController extends Controller
{
    protected PropertyService $propertyService;
    protected PropertyRepository $propertyRepository;
    protected OfficeRepository $officeRepository;
    protected GovernorateRepository $governorateRepository;

    public function __construct(
        PropertyService $propertyService,
        PropertyRepository $propertyRepository,
        OfficeRepository $officeRepository,
        GovernorateRepository $governorateRepository
    ) {
        $this->propertyService = $propertyService;
        $this->propertyRepository = $propertyRepository;
        $this->officeRepository = $officeRepository;
        $this->governorateRepository = $governorateRepository;
    }

    /**
     * عرض قائمة العقارات
     */
    public function index(Request $request): Response
    {
        $filters = $request->only([
            'search',
            'office_id',
            'property_type_id',
            'offer_type_id',
            'status',
            'governorate_id',
            'district_id',
            'neighborhood_id',
            'price_min',
            'price_max',
            'published_from',
            'published_to',
        ]);

        $perPage = $request->input('per_page', 15);

        $properties = $this->propertyService->getAllProperties($filters, $perPage);

        // جلب بيانات الفلاتر
        $offices = $this->officeRepository->query()
            ->select('id', 'name')
            ->where('status', 'active')
            ->orderBy('name')
            ->get()
            ->map(function ($office) {
                return ['value' => $office->id, 'label' => $office->name];
            });

        $governorates = $this->governorateRepository->query()
            ->select('id', 'name_ar')
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get()
            ->map(function ($gov) {
                return ['value' => $gov->id, 'label' => $gov->name_ar];
            });

        // أنواع العقارات (من Model مباشرة)
        $propertyTypes = \App\Models\PropertyType::where('is_active', true)
            ->orderBy('order')
            ->get(['id', 'name'])
            ->map(function ($type) {
                return ['value' => $type->id, 'label' => $type->name];
            });

        // أنواع العروض
        $offerTypes = \App\Models\OfferType::where('is_active', true)
            ->get(['id', 'name'])
            ->map(function ($type) {
                return ['value' => $type->id, 'label' => $type->name];
            });

        return Inertia::render('Admin/Property/Index', [
            'properties' => $properties,
            'filters' => $filters,
            'offices' => $offices,
            'governorates' => $governorates,
            'propertyTypes' => $propertyTypes,
            'offerTypes' => $offerTypes,
            'statusOptions' => [
                ['value' => 'available', 'label' => 'متاح'],
                ['value' => 'reserved', 'label' => 'محجوز'],
                ['value' => 'sold', 'label' => 'مباع'],
                ['value' => 'rented', 'label' => 'مؤجر'],
            ],
        ]);
    }

    /**
     * عرض تفاصيل عقار
     */
    public function show(int $id): Response
    {
        $property = $this->propertyService->getPropertyById($id);

        if (!$property) {
            abort(404, 'العقار غير موجود');
        }

        // زيادة عدد المشاهدات
        $this->propertyService->incrementViews($id);

        return Inertia::render('Admin/Property/Show', [
            'property' => $property->toArray(),
        ]);
    }

    /**
     * تحديث حالة العقار
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:available,reserved,sold,rented',
        ]);

        try {
            $updated = $this->propertyService->updateStatus($id, $request->status);

            if ($updated) {
                return redirect()
                    ->back()
                    ->with('success', 'تم تحديث حالة العقار بنجاح');
            }

            return redirect()
                ->back()
                ->with('error', 'فشل تحديث حالة العقار');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء تحديث حالة العقار');
        }
    }

    /**
     * حذف عقار
     */
    public function destroy(int $id): RedirectResponse
    {
        try {
            $deleted = $this->propertyService->deleteProperty($id);

            if ($deleted) {
                return redirect()
                    ->route('admin.properties.index')
                    ->with('success', 'تم حذف العقار بنجاح');
            }

            return redirect()
                ->back()
                ->with('error', 'فشل حذف العقار');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء حذف العقار');
        }
    }

    /**
     * استرجاع عقار محذوف
     */
    public function restore(int $id): RedirectResponse
    {
        try {
            $restored = $this->propertyService->restoreProperty($id);

            if ($restored) {
                return redirect()
                    ->back()
                    ->with('success', 'تم استرجاع العقار بنجاح');
            }

            return redirect()
                ->back()
                ->with('error', 'فشل استرجاع العقار');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'حدث خطأ أثناء استرجاع العقار');
        }
    }
}
