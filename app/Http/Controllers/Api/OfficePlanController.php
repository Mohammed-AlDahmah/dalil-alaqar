<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\DTOs\PlanDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class OfficePlanController extends Controller
{
    /**
     * عرض جميع الباقات المتاحة
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $plans = Plan::where('is_active', true)
                ->where('is_visible', true)
                ->orderBy('priority_level', 'desc')
                ->get();

            $plansData = $plans->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'slug' => $plan->slug,
                    'description' => $plan->description,
                    
                    // الأسعار
                    'prices' => [
                        'monthly' => $plan->price_monthly,
                        'quarterly' => $plan->price_quarterly,
                        'semi_annual' => $plan->price_semi_annual,
                        'annual' => $plan->price_annual,
                    ],
                    
                    // الحدود
                    'limits' => [
                        'max_properties' => $plan->max_properties,
                        'max_employees' => $plan->max_employees,
                        'is_unlimited_properties' => $plan->max_properties === -1,
                        'is_unlimited_employees' => $plan->max_employees === -1,
                    ],
                    
                    // الميزات
                    'features' => $plan->features,
                    'priority_level' => $plan->priority_level,
                    'trial_days' => $plan->trial_days,
                    'has_trial' => $plan->trial_days > 0,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'تم جلب الباقات بنجاح',
                'data' => $plansData
            ]);
        } catch (\Exception $e) {
            Log::error('Office API Get Plans error: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب الباقات'
            ], 500);
        }
    }

    /**
     * عرض تفاصيل باقة محددة
     * 
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        try {
            $plan = Plan::where('is_active', true)
                ->where('is_visible', true)
                ->findOrFail($id);

            $planData = [
                'id' => $plan->id,
                'name' => $plan->name,
                'slug' => $plan->slug,
                'description' => $plan->description,
                
                // الأسعار
                'prices' => [
                    'monthly' => $plan->price_monthly,
                    'quarterly' => $plan->price_quarterly,
                    'semi_annual' => $plan->price_semi_annual,
                    'annual' => $plan->price_annual,
                ],
                
                // الحدود
                'limits' => [
                    'max_properties' => $plan->max_properties,
                    'max_employees' => $plan->max_employees,
                    'is_unlimited_properties' => $plan->max_properties === -1,
                    'is_unlimited_employees' => $plan->max_employees === -1,
                ],
                
                // الميزات
                'features' => $plan->features,
                'priority_level' => $plan->priority_level,
                'trial_days' => $plan->trial_days,
                'has_trial' => $plan->trial_days > 0,
                
                // معلومات إضافية
                'created_at' => $plan->created_at?->format('Y-m-d H:i:s'),
            ];

            return response()->json([
                'success' => true,
                'message' => 'تم جلب تفاصيل الباقة بنجاح',
                'data' => $planData
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'الباقة غير موجودة أو غير متاحة'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Office API Get Plan Details error: ' . $e->getMessage(), [
                'plan_id' => $id,
                'error' => $e->getMessage(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب تفاصيل الباقة'
            ], 500);
        }
    }
}
