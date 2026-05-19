<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NeighborhoodController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\GovernorateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\OfficeController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\AdvertisementController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PropertyTypeController;
use App\Http\Controllers\Admin\OfferTypeController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\ConversationController;
use App\Http\Controllers\Admin\N8nSettingsController;
use App\Support\RoutePermissions;
use App\Http\Controllers\LocaleController;


Route::middleware(['auth', 'check.admin.user'])->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard')
        ->middleware(RoutePermissions::can('dashboard.view'));

    // Profile
    Route::get('/profile', fn () => Inertia('Others/UserProfile'))
        ->name('admin.profile')
        ->middleware(RoutePermissions::can('profile.view'));

    // Locations (صفحة موحدة للمواقع الجغرافية)
    Route::get('locations', [LocationController::class, 'index'])
        ->name('admin.locations.index')
        ->middleware(RoutePermissions::can('governorates.view'));

    // Governorates (controller has constructor-based middleware)
    Route::resource('governorates', GovernorateController::class)
        ->names('admin.governorates');

    Route::patch('governorates/{id}/activate', [GovernorateController::class, 'activate'])
        ->name('admin.governorates.activate');

    Route::patch('governorates/{id}/deactivate', [GovernorateController::class, 'deactivate'])
        ->name('admin.governorates.deactivate');

    // Get districts for a governorate (API endpoint)
    Route::get('governorates/{governorate}/districts', [GovernorateController::class, 'districts'])
        ->name('admin.governorates.districts')
        ->middleware(RoutePermissions::can('governorates.view'));

    // Districts (controller has constructor-based middleware)
    Route::resource('districts', DistrictController::class)
        ->names('admin.districts');

    Route::patch('districts/{id}/activate', [DistrictController::class, 'activate'])
        ->name('admin.districts.activate');

    Route::patch('districts/{id}/deactivate', [DistrictController::class, 'deactivate'])
        ->name('admin.districts.deactivate');

    // Neighborhoods (controller has constructor-based middleware)
    Route::resource('neighborhoods', NeighborhoodController::class)
        ->names('admin.neighborhoods');

    Route::patch('neighborhoods/{id}/activate', [NeighborhoodController::class, 'activate'])
        ->name('admin.neighborhoods.activate');

    Route::patch('neighborhoods/{id}/deactivate', [NeighborhoodController::class, 'deactivate'])
        ->name('admin.neighborhoods.deactivate');

    // Users (controller has constructor-based middleware)
    Route::resource('users', UserController::class)
        ->names('admin.users');

    Route::patch('users/{id}/activate', [UserController::class, 'activate'])
        ->name('admin.users.activate');

    Route::patch('users/{id}/deactivate', [UserController::class, 'deactivate'])
        ->name('admin.users.deactivate');

    // Roles (controller has constructor-based middleware)
    Route::resource('roles', RoleController::class)
        ->names('admin.roles');

    Route::patch('roles/{id}/activate', [RoleController::class, 'activate'])
        ->name('admin.roles.activate');

    Route::patch('roles/{id}/deactivate', [RoleController::class, 'deactivate'])
        ->name('admin.roles.deactivate');

    // Permissions (controller has constructor-based middleware)
    Route::get('permissions', [PermissionController::class, 'index'])
        ->name('admin.permissions.index');

    // Activity Log (controller has constructor-based middleware)
    Route::resource('activitylogs', ActivityLogController::class)
        ->only(['index', 'show', 'destroy'])
        ->names('admin.activitylogs');

    // Offices (controller has constructor-based middleware)
    Route::resource('offices', OfficeController::class)
        ->names('admin.offices');

    Route::patch('offices/{id}/activate', [OfficeController::class, 'activate'])
        ->name('admin.offices.activate');

    Route::patch('offices/{id}/deactivate', [OfficeController::class, 'deactivate'])
        ->name('admin.offices.deactivate');

    Route::patch('offices/{id}/verify', [OfficeController::class, 'verify'])
        ->name('admin.offices.verify');

    // Subscriptions (controller has constructor-based middleware)
    Route::resource('subscriptions', SubscriptionController::class)
        ->names('admin.subscriptions');

    Route::patch('subscriptions/{id}/activate', [SubscriptionController::class, 'activate'])
        ->name('admin.subscriptions.activate');

    Route::patch('subscriptions/{id}/cancel', [SubscriptionController::class, 'cancel'])
        ->name('admin.subscriptions.cancel');

    Route::post('subscriptions/{id}/renew', [SubscriptionController::class, 'renew'])
        ->name('admin.subscriptions.renew');

    // Plans (controller has constructor-based middleware for CRUD, but not activate/deactivate)
    Route::resource('plans', PlanController::class)
        ->names('admin.plans');

    Route::patch('plans/{id}/activate', [PlanController::class, 'activate'])
        ->name('admin.plans.activate')
        ->middleware(RoutePermissions::can('plans.update'));

    Route::patch('plans/{id}/deactivate', [PlanController::class, 'deactivate'])
        ->name('admin.plans.deactivate')
        ->middleware(RoutePermissions::can('plans.update'));

    // Payments (controller has constructor-based middleware for most actions)
    Route::get('payments/pending', [PaymentController::class, 'pending'])
        ->name('admin.payments.pending');

    Route::get('payments/create', [PaymentController::class, 'create'])
        ->name('admin.payments.create');

    Route::get('payments/subscriptions/{office_id}', [PaymentController::class, 'getOfficeSubscriptions'])
        ->name('admin.payments.subscriptions')
        ->middleware(RoutePermissions::can('payments.view'));

    Route::post('payments', [PaymentController::class, 'store'])
        ->name('admin.payments.store');

    Route::get('payments/{id}/edit', [PaymentController::class, 'edit'])
        ->name('admin.payments.edit');

    Route::put('payments/{id}', [PaymentController::class, 'update'])
        ->name('admin.payments.update');

    Route::post('payments/{id}', [PaymentController::class, 'update'])
        ->name('admin.payments.update.post');

    Route::get('payments', [PaymentController::class, 'index'])
        ->name('admin.payments.index');

    Route::get('payments/{id}', [PaymentController::class, 'show'])
        ->name('admin.payments.show');

    Route::patch('payments/{id}/confirm', [PaymentController::class, 'confirm'])
        ->name('admin.payments.confirm');

    Route::patch('payments/{id}/reject', [PaymentController::class, 'reject'])
        ->name('admin.payments.reject');

    // Properties (العقارات) - PropertyController does NOT have constructor-based middleware
    Route::get('properties', [\App\Http\Controllers\Admin\PropertyController::class, 'index'])
        ->name('admin.properties.index')
        ->middleware(RoutePermissions::can('properties.view'));

    Route::get('properties/{id}', [\App\Http\Controllers\Admin\PropertyController::class, 'show'])
        ->name('admin.properties.show')
        ->middleware(RoutePermissions::can('properties.view'));

    Route::patch('properties/{id}/status', [\App\Http\Controllers\Admin\PropertyController::class, 'updateStatus'])
        ->name('admin.properties.updateStatus')
        ->middleware(RoutePermissions::can('properties.update'));

    Route::delete('properties/{id}', [\App\Http\Controllers\Admin\PropertyController::class, 'destroy'])
        ->name('admin.properties.destroy')
        ->middleware(RoutePermissions::can('properties.delete'));

    Route::post('properties/{id}/restore', [\App\Http\Controllers\Admin\PropertyController::class, 'restore'])
        ->name('admin.properties.restore')
        ->middleware(RoutePermissions::can('properties.update'));

    // Property Types (controller has constructor-based middleware)
    Route::resource('property-types', PropertyTypeController::class)
        ->names('admin.property-types');

    Route::patch('property-types/{id}/activate', [PropertyTypeController::class, 'activate'])
        ->name('admin.property-types.activate');

    Route::patch('property-types/{id}/deactivate', [PropertyTypeController::class, 'deactivate'])
        ->name('admin.property-types.deactivate');

    // Offer Types (controller has constructor-based middleware)
    Route::resource('offer-types', OfferTypeController::class)
        ->names('admin.offer-types');

    Route::patch('offer-types/{id}/activate', [OfferTypeController::class, 'activate'])
        ->name('admin.offer-types.activate');

    Route::patch('offer-types/{id}/deactivate', [OfferTypeController::class, 'deactivate'])
        ->name('admin.offer-types.deactivate');

    // Currencies (العملات)
    Route::resource('currencies', CurrencyController::class)
        ->names('admin.currencies');

    Route::patch('currencies/{id}/activate', [CurrencyController::class, 'activate'])
        ->name('admin.currencies.activate');

    Route::patch('currencies/{id}/deactivate', [CurrencyController::class, 'deactivate'])
        ->name('admin.currencies.deactivate');

    Route::patch('currencies/{id}/set-default', [CurrencyController::class, 'setDefault'])
        ->name('admin.currencies.set-default');

    // Advertisements (الإعلانات)
    Route::resource('advertisements', AdvertisementController::class)
        ->names('admin.advertisements');

    Route::patch('advertisements/{id}/activate', [AdvertisementController::class, 'activate'])
        ->name('admin.advertisements.activate');

    Route::patch('advertisements/{id}/deactivate', [AdvertisementController::class, 'deactivate'])
        ->name('admin.advertisements.deactivate');

    // Promotions (العروض الخاصة)
    Route::resource('promotions', PromotionController::class)
        ->names('admin.promotions');

    Route::patch('promotions/{id}/activate', [PromotionController::class, 'activate'])
        ->name('admin.promotions.activate');

    Route::patch('promotions/{id}/deactivate', [PromotionController::class, 'deactivate'])
        ->name('admin.promotions.deactivate');

    // Reviews (التقييمات)
    Route::resource('reviews', ReviewController::class)->only(['index', 'show'])->names('admin.reviews');
    Route::patch('reviews/{id}/approve', [ReviewController::class, 'approve'])->name('admin.reviews.approve');
    Route::patch('reviews/{id}/reject', [ReviewController::class, 'reject'])->name('admin.reviews.reject');

    // Complaints & Suggestions (الشكاوى والمقترحات)
    Route::resource('complaints', ComplaintController::class)->only(['index', 'show'])->names('admin.complaints');
    Route::patch('complaints/{id}/reply', [ComplaintController::class, 'reply'])->name('admin.complaints.reply');
    Route::patch('complaints/{id}/status', [ComplaintController::class, 'updateStatus'])->name('admin.complaints.updateStatus');

    // Conversations (المحادثات)
    Route::resource('conversations', ConversationController::class)->only(['index', 'show'])->names('admin.conversations');
    Route::post('conversations/{id}/reply', [ConversationController::class, 'reply'])->name('admin.conversations.reply');
    Route::patch('conversations/{id}/close', [ConversationController::class, 'close'])->name('admin.conversations.close');

    // N8n Settings (إعدادات الشات بوت)
    Route::get('n8n-settings', [N8nSettingsController::class, 'index'])->name('admin.n8n-settings.index');
    Route::post('n8n-settings', [N8nSettingsController::class, 'store'])->name('admin.n8n-settings.store');
    Route::post('n8n-settings/test-connection', [N8nSettingsController::class, 'testConnection'])->name('admin.n8n-settings.test-connection');
});

// روابط مصادقة لوحة التحكم (بدون حماية)
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/locale', LocaleController::class)->name('locale.set')->middleware('throttle:10,1');
