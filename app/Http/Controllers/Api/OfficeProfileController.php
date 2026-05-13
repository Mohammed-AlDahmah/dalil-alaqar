<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Services\OfficeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class OfficeProfileController extends Controller
{
    protected UserService $userService;
    protected OfficeService $officeService;

    public function __construct(UserService $userService, OfficeService $officeService)
    {
        $this->userService = $userService;
        $this->officeService = $officeService;
    }

    /**
     * تحديث الملف الشخصي للمستخدم
     */
    public function updateProfile(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'phone_number' => 'sometimes|required|string|max:20',
                'whatsapp_number' => 'nullable|string|max:20',
            ]);

            $user = $this->userService->update(
                $request->user()->id,
                $request->only(['name', 'phone_number', 'whatsapp_number'])
            );

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الملف الشخصي بنجاح',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'whatsapp_number' => $user->whatsapp_number,
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Update Profile error: ' . $e->getMessage(), [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث الملف الشخصي'
            ], 500);
        }
    }

    /**
     * رفع صورة شخصية
     */
    public function uploadAvatar(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048', // 2MB
            ]);

            $user = $request->user();

            // حذف الصورة القديمة إن وجدت
            if ($user->avatar) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar);
            }

            // رفع الصورة الجديدة
            $path = $request->file('avatar')->store('avatars', 'public');

            // تحديث المستخدم
            $user = $this->userService->update($user->id, ['avatar' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'تم رفع الصورة الشخصية بنجاح',
                'data' => [
                    'avatar' => $user->avatar,
                    'avatar_url' => asset('storage/' . $user->avatar)
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Upload Avatar error: ' . $e->getMessage(), [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء رفع الصورة'
            ], 500);
        }
    }

    /**
     * عرض معلومات المكتب
     */
    public function showOffice(Request $request): JsonResponse
    {
        try {
            $office = $request->user()->office;

            if (!$office) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير مرتبط بمكتب'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $office->id,
                    'name' => $office->name,
                    'email' => $office->email,
                    'phone' => $office->phone,
                    'whatsapp_number' => $office->whatsapp_number,
                    'website' => $office->website,
                    'facebook' => $office->facebook,
                    'instagram' => $office->instagram,
                    'twitter' => $office->twitter,
                    'description' => $office->description,
                    'address' => $office->address,
                    'logo' => $office->logo,
                    'logo_url' => $office->logo ? asset('storage/' . $office->logo) : null,
                    'status' => $office->status,
                    'created_at' => $office->created_at?->format('Y-m-d H:i:s'),
                    'updated_at' => $office->updated_at?->format('Y-m-d H:i:s'),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Office API Show Office error: ' . $e->getMessage(), [
                'user_id' => $request->user()->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب معلومات المكتب'
            ], 500);
        }
    }

    /**
     * تحديث معلومات المكتب (فقط صاحب المكتب)
     */
    public function updateOffice(Request $request): JsonResponse
    {
        try {
            $office = $request->user()->office;

            if (!$office) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير مرتبط بمكتب'
                ], 403);
            }

            // التحقق من أن المستخدم هو صاحب المكتب
            if (!$request->user()->isOwner()) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بتعديل معلومات المكتب'
                ], 403);
            }

            $request->validate([
                'phone' => 'sometimes|required|string|max:20',
                'whatsapp_number' => 'nullable|string|max:20',
                'email' => 'sometimes|required|email|unique:offices,email,' . $office->id,
                'website' => 'nullable|url|max:255',
                'facebook' => 'nullable|url|max:255',
                'instagram' => 'nullable|url|max:255',
                'twitter' => 'nullable|url|max:255',
                'description' => 'nullable|string',
                'address' => 'nullable|string',
            ]);

            $updatedOffice = $this->officeService->update(
                $office->id,
                $request->only([
                    'phone', 'whatsapp_number', 'email', 'website',
                    'facebook', 'instagram', 'twitter', 'description', 'address'
                ])
            );

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث معلومات المكتب بنجاح',
                'data' => [
                    'id' => $updatedOffice->id,
                    'name' => $updatedOffice->name,
                    'email' => $updatedOffice->email,
                    'phone' => $updatedOffice->phone,
                    'whatsapp_number' => $updatedOffice->whatsapp_number,
                    'website' => $updatedOffice->website,
                    'facebook' => $updatedOffice->facebook,
                    'instagram' => $updatedOffice->instagram,
                    'twitter' => $updatedOffice->twitter,
                    'description' => $updatedOffice->description,
                    'address' => $updatedOffice->address,
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Update Office error: ' . $e->getMessage(), [
                'user_id' => $request->user()->id,
                'office_id' => $office->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث معلومات المكتب'
            ], 500);
        }
    }

    /**
     * رفع شعار المكتب (فقط صاحب المكتب)
     */
    public function uploadLogo(Request $request): JsonResponse
    {
        try {
            $office = $request->user()->office;

            if (!$office) {
                return response()->json([
                    'success' => false,
                    'message' => 'المستخدم غير مرتبط بمكتب'
                ], 403);
            }

            // التحقق من أن المستخدم هو صاحب المكتب
            if (!$request->user()->isOwner()) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بتعديل شعار المكتب'
                ], 403);
            }

            $request->validate([
                'logo' => 'required|image|mimes:jpeg,png,jpg|max:2048', // 2MB
            ]);

            // حذف الشعار القديم إن وجد
            if ($office->logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($office->logo);
            }

            // رفع الشعار الجديد
            $path = $request->file('logo')->store('offices/logos', 'public');

            // تحديث المكتب
            $updatedOffice = $this->officeService->update($office->id, ['logo' => $path]);

            return response()->json([
                'success' => true,
                'message' => 'تم رفع شعار المكتب بنجاح',
                'data' => [
                    'logo' => $updatedOffice->logo,
                    'logo_url' => asset('storage/' . $updatedOffice->logo)
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في البيانات المدخلة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Office API Upload Logo error: ' . $e->getMessage(), [
                'user_id' => $request->user()->id,
                'office_id' => $office->id,
                'error' => $e->getMessage(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء رفع الشعار'
            ], 500);
        }
    }
}
