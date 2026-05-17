<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class AuthService
{
    // تسجيل دخول API (token) - للمكاتب
    public function loginApi(array $credentials, ?string $ip = null): array
    {
        $user = User::where('email', $credentials['email'])->first();

        // ✅ التحقق 1: المستخدم موجود وكلمة المرور صحيحة
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['بيانات تسجيل الدخول غير صحيحة'],
            ]);
        }

        // ✅ التحقق 2: المستخدم من نوع مكتب فقط
        if (!in_array($user->user_type, ['office_owner', 'office_employee'])) {
            throw ValidationException::withMessages([
                'email' => ['غير مصرح لك بالدخول من هنا'],
            ]);
        }

        // ✅ التحقق 3: الحساب نشط
        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['الحساب معطل، يرجى التواصل مع الإدارة'],
            ]);
        }

        // ✅ التحقق 4: المكتب نشط
        if ($user->office && $user->office->status !== 'active') {
            throw ValidationException::withMessages([
                'email' => ['المكتب معطل، يرجى التواصل مع الإدارة'],
            ]);
        }

        // ✅ التحقق 5: المكتب لديه اشتراك نشط
        if ($user->office && !$user->office->hasActiveSubscription()) {
            throw ValidationException::withMessages([
                'email' => ['اشتراك المكتب منتهي، يرجى تجديد الاشتراك'],
            ]);
        }

        // تحديث آخر تسجيل دخول
        $user->update(['last_login_at' => now()]);

        $token = $user->createToken('office-app')->plainTextToken;

        // ✅ إعادة تعيين عداد محاولات تسجيل الدخول بعد النجاح
        if ($ip) {
            RateLimiter::clear(md5('office-login' . $ip));
        }

        $userData = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone_number' => $user->phone_number,
            'whatsapp_number' => $user->whatsapp_number,
            'user_type' => $user->user_type,
            'office_id' => $user->office_id,
            'is_active' => $user->is_active,
            'created_by' => $user->created_by,
            'updated_by' => $user->updated_by,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ];

        return [
            'user' => $userData,
            'office' => $user->office,
            'token' => $token,
        ];
    }

    // تسجيل دخول session (Inertia/web)
    public function loginWeb(array $credentials): \App\Models\User
    {
        if (!Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            throw ValidationException::withMessages([
                'email' => ['بيانات تسجيل الدخول غير صحيحة'],
            ]);
        }

        $user = Auth::user();

        // ✅ التحقق 1: المستخدم من نوع إدارة فقط
        if ($user->user_type !== 'admin') {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => ['غير مصرح لك بالدخول إلى لوحة التحكم الإدارية'],
            ]);
        }

        // ✅ التحقق 2: الحساب نشط
        if (!$user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => ['الحساب معطل، يرجى التواصل مع الإدارة'],
            ]);
        }

        // تحديث آخر تسجيل دخول
        $user->update(['last_login_at' => now()]);

        return $user;
    }

    public function logout(Request $request): \Illuminate\Http\RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dashboard');
    }


    public function logoutFromAllDevices($user): bool
    {
        if ($user) {
            $user->tokens()->delete();
        }
        return true;
    }

    /**
     * تغيير كلمة المرور
     */
    public function changePassword($userId, $currentPassword, $newPassword): bool
    {
        $user = User::find($userId);

        if (!$user) {
            return false;
        }

        // التحقق من كلمة المرور الحالية
        if (!Hash::check($currentPassword, $user->password)) {
            return false;
        }

        // تحديث كلمة المرور
        $user->update([
            'password' => Hash::make($newPassword)
        ]);

        // حذف جميع الـ tokens (تسجيل خروج من جميع الأجهزة)
        $user->tokens()->delete();

        return true;
    }

    /**
     * إرسال رابط إعادة تعيين كلمة المرور
     */
    public function sendPasswordResetLink($email): bool
    {
        $user = User::where('email', $email)
            ->whereIn('user_type', ['office_owner', 'office_employee'])
            ->first();

        if (!$user) {
            return false;
        }

        // إنشاء token لإعادة التعيين
        $token = \Illuminate\Support\Str::random(64);

        // حفظ الـ token في قاعدة البيانات
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'email' => $email,
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        // إرسال البريد الإلكتروني (يمكن تفعيله لاحقاً)
        // Mail::to($user->email)->send(new ResetPasswordMail($token));

        return true;
    }

    /**
     * إعادة تعيين كلمة المرور
     */
    public function resetPassword($email, $token, $newPassword): bool
    {
        // البحث عن الـ token
        $resetRecord = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$resetRecord) {
            return false;
        }

        // التحقق من الـ token
        if (!Hash::check($token, $resetRecord->token)) {
            return false;
        }

        // التحقق من أن الـ token لم ينتهي (صالح لمدة ساعة)
        if (now()->diffInMinutes($resetRecord->created_at) > 60) {
            return false;
        }

        // البحث عن المستخدم
        $user = User::where('email', $email)
            ->whereIn('user_type', ['office_owner', 'office_employee'])
            ->first();

        if (!$user) {
            return false;
        }

        // تحديث كلمة المرور
        $user->update([
            'password' => Hash::make($newPassword)
        ]);

        // حذف الـ token
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();

        // حذف جميع الـ tokens (تسجيل خروج من جميع الأجهزة)
        $user->tokens()->delete();

        return true;
    }
}
