<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use Illuminate\Http\Request;
use App\Services\AuthService;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * تسجيل الدخول للمكاتب (API)
     */
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $result = $this->authService->loginApi($request->only('email', 'password'), $request->ip());

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الدخول بنجاح',
                'data' => $result
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Login error: ' . $e->getMessage(), [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ غير متوقع'
            ], 500);
        }
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        try {
            // حذف Token الحالي
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم تسجيل الخروج بنجاح'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Office API Logout error: ' . $e->getMessage(), [
                'user_id' => $request->user() ? $request->user()->id : null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تسجيل الخروج'
            ], 500);
        }
    }

    /**
     * معلومات المستخدم الحالي
     */
    public function user(Request $request)
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $request->user()->load('office'),
                    'office' => $request->user()->office
                ]
            ], 200);
        } catch (\Exception $e) {
            Log::error('Office API User info error: ' . $e->getMessage(), [
                'user_id' => $request->user() ? $request->user()->id : null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب بيانات المستخدم'
            ], 500);
        }
    }

    /**
     * تغيير كلمة المرور
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        try {
            $result = $this->authService->changePassword(
                $request->user()->id,
                $request->current_password,
                $request->new_password
            );

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تغيير كلمة المرور بنجاح'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'كلمة المرور الحالية غير صحيحة'
            ], 422);

        } catch (\Exception $e) {
            Log::error('Office API Change Password error: ' . $e->getMessage(), [
                'user_id' => $request->user() ? $request->user()->id : null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تغيير كلمة المرور'
            ], 500);
        }
    }

    /**
     * نسيت كلمة المرور - إرسال رابط إعادة التعيين
     */
    public function forgotPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
            ]);

            $result = $this->authService->sendPasswordResetLink($request->email);

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'البريد الإلكتروني غير موجود'
            ], 404);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Forgot Password error: ' . $e->getMessage(), [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إرسال رابط إعادة التعيين'
            ], 500);
        }
    }

    /**
     * إعادة تعيين كلمة المرور
     */
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'token' => 'required|string',
                'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            ], [
                'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
                'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
                'password.mixed' => 'كلمة المرور يجب أن تحتوي على حرف كبير وحرف صغير على الأقل',
                'password.numbers' => 'كلمة المرور يجب أن تحتوي على رقم واحد على الأقل',
            ]);

            $result = $this->authService->resetPassword(
                $request->email,
                $request->token,
                $request->password
            );

            if ($result) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم إعادة تعيين كلمة المرور بنجاح'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'رابط إعادة التعيين غير صحيح أو منتهي الصلاحية'
            ], 422);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Reset Password error: ' . $e->getMessage(), [
                'email' => $request->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إعادة تعيين كلمة المرور'
            ], 500);
        }
    }
}
