<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Services\SubscriptionService;
use App\Repositories\Contracts\SubscriptionRepositoryInterface;
use App\Repositories\Contracts\OfficeRepositoryInterface;
use App\Repositories\Contracts\PlanRepositoryInterface;
use App\DTOs\SubscriptionDTO;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionService $subscriptionService,
        private SubscriptionRepositoryInterface $subscriptionRepository,
        private OfficeRepositoryInterface $officeRepository,
        private PlanRepositoryInterface $planRepository
    ) {
        $this->middleware('permission:subscriptions.view')->only(['index', 'show']);
        $this->middleware('permission:subscriptions.create')->only(['create', 'store']);
        $this->middleware('permission:subscriptions.update')->only(['edit', 'update']);
        $this->middleware('permission:subscriptions.delete')->only('destroy');
        $this->middleware('permission:subscriptions.activate')->only('activate');
        $this->middleware('permission:subscriptions.cancel')->only('cancel');
        $this->middleware('permission:subscriptions.renew')->only('renew');
    }

    /**
     * عرض قائمة الاشتراكات
     */
    public function index(Request $request)
    {
        $filters = [
            'office_id' => $request->input('office_id'),
            'plan_id' => $request->input('plan_id'),
            'status' => $request->input('status'),
            'billing_period' => $request->input('billing_period'),
            'search' => $request->input('search'),
            'sort_by' => $request->input('sort_by', 'created_at'),
            'sort_order' => $request->input('sort_order', 'desc'),
        ];

        $subscriptions = $this->subscriptionRepository
            ->getAllWithRelations($filters)
            ->paginate($request->input('per_page', 10));

        $subscriptionsData = $subscriptions->through(function ($subscription) {
            return SubscriptionDTO::fromModel($subscription)->toIndexArray();
        });

        // الحصول على قوائم الفلاتر
        $offices = $this->officeRepository->all()->pluck('name', 'id');
        $plans = $this->planRepository->all()->pluck('name', 'id');

        return Inertia::render('Admin/Subscription/Index', [
            'subscriptions' => $subscriptionsData,
            'filters' => $filters,
            'offices' => $offices,
            'plans' => $plans,
        ]);
    }

    /**
     * عرض صفحة إضافة اشتراك جديد
     */
    public function create()
    {
        $offices = $this->officeRepository->all()->pluck('name', 'id');
        $plans = $this->planRepository->getActive();

        return Inertia::render('Admin/Subscription/Create', [
            'offices' => $offices,
            'plans' => $plans->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'price_monthly' => $plan->price_monthly,
                    'price_quarterly' => $plan->price_quarterly,
                    'price_semi_annual' => $plan->price_semi_annual,
                    'price_annual' => $plan->price_annual,
                    'max_properties' => $plan->max_properties,
                    'max_employees' => $plan->max_employees,
                    'trial_days' => $plan->trial_days,
                    'features' => $plan->features,
                ];
            }),
        ]);
    }

    /**
     * حفظ اشتراك جديد
     */
    public function store(StoreSubscriptionRequest $request)
    {
        try {
            $office = $this->officeRepository->findOrFail($request->office_id);
            $plan = $this->planRepository->findOrFail($request->plan_id);

            $subscription = $this->subscriptionService->create(
                $office,
                $plan,
                $request->billing_period,
                auth()->id()
            );

            // إضافة الملاحظات إذا وجدت
            if ($request->notes) {
                $this->subscriptionRepository->update($subscription->id, [
                    'notes' => $request->notes
                ]);
            }

            return redirect()
                ->route('admin.subscriptions.show', $subscription->id)
                ->with('success', 'تم إنشاء الاشتراك بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء إنشاء الاشتراك: ' . $e->getMessage());
        }
    }

    /**
     * عرض تفاصيل اشتراك
     */
    public function show($id)
    {
        $subscription = $this->subscriptionRepository->findWithRelations($id);
        $subscriptionData = SubscriptionDTO::fromModel($subscription)->toArray();

        return Inertia::render('Admin/Subscription/Show', [
            'subscription' => $subscriptionData,
        ]);
    }

    /**
     * عرض صفحة تعديل اشتراك
     */
    public function edit($id)
    {
        $subscription = $this->subscriptionRepository->findWithRelations($id);
        $subscriptionData = SubscriptionDTO::fromModel($subscription)->toArray();

        return Inertia::render('Admin/Subscription/Edit', [
            'subscription' => $subscriptionData,
        ]);
    }

    /**
     * تحديث اشتراك
     */
    public function update(UpdateSubscriptionRequest $request, $id)
    {
        try {
            $this->subscriptionService->updateSubscription($id, $request->validated());

            return redirect()
                ->route('admin.subscriptions.show', $id)
                ->with('success', 'تم تحديث الاشتراك بنجاح');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث الاشتراك: ' . $e->getMessage());
        }
    }

    /**
     * حذف اشتراك
     */
    public function destroy($id)
    {
        try {
            $this->subscriptionService->deleteSubscription($id);

            return redirect()
                ->route('admin.subscriptions.index')
                ->with('success', 'تم حذف الاشتراك بنجاح');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'حدث خطأ أثناء حذف الاشتراك: ' . $e->getMessage());
        }
    }

    /**
     * تفعيل اشتراك
     */
    public function activate($id)
    {
        try {
            $subscription = $this->subscriptionRepository->findOrFail($id);
            $this->subscriptionService->activate($subscription, auth()->id());

            return back()->with('success', 'تم تفعيل الاشتراك بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تفعيل الاشتراك: ' . $e->getMessage());
        }
    }

    /**
     * إلغاء اشتراك
     */
    public function cancel(Request $request, $id)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $subscription = $this->subscriptionRepository->findOrFail($id);
            $this->subscriptionService->cancel(
                $subscription,
                $request->reason,
                auth()->id()
            );

            return back()->with('success', 'تم إلغاء الاشتراك بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء إلغاء الاشتراك: ' . $e->getMessage());
        }
    }

    /**
     * تجديد اشتراك
     */
    public function renew(Request $request, $id)
    {
        $request->validate([
            'billing_period' => 'required|string|in:monthly,quarterly,semi_annual,annual',
        ]);

        try {
            $subscription = $this->subscriptionRepository->findOrFail($id);
            $newSubscription = $this->subscriptionService->renew(
                $subscription,
                $request->billing_period,
                auth()->id()
            );

            return redirect()
                ->route('admin.subscriptions.show', $newSubscription->id)
                ->with('success', 'تم تجديد الاشتراك بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تجديد الاشتراك: ' . $e->getMessage());
        }
    }
}
