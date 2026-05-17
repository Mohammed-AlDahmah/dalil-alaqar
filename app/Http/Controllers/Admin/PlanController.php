<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlanRequest;
use App\Http\Requests\UpdatePlanRequest;
use App\Repositories\PlanRepository;
use App\DTOs\PlanDTO;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlanController extends Controller
{
    public function __construct(
        private PlanRepository $planRepository
    ) {
        $this->middleware('permission:plans.view')->only(['index', 'show']);
        $this->middleware('permission:plans.create')->only(['create', 'store']);
        $this->middleware('permission:plans.update')->only(['edit', 'update']);
        $this->middleware('permission:plans.delete')->only('destroy');
    }

    /**
     * عرض قائمة الباقات
     */
    public function index(Request $request)
    {
        $filters = [
            'is_active' => $request->input('is_active'),
            'is_visible' => $request->input('is_visible'),
            'search' => $request->input('search'),
            'sort_by' => $request->input('sort_by', 'priority_level'),
            'sort_order' => $request->input('sort_order', 'desc'),
        ];

        $plans = $this->planRepository
            ->getAllWithRelations($filters)
            ->paginate($request->input('per_page', 10));

        $plansData = $plans->through(function ($plan) {
            return PlanDTO::fromModel($plan)->toIndexArray();
        });

        return Inertia::render('Admin/Plan/Index', [
            'plans' => $plansData,
            'filters' => $filters,
        ]);
    }

    /**
     * عرض صفحة إضافة باقة جديدة
     */
    public function create()
    {
        $currencies = \App\Models\Currency::where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->get(['id', 'name', 'code', 'symbol', 'is_default']);

        return Inertia::render('Admin/Plan/Create', [
            'currencies' => $currencies,
        ]);
    }

    /**
     * حفظ باقة جديدة
     */
    public function store(StorePlanRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = auth()->id();

            $plan = $this->planRepository->create($data);

            return redirect()
                ->route('admin.plans.show', $plan->id)
                ->with('success', 'تم إنشاء الباقة بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء الباقة: ' . $e->getMessage());
        }
    }

    /**
     * عرض تفاصيل باقة
     */
    public function show($id)
    {
        $plan = $this->planRepository->findWithRelations($id);
        $planData = PlanDTO::fromModel($plan)->toArray();

        return Inertia::render('Admin/Plan/Show', [
            'plan' => $planData,
        ]);
    }

    /**
     * عرض صفحة تعديل باقة
     */
    public function edit($id)
    {
        $plan = $this->planRepository->findOrFail($id);
        $planData = PlanDTO::fromModel($plan)->toArray();

        $currencies = \App\Models\Currency::where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->get(['id', 'name', 'code', 'symbol', 'is_default']);

        return Inertia::render('Admin/Plan/Edit', [
            'plan' => $planData,
            'currencies' => $currencies,
        ]);
    }

    /**
     * تحديث باقة
     */
    public function update(UpdatePlanRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $data['updated_by'] = auth()->id();

            $this->planRepository->update($id, $data);

            return redirect()
                ->route('admin.plans.show', $id)
                ->with('success', 'تم تحديث الباقة بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث الباقة: ' . $e->getMessage());
        }
    }

    /**
     * حذف باقة
     */
    public function destroy($id)
    {
        try {
            $plan = $this->planRepository->findOrFail($id);

            // التحقق من عدم وجود اشتراكات نشطة
            if ($plan->subscriptions()->where('status', 'active')->exists()) {
                return back()->with('error', 'لا يمكن حذف الباقة لوجود اشتراكات نشطة عليها');
            }

            $this->planRepository->delete($id);

            return redirect()
                ->route('admin.plans.index')
                ->with('success', 'تم حذف الباقة بنجاح');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'حدث خطأ أثناء حذف الباقة: ' . $e->getMessage());
        }
    }

    /**
     * تفعيل باقة
     */
    public function activate($id)
    {
        try {
            $this->planRepository->activate($id);
            return back()->with('success', 'تم تفعيل الباقة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تفعيل الباقة: ' . $e->getMessage());
        }
    }

    /**
     * تعطيل باقة
     */
    public function deactivate($id)
    {
        try {
            $this->planRepository->deactivate($id);
            return back()->with('success', 'تم تعطيل الباقة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تعطيل الباقة: ' . $e->getMessage());
        }
    }
}
