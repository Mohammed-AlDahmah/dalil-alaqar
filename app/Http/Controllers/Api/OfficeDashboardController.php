<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class OfficeDashboardController extends Controller
{
    /**
     * إحصائيات Dashboard للمكتب
     */
    public function index(): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return response()->json([
                'success' => false,
                'message' => 'المستخدم غير مرتبط بمكتب'
            ], 403);
        }

        // إحصائيات العقارات
        $totalProperties = $office->properties()->count();
        $availableProperties = $office->properties()->where('status', 'available')->count();
        $reservedProperties = $office->properties()->where('status', 'reserved')->count();
        $soldProperties = $office->properties()->where('status', 'sold')->count();
        $rentedProperties = $office->properties()->where('status', 'rented')->count();

        // عقارات هذا الشهر
        $propertiesThisMonth = $office->properties()
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        // إحصائيات الموظفين
        $totalEmployees = $office->users()
            ->where('user_type', 'office_employee')
            ->count();

        $activeEmployees = $office->users()
            ->where('user_type', 'office_employee')
            ->where('is_active', true)
            ->count();

        // إحصائيات المشاهدات
        $totalViews = $office->properties()->sum('views_count');

        $viewsThisMonth = $office->properties()
            ->whereMonth('created_at', '>=', Carbon::now()->startOfMonth())
            ->sum('views_count');

        // معلومات الاشتراك
        $subscription = $office->subscription;
        $subscriptionData = null;

        if ($subscription) {
            $subscriptionData = [
                'plan_name' => $subscription->plan->name,
                'status' => $subscription->status,
                'end_date' => $subscription->end_date->format('Y-m-d'),
                'days_remaining' => $subscription->daysRemaining(),
                'is_expiring_soon' => $subscription->isExpiringSoon(7),
            ];
        }

        // أحدث العقارات
        $recentProperties = $office->properties()
            ->with(['propertyType', 'offerType', 'governorate'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($property) {
                return [
                    'id' => $property->id,
                    'title' => $property->title,
                    'price' => $property->price,
                    'status' => $property->status,
                    'property_type' => $property->propertyType->name,
                    'offer_type' => $property->offerType->name,
                    'governorate' => $property->governorate->name_ar,
                    'views_count' => $property->views_count,
                    'created_at' => $property->created_at->format('Y-m-d'),
                ];
            });

        // العقارات الأكثر مشاهدة
        $topViewedProperties = $office->properties()
            ->with(['propertyType', 'offerType'])
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($property) {
                return [
                    'id' => $property->id,
                    'title' => $property->title,
                    'property_type' => $property->propertyType->name,
                    'offer_type' => $property->offerType->name,
                    'views_count' => $property->views_count,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'properties' => [
                    'total' => $totalProperties,
                    'available' => $availableProperties,
                    'reserved' => $reservedProperties,
                    'sold' => $soldProperties,
                    'rented' => $rentedProperties,
                    'this_month' => $propertiesThisMonth,
                ],
                'employees' => [
                    'total' => $totalEmployees,
                    'active' => $activeEmployees,
                    'inactive' => $totalEmployees - $activeEmployees,
                ],
                'views' => [
                    'total' => $totalViews,
                    'this_month' => $viewsThisMonth,
                ],
                'subscription' => $subscriptionData,
                'limits' => [
                    'max_properties' => $office->max_properties === -1 ? 'unlimited' : $office->max_properties,
                    'used_properties' => $totalProperties,
                    'can_add_more' => $office->canAddProperty(),
                ],
                'recent_properties' => $recentProperties,
                'top_viewed_properties' => $topViewedProperties,
            ]
        ]);
    }
}
