<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\DTOs\PaymentDTO;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class OfficePaymentController extends Controller
{
    /**
     * عرض سجل المدفوعات
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $office = auth()->user()->office;

            if (!$office) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير مرتبط بمكتب'
                ], 403);
            }

            $perPage = $request->input('per_page', 15);
            $status = $request->input('status'); // pending, confirmed, rejected

            $query = Payment::where('office_id', $office->id)
                ->with(['plan', 'subscription'])
                ->orderBy('created_at', 'desc');

            // فلترة حسب الحالة
            if ($status && in_array($status, ['pending', 'confirmed', 'rejected'])) {
                $query->where('payment_status', $status);
            }

            $payments = $query->paginate($perPage);

            $payments->getCollection()->transform(function ($payment) {
                return [
                    'id' => $payment->id,
                    'plan_name' => $payment->plan->name,
                    'billing_period' => $payment->billing_period,
                    'billing_period_ar' => $this->getBillingPeriodArabic($payment->billing_period),
                    'amount' => $payment->amount,
                    'payment_method' => $payment->payment_method,
                    'payment_method_ar' => $payment->payment_method === 'cash' ? 'نقدي' : 'تحويل بنكي',
                    'payment_status' => $payment->payment_status,
                    'payment_status_ar' => $this->getPaymentStatusArabic($payment->payment_status),
                    'payment_date' => $payment->payment_date?->format('Y-m-d H:i:s'),
                    'payment_proof_url' => $payment->payment_proof ? asset('storage/' . $payment->payment_proof) : null,
                    'confirmed_at' => $payment->confirmed_at?->format('Y-m-d H:i:s'),
                    'rejection_reason' => $payment->rejection_reason,
                    'subscription_id' => $payment->subscription_id,
                    'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'تم جلب سجل المدفوعات بنجاح',
                'data' => $payments
            ]);
        } catch (\Exception $e) {
            Log::error('Office API Get Payments error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب سجل المدفوعات'
            ], 500);
        }
    }

    /**
     * عرض تفاصيل دفعة محددة
     */
    public function show($id): JsonResponse
    {
        try {
            $office = auth()->user()->office;

            if (!$office) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير مرتبط بمكتب'
                ], 403);
            }

            $payment = Payment::where('office_id', $office->id)
                ->with(['plan', 'subscription', 'confirmedBy'])
                ->findOrFail($id);

            $paymentData = [
                'id' => $payment->id,
                
                // معلومات الباقة
                'plan' => [
                    'id' => $payment->plan->id,
                    'name' => $payment->plan->name,
                    'description' => $payment->plan->description,
                ],
                
                // معلومات الدفع
                'billing_period' => $payment->billing_period,
                'billing_period_ar' => $this->getBillingPeriodArabic($payment->billing_period),
                'amount' => $payment->amount,
                'payment_method' => $payment->payment_method,
                'payment_method_ar' => $payment->payment_method === 'cash' ? 'نقدي' : 'تحويل بنكي',
                'payment_date' => $payment->payment_date?->format('Y-m-d H:i:s'),
                'payment_proof_url' => $payment->payment_proof ? asset('storage/' . $payment->payment_proof) : null,
                
                // الحالة
                'payment_status' => $payment->payment_status,
                'payment_status_ar' => $this->getPaymentStatusArabic($payment->payment_status),
                
                // معلومات الموافقة/الرفض
                'confirmed_by' => $payment->confirmedBy ? $payment->confirmedBy->name : null,
                'confirmed_at' => $payment->confirmed_at?->format('Y-m-d H:i:s'),
                'rejection_reason' => $payment->rejection_reason,
                
                // معلومات الاشتراك
                'subscription' => $payment->subscription ? [
                    'id' => $payment->subscription->id,
                    'start_date' => $payment->subscription->start_date->format('Y-m-d'),
                    'end_date' => $payment->subscription->end_date->format('Y-m-d'),
                    'status' => $payment->subscription->status,
                ] : null,
                
                // التواريخ
                'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $payment->updated_at->format('Y-m-d H:i:s'),
            ];

            return response()->json([
                'success' => true,
                'message' => 'تم جلب تفاصيل الدفعة بنجاح',
                'data' => $paymentData
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'الدفعة غير موجودة'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Office API Get Payment Details error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'payment_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب تفاصيل الدفعة'
            ], 500);
        }
    }

    /**
     * إحصائيات المدفوعات
     */
    public function stats(): JsonResponse
    {
        try {
            $office = auth()->user()->office;

            if (!$office) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير مرتبط بمكتب'
                ], 403);
            }

            $totalPayments = Payment::where('office_id', $office->id)->count();
            $pendingPayments = Payment::where('office_id', $office->id)
                ->where('payment_status', 'pending')
                ->count();
            $confirmedPayments = Payment::where('office_id', $office->id)
                ->where('payment_status', 'confirmed')
                ->count();
            $rejectedPayments = Payment::where('office_id', $office->id)
                ->where('payment_status', 'rejected')
                ->count();
            
            $totalAmount = Payment::where('office_id', $office->id)
                ->where('payment_status', 'confirmed')
                ->sum('amount');

            return response()->json([
                'success' => true,
                'data' => [
                    'total' => $totalPayments,
                    'pending' => $pendingPayments,
                    'confirmed' => $confirmedPayments,
                    'rejected' => $rejectedPayments,
                    'total_amount_paid' => $totalAmount,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Office API Get Payment Stats error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب إحصائيات المدفوعات'
            ], 500);
        }
    }

    /**
     * ترجمة فترة الفوترة
     */
    private function getBillingPeriodArabic($period): string
    {
        return match($period) {
            'monthly' => 'شهري',
            'quarterly' => 'ربع سنوي',
            'semi_annual' => 'نصف سنوي',
            'annual' => 'سنوي',
            'trial' => 'تجريبي',
            default => $period,
        };
    }

    /**
     * ترجمة حالة الدفع
     */
    private function getPaymentStatusArabic($status): string
    {
        return match($status) {
            'pending' => 'معلق',
            'confirmed' => 'مؤكد',
            'rejected' => 'مرفوض',
            default => $status,
        };
    }
}
