<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RenewSubscriptionRequest;
use App\Services\SubscriptionService;
use App\Services\PaymentService;
use App\Models\Plan;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OfficeSubscriptionController extends Controller
{
    protected SubscriptionService $subscriptionService;
    protected PaymentService $paymentService;

    public function __construct(
        SubscriptionService $subscriptionService,
        PaymentService $paymentService
    ) {
        $this->subscriptionService = $subscriptionService;
        $this->paymentService = $paymentService;
    }
    /**
     * عرض معلومات الاشتراك الحالي
     */
    public function show(): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        $subscription = $office->subscription;

        if (!$subscription) {
            return response()->json([
                'success' => true,
                'data' => [
                    'subscription' => null,
                    'message' => 'لا يوجد اشتراك حالي'
                ]
            ]);
        }

        // حساب الأيام المتبقية
        $daysRemaining = $subscription->daysRemaining();
        $isExpiringSoon = $subscription->isExpiringSoon(7);

        // إحصائيات الاستخدام
        $totalProperties = $office->properties()->count();
        $maxProperties = $office->max_properties;
        $remainingProperties = $maxProperties === -1 ? -1 : max(0, $maxProperties - $totalProperties);

        return response()->json([
            'success' => true,
            'data' => [
                'subscription' => [
                    'id' => $subscription->id,
                    'plan_name' => $subscription->plan->name,
                    'plan_slug' => $subscription->plan->slug,
                    'billing_period' => $subscription->billing_period,
                    'status' => $subscription->status,
                    'start_date' => $subscription->start_date->format('Y-m-d'),
                    'end_date' => $subscription->end_date->format('Y-m-d'),
                    'days_remaining' => $daysRemaining,
                    'is_expiring_soon' => $isExpiringSoon,
                    'is_active' => $subscription->isActive(),
                    'is_expired' => $subscription->isExpired(),
                    'is_on_trial' => $subscription->isOnTrial(),
                ],
                'plan' => [
                    'name' => $subscription->plan->name,
                    'description' => $subscription->plan->description,
                    'priority_level' => $subscription->plan->priority_level,
                    'features' => $subscription->plan->features,
                ],
                'limits' => [
                    'max_properties' => $maxProperties === -1 ? 'unlimited' : $maxProperties,
                    'used_properties' => $totalProperties,
                    'remaining_properties' => $remainingProperties === -1 ? 'unlimited' : $remainingProperties,
                    'can_add_more' => $office->canAddProperty(),
                ],
                'office' => [
                    'name' => $office->name,
                    'email' => $office->email,
                    'phone' => $office->phone,
                    'status' => $office->status,
                ]
            ]
        ]);
    }

    /**
     * طلب تجديد أو اشتراك جديد
     */
    public function renew(RenewSubscriptionRequest $request): JsonResponse
    {
        try {
            $user = auth()->user();
            $office = $user->office;

            if (!$office) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير مرتبط بمكتب'
                ], 403);
            }

            // التحقق من أن المستخدم هو صاحب المكتب
            if (!$user->isOwner()) {
                return response()->json([
                    'success' => false,
                    'message' => 'فقط صاحب المكتب يستطيع طلب تجديد الاشتراك'
                ], 403);
            }

            // التحقق من عدم وجود طلب معلق
            $pendingPayment = Payment::where('office_id', $office->id)
                ->where('payment_status', 'pending')
                ->exists();

            if ($pendingPayment) {
                return response()->json([
                    'success' => false,
                    'message' => 'لديك طلب اشتراك معلق بالفعل. يرجى انتظار موافقة الإدارة أو إلغاء الطلب الحالي'
                ], 400);
            }

            // جلب الباقة
            $plan = Plan::where('is_active', true)
                ->where('is_visible', true)
                ->findOrFail($request->plan_id);

            // حساب المبلغ
            $amount = $plan->getPriceForPeriod($request->billing_period);

            if (!$amount) {
                return response()->json([
                    'success' => false,
                    'message' => 'الباقة المحددة لا تدعم فترة الفوترة المختارة'
                ], 400);
            }

            DB::beginTransaction();

            try {
                // رفع إيصال الدفع
                $paymentProofPath = $request->file('payment_proof')->store('payments/proofs', 'public');

                // حساب تاريخ البداية والنهاية
                $currentSubscription = $office->subscription;
                
                if ($currentSubscription && $currentSubscription->isActive()) {
                    // إذا يوجد اشتراك نشط، الجديد يبدأ بعد انتهائه
                    $startDate = $currentSubscription->end_date->copy()->addDay();
                } else {
                    // إذا لا يوجد اشتراك نشط، يبدأ فوراً بعد الموافقة
                    $startDate = now();
                }

                // حساب تاريخ النهاية
                $endDate = $this->subscriptionService->calculateEndDate($startDate, $request->billing_period);
                $trialEndsAt = $plan->trial_days > 0 ? now()->addDays($plan->trial_days) : null;

                // إنشاء الاشتراك (pending) مباشرة
                $subscription = \App\Models\Subscription::create([
                    'office_id' => $office->id,
                    'plan_id' => $plan->id,
                    'billing_period' => $request->billing_period,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'trial_ends_at' => $trialEndsAt,
                    'status' => 'pending',
                    'notes' => $request->notes,
                    'created_by' => $user->id,
                ]);

                // إنشاء الدفعة (pending)
                $payment = $this->paymentService->create(
                    office: $office,
                    plan: $plan,
                    billingPeriod: $request->billing_period,
                    amount: $amount,
                    paymentMethod: $request->payment_method,
                    paymentProof: $paymentProofPath,
                    paymentDate: now()->toDateTimeString(),
                    subscription: $subscription,
                    createdBy: $user->id
                );

                DB::commit();

                // تحديد نوع الطلب
                $isRenewal = $currentSubscription && $currentSubscription->isActive();
                $requestType = $isRenewal ? 'تجديد' : 'اشتراك جديد';

                return response()->json([
                    'success' => true,
                    'message' => "تم إرسال طلب {$requestType} بنجاح. في انتظار موافقة الإدارة",
                    'data' => [
                        'payment' => [
                            'id' => $payment->id,
                            'amount' => $payment->amount,
                            'payment_method' => $payment->payment_method,
                            'payment_status' => $payment->payment_status,
                            'payment_date' => $payment->payment_date->format('Y-m-d H:i:s'),
                            'payment_proof_url' => asset('storage/' . $payment->payment_proof),
                        ],
                        'subscription' => [
                            'id' => $subscription->id,
                            'plan_name' => $plan->name,
                            'billing_period' => $subscription->billing_period,
                            'start_date' => $subscription->start_date->format('Y-m-d'),
                            'end_date' => $subscription->end_date->format('Y-m-d'),
                            'status' => $subscription->status,
                        ],
                        'current_subscription' => $currentSubscription ? [
                            'ends_at' => $currentSubscription->end_date->format('Y-m-d'),
                            'days_remaining' => $currentSubscription->daysRemaining(),
                        ] : null,
                        'message_details' => [
                            'type' => $isRenewal ? 'renewal' : 'new',
                            'info' => $isRenewal 
                                ? "اشتراكك الحالي ينتهي في {$currentSubscription->end_date->format('Y-m-d')}. الاشتراك الجديد سيبدأ تلقائياً من {$startDate->format('Y-m-d')}"
                                : "الاشتراك الجديد سيبدأ فوراً بعد موافقة الإدارة من {$startDate->format('Y-m-d')}"
                        ]
                    ]
                ], 201);

            } catch (\Exception $e) {
                DB::rollBack();
                
                // حذف الملف المرفوع إن وجد
                if (isset($paymentProofPath)) {
                    Storage::disk('public')->delete($paymentProofPath);
                }
                
                throw $e;
            }

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'الباقة المحددة غير موجودة أو غير متاحة'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Renew Subscription error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'office_id' => $office->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء معالجة طلب التجديد'
            ], 500);
        }
    }
}
