<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OfficeEmployeeController;
use App\Http\Controllers\Api\OfficePropertyController;
use App\Http\Controllers\Api\PropertyImageController;
use App\Http\Controllers\Api\PublicDataController;
use App\Http\Controllers\Api\OfficeSubscriptionController;
use App\Http\Controllers\Api\OfficeProfileController;
use App\Http\Controllers\Api\OfficeDashboardController;
use App\Http\Controllers\Api\N8nWebhookController;
use App\Http\Controllers\Api\ChatbotController;

/*
|--------------------------------------------------------------------------
| API Routes للمكاتب العقارية
|--------------------------------------------------------------------------
|
| هذه Routes مخصصة لتطبيق الموبايل الخاص بالمكاتب (Phase 10)
| المصادقة: Laravel Sanctum (Token-based)
|
| ملاحظة: جميع الـ APIs تحتاج مصادقة (للمكاتب فقط)
|
*/

// ========================================
// Office APIs
// ========================================
Route::prefix('office')->name('office.')->group(function () {

    // تسجيل الدخول (بدون مصادقة) - محدد بـ 5 محاولات/دقيقة لكل IP
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:office-login')
        ->name('login');

    // نسيت كلمة المرور (بدون مصادقة) - محدد بـ 3 محاولات/دقيقة لكل بريد إلكتروني
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
        ->middleware('throttle:forgot-password')
        ->name('forgot-password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');

    // Routes محمية (تحتاج مصادقة + تحقق من نوع المستخدم)
    Route::middleware(['auth:sanctum', 'check.office.user'])->group(function () {
        // المصادقة
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/user', [AuthController::class, 'user'])->name('user');
        Route::post('/change-password', [AuthController::class, 'changePassword'])->name('change-password');

        // Dashboard
        Route::get('/dashboard', [OfficeDashboardController::class, 'index'])->name('dashboard');

        // الملف الشخصي
        Route::put('/profile', [OfficeProfileController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/avatar', [OfficeProfileController::class, 'uploadAvatar'])->name('profile.avatar');

        // معلومات المكتب
        Route::get('/office', [OfficeProfileController::class, 'showOffice'])->name('office.show');
        Route::put('/office', [OfficeProfileController::class, 'updateOffice'])->name('office.update');
        Route::post('/office/logo', [OfficeProfileController::class, 'uploadLogo'])->name('office.logo');

        // معلومات الاشتراك
        Route::get('/subscription', [OfficeSubscriptionController::class, 'show'])->name('subscription');
        Route::post('/subscription/renew', [OfficeSubscriptionController::class, 'renew'])->name('subscription.renew');

        // الباقات المتاحة
        Route::get('/plans', [\App\Http\Controllers\Api\OfficePlanController::class, 'index'])->name('plans.index');
        Route::get('/plans/{plan}', [\App\Http\Controllers\Api\OfficePlanController::class, 'show'])->name('plans.show');

        // المدفوعات
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\OfficePaymentController::class, 'index'])->name('index');
            Route::get('/stats', [\App\Http\Controllers\Api\OfficePaymentController::class, 'stats'])->name('stats');
            Route::get('/{payment}', [\App\Http\Controllers\Api\OfficePaymentController::class, 'show'])->name('show');
        });

        // البيانات الأساسية (محمية - للمكاتب المسجلة فقط)
        Route::prefix('data')->name('data.')->group(function () {
            Route::get('/governorates', [PublicDataController::class, 'governorates'])->name('governorates');
            Route::get('/governorates/{governorate}/districts', [PublicDataController::class, 'districts'])->name('districts');
            Route::get('/districts/{district}/areas', [PublicDataController::class, 'areas'])->name('areas');
            Route::get('/property-types', [PublicDataController::class, 'propertyTypes'])->name('property-types');
            Route::get('/offer-types', [PublicDataController::class, 'offerTypes'])->name('offer-types');
            Route::get('/currencies', [PublicDataController::class, 'currencies'])->name('currencies');
        });

        // إدارة الموظفين (Phase 9.5)
        Route::prefix('employees')->name('employees.')->group(function () {
            Route::get('/', [OfficeEmployeeController::class, 'index'])->name('index');
            Route::post('/', [OfficeEmployeeController::class, 'store'])->name('store');
            Route::get('/stats', [OfficeEmployeeController::class, 'stats'])->name('stats');
            Route::get('/{employee}', [OfficeEmployeeController::class, 'show'])->name('show');
            Route::put('/{employee}', [OfficeEmployeeController::class, 'update'])->name('update');
            Route::delete('/{employee}', [OfficeEmployeeController::class, 'destroy'])->name('destroy');
            Route::patch('/{employee}/toggle-status', [OfficeEmployeeController::class, 'toggleStatus'])->name('toggle-status');
        });

        // إدارة العقارات (Phase 11)
        Route::prefix('properties')->name('properties.')->group(function () {
            Route::get('/', [OfficePropertyController::class, 'index'])->name('index');
            Route::post('/', [OfficePropertyController::class, 'store'])->name('store');
            Route::get('/stats', [OfficePropertyController::class, 'stats'])->name('stats');
            Route::get('/{property}', [OfficePropertyController::class, 'show'])->name('show');
            Route::put('/{property}', [OfficePropertyController::class, 'update'])->name('update');
            Route::delete('/{property}', [OfficePropertyController::class, 'destroy'])->name('destroy');
            Route::patch('/{property}/status', [OfficePropertyController::class, 'updateStatus'])->name('update-status');

            // إدارة صور العقارات
            Route::prefix('{property}/images')->name('images.')->group(function () {
                Route::get('/', [PropertyImageController::class, 'index'])->name('index');
                Route::post('/', [PropertyImageController::class, 'store'])->name('store');
                Route::post('/multiple', [PropertyImageController::class, 'storeMultiple'])->name('store-multiple');
                Route::post('/reorder', [PropertyImageController::class, 'reorder'])->name('reorder');
                Route::patch('/{image}/primary', [PropertyImageController::class, 'setPrimary'])->name('set-primary');
                Route::delete('/{image}', [PropertyImageController::class, 'destroy'])->name('destroy');
            });
        });
    });
});

// ========================================
// n8n Webhook Routes (API key auth + rate limiting)
// ========================================
Route::prefix('webhooks/n8n')->middleware(['throttle:n8n-webhook', 'verify.n8n.api.key'])->group(function () {
    Route::post('/whatsapp/incoming', [N8nWebhookController::class, 'whatsappIncoming']);
    Route::post('/reply', [N8nWebhookController::class, 'reply']);
    Route::post('/in-app/incoming', [N8nWebhookController::class, 'inAppIncoming']);
    Route::get('/properties', [N8nWebhookController::class, 'properties']);
    Route::get('/properties/{id}', [N8nWebhookController::class, 'showProperty']);
    Route::get('/offices/{id}', [N8nWebhookController::class, 'showOffice']);
    Route::patch('/conversations/{id}/name', [N8nWebhookController::class, 'updateConversationName']);
});

// ========================================
// Chatbot Public Routes (no auth, rate limited)
// ========================================
Route::prefix('chatbot')->middleware('throttle:chatbot')->group(function () {
    Route::post('/send-message', [ChatbotController::class, 'sendMessage']);
    Route::get('/messages/{conversationId}', [ChatbotController::class, 'getMessages']);
    Route::get('/status', [ChatbotController::class, 'status']);
});
