<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class OfficeSubscriptionController extends Controller
{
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
}
