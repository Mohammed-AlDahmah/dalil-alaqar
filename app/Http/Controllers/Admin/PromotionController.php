<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PromotionService;
use App\Models\Office;
use App\Models\Plan;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class PromotionController extends Controller
{
    public function __construct(protected PromotionService $promotionService)
    {
        $this->middleware('permission:promotions.view')->only(['index', 'show']);
        $this->middleware('permission:promotions.create')->only(['create', 'store']);
        $this->middleware('permission:promotions.update')->only(['edit', 'update', 'activate', 'deactivate']);
        $this->middleware('permission:promotions.delete')->only(['destroy']);
    }

    public function index(Request $request): Response
    {
        $perPage = $request->input('per_page', 10);
        $promotions = $this->promotionService->paginate($perPage, ['office:id,name', 'property:id,title', 'plan:id,name']);

        return Inertia::render('Admin/Promotion/Index', [
            'promotions' => $promotions,
        ]);
    }

    public function create(): Response
    {
        $offices = Office::where('status', 'active')->select('id', 'name')->get();
        $plans = Plan::where('is_active', true)->select('id', 'name')->get();

        return Inertia::render('Admin/Promotion/Create', [
            'offices' => $offices,
            'plans' => $plans,
            'types' => $this->getTypes(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'type' => 'required|in:percentage,fixed_amount,free_feature',
            'discount_value' => 'nullable|numeric|min:0',
            'office_id' => 'nullable|exists:offices,id',
            'property_id' => 'nullable|exists:properties,id',
            'plan_id' => 'nullable|exists:plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'terms' => 'nullable|string',
            'max_usage' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'status' => 'nullable|in:active,paused,scheduled',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $this->promotionService->create($data);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'تم إضافة العرض بنجاح');
    }

    public function show(int $id): Response
    {
        $promotion = $this->promotionService->find($id, ['office:id,name', 'property:id,title', 'plan:id,name']);

        return Inertia::render('Admin/Promotion/Show', [
            'promotion' => $promotion,
        ]);
    }

    public function edit(int $id): Response
    {
        $promotion = $this->promotionService->find($id);
        $offices = Office::where('status', 'active')->select('id', 'name')->get();
        $plans = Plan::where('is_active', true)->select('id', 'name')->get();

        return Inertia::render('Admin/Promotion/Edit', [
            'promotion' => $promotion,
            'offices' => $offices,
            'plans' => $plans,
            'types' => $this->getTypes(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'type' => 'required|in:percentage,fixed_amount,free_feature',
            'discount_value' => 'nullable|numeric|min:0',
            'office_id' => 'nullable|exists:offices,id',
            'property_id' => 'nullable|exists:properties,id',
            'plan_id' => 'nullable|exists:plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'terms' => 'nullable|string',
            'max_usage' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'status' => 'nullable|in:active,paused,scheduled,expired',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $this->promotionService->update($id, $data);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'تم تحديث العرض بنجاح');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->promotionService->delete($id);

        return redirect()->route('admin.promotions.index')
            ->with('success', 'تم حذف العرض بنجاح');
    }

    public function activate(int $id): RedirectResponse
    {
        $this->promotionService->activate($id);
        return back()->with('success', 'تم تفعيل العرض بنجاح');
    }

    public function deactivate(int $id): RedirectResponse
    {
        $this->promotionService->deactivate($id);
        return back()->with('success', 'تم إيقاف العرض بنجاح');
    }

    private function getTypes(): array
    {
        return [
            ['value' => 'percentage', 'label' => 'خصم نسبة مئوية'],
            ['value' => 'fixed_amount', 'label' => 'خصم مبلغ ثابت'],
            ['value' => 'free_feature', 'label' => 'ميزة مجانية'],
        ];
    }
}
