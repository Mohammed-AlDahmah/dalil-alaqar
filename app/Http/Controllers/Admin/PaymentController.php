<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\PaymentRepository;
use App\Services\PaymentService;
use App\DTOs\PaymentDTO;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentRepository $paymentRepository,
        private PaymentService $paymentService
    ) {
        $this->middleware('permission:payments.view')->only(['index', 'pending', 'show']);
        $this->middleware('permission:payments.create')->only(['create', 'store']);
        $this->middleware('permission:payments.edit')->only(['edit', 'update']);
        $this->middleware('permission:payments.confirm')->only('confirm');
        $this->middleware('permission:payments.reject')->only('reject');
    }

    /**
     * عرض قائمة جميع الدفعات (تاريخ الدفعات)
     */
    public function index(Request $request)
    {
        $filters = [
            'payment_status' => $request->input('payment_status'),
            'office_id' => $request->input('office_id'),
            'plan_id' => $request->input('plan_id'),
            'payment_method' => $request->input('payment_method'),
            'search' => $request->input('search'),
            'sort_by' => $request->input('sort_by', 'created_at'),
            'sort_order' => $request->input('sort_order', 'desc'),
        ];

        $payments = $this->paymentRepository
            ->getAllWithRelations($filters)
            ->paginate($request->input('per_page', 10));

        $paymentsData = $payments->through(function ($payment) {
            return PaymentDTO::fromModel($payment)->toIndexArray();
        });

        return Inertia::render('Admin/Payment/Index', [
            'payments' => $paymentsData,
            'filters' => $filters,
        ]);
    }

    /**
     * عرض نموذج إضافة دفعة جديدة
     */
    public function create(Request $request)
    {
        // جلب المكاتب
        $offices = \App\Models\Office::select('id', 'name')->orderBy('name')->get();

        return Inertia::render('Admin/Payment/Create', [
            'offices' => $offices,
            'payment_methods' => [
                ['value' => 'cash', 'label' => 'نقدي'],
                ['value' => 'bank_transfer', 'label' => 'تحويل بنكي'],
            ],
        ]);
    }

    /**
     * جلب الاشتراكات المعلقة لمكتب معين (API endpoint)
     */
    public function getOfficeSubscriptions($office_id)
    {
        $subscriptions = \App\Models\Subscription::with('plan')
            ->where('office_id', $office_id)
            ->where('status', 'pending')
            ->get()
            ->map(function ($subscription) {
                return [
                    'id' => $subscription->id,
                    'plan_name' => $subscription->plan->name,
                    'billing_period' => $subscription->billing_period,
                    'amount' => $subscription->plan->getPriceForPeriod($subscription->billing_period),
                    'start_date' => $subscription->start_date->format('Y-m-d'),
                    'end_date' => $subscription->end_date->format('Y-m-d'),
                ];
            });

        return response()->json([
            'subscriptions' => $subscriptions
        ]);
    }

    /**
     * حفظ دفعة جديدة
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'office_id' => 'required|exists:offices,id',
            'subscription_id' => 'required|exists:subscriptions,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'receipt_image' => 'nullable|image|max:2048', // صورة إيصال الدفع
        ]);

        try {
            // جلب الاشتراك
            $subscription = \App\Models\Subscription::with('plan')->findOrFail($validated['subscription_id']);
            
            // التحقق من أن الاشتراك يخص المكتب المحدد
            if ($subscription->office_id != $validated['office_id']) {
                return back()->with('error', 'الاشتراك لا يخص المكتب المحدد');
            }

            // رفع صورة الإيصال إن وجدت
            $receiptPath = null;
            if ($request->hasFile('receipt_image')) {
                $receiptPath = $request->file('receipt_image')->store('payments/receipts', 'public');
            }

            // إنشاء المدفوعة
            $payment = \App\Models\Payment::create([
                'office_id' => $validated['office_id'],
                'subscription_id' => $validated['subscription_id'],
                'plan_id' => $subscription->plan_id,
                'billing_period' => $subscription->billing_period,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_date' => $validated['payment_date'],
                'payment_status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'payment_proof' => $receiptPath,
            ]);

            // TODO: إرسال إشعار للمكتب بتفاصيل الدفع

            return redirect()
                ->route('admin.payments.show', $payment->id)
                ->with('success', 'تم إضافة المدفوعة بنجاح. في انتظار التأكيد.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء إضافة المدفوعة: ' . $e->getMessage());
        }
    }

    /**
     * عرض نموذج تعديل دفعة معلقة
     */
    public function edit($id)
    {
        $payment = $this->paymentRepository->findWithRelations($id);

        // التحقق من أن الدفعة معلقة فقط
        if (!$payment->isPending()) {
            return redirect()
                ->route('admin.payments.show', $id)
                ->with('error', 'لا يمكن تعديل هذه الدفعة. يمكن تعديل الدفعات المعلقة فقط.');
        }

        $paymentData = PaymentDTO::fromModel($payment)->toArray();

        return Inertia::render('Admin/Payment/Edit', [
            'payment' => $paymentData,
            'payment_methods' => [
                ['value' => 'cash', 'label' => 'نقدي'],
                ['value' => 'bank_transfer', 'label' => 'تحويل بنكي'],
            ],
        ]);
    }

    /**
     * تحديث دفعة معلقة
     */
    public function update(Request $request, $id)
    {
        $payment = $this->paymentRepository->findOrFail($id);

        // التحقق من أن الدفعة معلقة فقط
        if (!$payment->isPending()) {
            return back()->with('error', 'لا يمكن تعديل هذه الدفعة. يمكن تعديل الدفعات المعلقة فقط.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'receipt_image' => 'nullable|image|max:2048',
        ]);

        try {
            // رفع صورة الإيصال الجديدة إن وجدت
            $receiptPath = $payment->payment_proof;
            if ($request->hasFile('receipt_image')) {
                // حذف الصورة القديمة
                if ($receiptPath && \Storage::disk('public')->exists($receiptPath)) {
                    \Storage::disk('public')->delete($receiptPath);
                }
                $receiptPath = $request->file('receipt_image')->store('payments/receipts', 'public');
            }

            // تحديث الدفعة
            $payment->update([
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
                'payment_proof' => $receiptPath,
            ]);

            return redirect()
                ->route('admin.payments.show', $payment->id)
                ->with('success', 'تم تحديث المدفوعة بنجاح.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث المدفوعة: ' . $e->getMessage());
        }
    }

    /**
     * عرض قائمة الدفعات المعلقة
     */
    public function pending(Request $request)
    {
        $filters = [
            'office_id' => $request->input('office_id'),
            'plan_id' => $request->input('plan_id'),
            'payment_method' => $request->input('payment_method'),
            'search' => $request->input('search'),
            'sort_by' => $request->input('sort_by', 'created_at'),
            'sort_order' => $request->input('sort_order', 'desc'),
        ];

        $payments = $this->paymentRepository
            ->getPending($filters)
            ->paginate($request->input('per_page', 10));

        $paymentsData = $payments->through(function ($payment) {
            return PaymentDTO::fromModel($payment)->toIndexArray();
        });

        return Inertia::render('Admin/Payment/Pending', [
            'payments' => $paymentsData,
            'filters' => $filters,
        ]);
    }

    /**
     * عرض تفاصيل دفعة
     */
    public function show($id)
    {
        $payment = $this->paymentRepository->findWithRelations($id);
        $paymentData = PaymentDTO::fromModel($payment)->toArray();

        return Inertia::render('Admin/Payment/Show', [
            'payment' => $paymentData,
        ]);
    }

    /**
     * تأكيد دفعة وتفعيل الاشتراك
     */
    public function confirm(Request $request, $id)
    {
        try {
            $payment = $this->paymentRepository->findOrFail($id);

            // التحقق من أن الدفعة معلقة
            if (!$payment->isPending()) {
                return back()->with('error', 'لا يمكن تأكيد هذه الدفعة');
            }

            // تأكيد الدفعة وتفعيل الاشتراك
            $this->paymentService->confirm($payment, auth()->id());

            return back()->with('success', 'تم تأكيد الدفعة وتفعيل الاشتراك بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء تأكيد الدفعة: ' . $e->getMessage());
        }
    }

    /**
     * رفض دفعة
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        try {
            $payment = $this->paymentRepository->findOrFail($id);

            // التحقق من أن الدفعة معلقة
            if (!$payment->isPending()) {
                return back()->with('error', 'لا يمكن رفض هذه الدفعة');
            }

            // رفض الدفعة
            $this->paymentService->reject($payment, $request->rejection_reason);

            return back()->with('success', 'تم رفض الدفعة بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'حدث خطأ أثناء رفض الدفعة: ' . $e->getMessage());
        }
    }
}
