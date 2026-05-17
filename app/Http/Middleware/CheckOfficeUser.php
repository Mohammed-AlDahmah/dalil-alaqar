<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckOfficeUser
{
    /**
     * التحقق من أن المستخدم من نوع مكتب فقط
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // التحقق من نوع المستخدم
        if (!in_array($user->user_type, ['office_owner', 'office_employee'])) {
            return response()->json([
                'message' => 'غير مصرح لك بالدخول'
            ], 403);
        }

        // التحقق من أن الحساب نشط
        if (!$user->is_active) {
            return response()->json([
                'message' => 'حسابك معطل. يرجى التواصل مع الإدارة'
            ], 403);
        }

        // تحميل المكتب والاشتراك النشط مسبقاً لتجنب N+1 queries
        $user->load(['office.subscription']);

        // التحقق من أن المكتب نشط
        if ($user->office && $user->office->status !== 'active') {
            return response()->json([
                'message' => 'المكتب معطل. يرجى التواصل مع الإدارة'
            ], 403);
        }

        // التحقق من أن المكتب لديه اشتراك نشط (باستخدام العلاقة المحملة مسبقاً)
        if ($user->office && !$user->office->subscription) {
            return response()->json([
                'message' => 'اشتراك المكتب منتهي. يرجى تجديد الاشتراك'
            ], 403);
        }

        return $next($request);
    }
}
