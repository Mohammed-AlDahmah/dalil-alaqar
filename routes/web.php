<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\GovernorateController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\OfficeController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PropertyTypeController;
use App\Http\Controllers\Admin\OfferTypeController;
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

    // Governorates
    Route::resource('governorates', GovernorateController::class)
        ->names('admin.governorates');

    Route::patch('governorates/{id}/activate', [GovernorateController::class, 'activate'])
        ->name('admin.governorates.activate');

    Route::patch('governorates/{id}/deactivate', [GovernorateController::class, 'deactivate'])
        ->name('admin.governorates.deactivate');

    // Get districts for a governorate (API endpoint)
    Route::get('governorates/{governorate}/districts', [GovernorateController::class, 'districts'])
        ->name('admin.governorates.districts');

    // Districts
    Route::resource('districts', DistrictController::class)
        ->names('admin.districts');

    Route::patch('districts/{id}/activate', [DistrictController::class, 'activate'])
        ->name('admin.districts.activate');
    
    Route::patch('districts/{id}/deactivate', [DistrictController::class, 'deactivate'])
        ->name('admin.districts.deactivate');
    
    // Areas
    Route::resource('areas', AreaController::class)
        ->names('admin.areas');

    Route::patch('areas/{id}/activate', [AreaController::class, 'activate'])
        ->name('admin.areas.activate');
    
    Route::patch('areas/{id}/deactivate', [AreaController::class, 'deactivate'])
        ->name('admin.areas.deactivate');
    
    // Users
    Route::resource('users', UserController::class)
        ->names('admin.users');

    Route::patch('users/{id}/activate', [UserController::class, 'activate'])
        ->name('admin.users.activate');
    
    Route::patch('users/{id}/deactivate', [UserController::class, 'deactivate'])
        ->name('admin.users.deactivate');
    
    // Roles
    Route::resource('roles', RoleController::class)
        ->names('admin.roles');

    Route::patch('roles/{id}/activate', [RoleController::class, 'activate'])
        ->name('admin.roles.activate');
    
    Route::patch('roles/{id}/deactivate', [RoleController::class, 'deactivate'])
        ->name('admin.roles.deactivate');
    
    // Permissions
    Route::get('permissions', [PermissionController::class, 'index'])
        ->name('admin.permissions.index');

    // Activity Log
    Route::resource('activitylogs', ActivityLogController::class)
        ->only(['index', 'show' , 'destroy'])
        ->names('admin.activitylogs');

    // Offices
    Route::resource('offices', OfficeController::class)
        ->names('admin.offices');

    Route::patch('offices/{id}/activate', [OfficeController::class, 'activate'])
        ->name('admin.offices.activate');
    
    Route::patch('offices/{id}/deactivate', [OfficeController::class, 'deactivate'])
        ->name('admin.offices.deactivate');
    
    Route::patch('offices/{id}/verify', [OfficeController::class, 'verify'])
        ->name('admin.offices.verify');

    // Subscriptions
    Route::resource('subscriptions', SubscriptionController::class)
        ->names('admin.subscriptions');

    Route::patch('subscriptions/{id}/activate', [SubscriptionController::class, 'activate'])
        ->name('admin.subscriptions.activate');
    
    Route::patch('subscriptions/{id}/cancel', [SubscriptionController::class, 'cancel'])
        ->name('admin.subscriptions.cancel');
    
    Route::post('subscriptions/{id}/renew', [SubscriptionController::class, 'renew'])
        ->name('admin.subscriptions.renew');

    // Plans
    Route::resource('plans', PlanController::class)
        ->names('admin.plans');

    Route::patch('plans/{id}/activate', [PlanController::class, 'activate'])
        ->name('admin.plans.activate');
    
    Route::patch('plans/{id}/deactivate', [PlanController::class, 'deactivate'])
        ->name('admin.plans.deactivate');

    // Payments
    Route::get('payments/pending', [PaymentController::class, 'pending'])
        ->name('admin.payments.pending');
    
    Route::get('payments/create', [PaymentController::class, 'create'])
        ->name('admin.payments.create');
    
    Route::get('payments/subscriptions/{office_id}', [PaymentController::class, 'getOfficeSubscriptions'])
        ->name('admin.payments.subscriptions');
    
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

    // Properties (العقارات) - عرض فقط للإدارة
    Route::get('properties', [\App\Http\Controllers\Admin\PropertyController::class, 'index'])
        ->name('admin.properties.index');
    
    Route::get('properties/{id}', [\App\Http\Controllers\Admin\PropertyController::class, 'show'])
        ->name('admin.properties.show');
    
    Route::patch('properties/{id}/status', [\App\Http\Controllers\Admin\PropertyController::class, 'updateStatus'])
        ->name('admin.properties.updateStatus');
    
    Route::delete('properties/{id}', [\App\Http\Controllers\Admin\PropertyController::class, 'destroy'])
        ->name('admin.properties.destroy');
    
    Route::post('properties/{id}/restore', [\App\Http\Controllers\Admin\PropertyController::class, 'restore'])
        ->name('admin.properties.restore');

    // Property Types (أنواع العقارات)
    Route::resource('property-types', PropertyTypeController::class)
        ->names('admin.property-types');

    Route::patch('property-types/{id}/activate', [PropertyTypeController::class, 'activate'])
        ->name('admin.property-types.activate');
    
    Route::patch('property-types/{id}/deactivate', [PropertyTypeController::class, 'deactivate'])
        ->name('admin.property-types.deactivate');

    // Offer Types (أنواع العروض)
    Route::resource('offer-types', OfferTypeController::class)
        ->names('admin.offer-types');

    Route::patch('offer-types/{id}/activate', [OfferTypeController::class, 'activate'])
        ->name('admin.offer-types.activate');
    
    Route::patch('offer-types/{id}/deactivate', [OfferTypeController::class, 'deactivate'])
        ->name('admin.offer-types.deactivate');
});

// روابط مصادقة لوحة التحكم (بدون حماية)
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/locale', LocaleController::class)->name('locale.set')->middleware('throttle:10,1');
