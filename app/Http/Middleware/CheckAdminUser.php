<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminUser
{
    /**
     * التحقق من أن المستخدم من نوع إدارة فقط
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // التحقق من نوع المستخدم
        if ($user->user_type !== 'admin') {
            abort(403, 'غير مصرح لك بالدخول إلى لوحة التحكم الإدارية');
        }
        
        // التحقق من أن الحساب نشط
        if (!$user->is_active) {
            abort(403, 'حسابك معطل. يرجى التواصل مع الإدارة');
        }
        
        return $next($request);
    }
}
