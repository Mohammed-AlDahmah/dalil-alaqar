# أمان المصادقة - ملاحظات مهمة جداً

**⚠️ تحذير:** يجب قراءة هذا الملف قبل تنفيذ المرحلة 9 و 11

---

## 🔐 المشكلة:

عندنا جدول `users` واحد يحتوي على:
- مستخدمي الإدارة (`user_type = 'admin'`)
- مستخدمي المكاتب (`user_type = 'office_owner'` أو `'office_employee'`)

**⚠️ بدون حماية صحيحة:**
- مستخدم إدارة يمكنه الدخول من تطبيق المكاتب ❌
- مستخدم مكتب يمكنه الدخول من لوحة الإدارة ❌

**هذا خطأ أمني خطير!** 🚨

---

## ✅ الحل:

### 1️⃣ استخدام Guards مختلفة

#### config/auth.php:
```php
'guards' => [
    // للإدارة (Web - Session)
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    
    // للمكاتب (API - Token)
    'office' => [
        'driver' => 'sanctum',
        'provider' => 'users',
    ],
],
```

---

### 2️⃣ Middleware للتحقق من نوع المستخدم

#### app/Http/Middleware/CheckAdminUser.php:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdminUser
{
    /**
     * التحقق من أن المستخدم من نوع إدارة فقط
     */
    public function handle(Request $request, Closure $next)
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
```

#### app/Http/Middleware/CheckOfficeUser.php:
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckOfficeUser
{
    /**
     * التحقق من أن المستخدم من نوع مكتب فقط
     */
    public function handle(Request $request, Closure $next)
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
        
        // التحقق من أن المكتب نشط
        if ($user->office && $user->office->status !== 'active') {
            return response()->json([
                'message' => 'المكتب معطل. يرجى التواصل مع الإدارة'
            ], 403);
        }
        
        // التحقق من أن المكتب لديه اشتراك نشط
        if ($user->office && !$user->office->hasActiveSubscription()) {
            return response()->json([
                'message' => 'اشتراك المكتب منتهي. يرجى تجديد الاشتراك'
            ], 403);
        }
        
        return $next($request);
    }
}
```

---

### 3️⃣ تسجيل الـ Middleware

#### bootstrap/app.php (Laravel 11):
```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // تسجيل Middleware aliases
        $middleware->alias([
            'check.admin.user' => \App\Http\Middleware\CheckAdminUser::class,
            'check.office.user' => \App\Http\Middleware\CheckOfficeUser::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

---

### 4️⃣ تطبيق الحماية في Routes

#### routes/web.php (لوحة الإدارة):
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;

Route::prefix('admin')->name('admin.')->group(function () {
    
    // صفحة تسجيل الدخول (بدون مصادقة)
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Routes محمية (تحتاج مصادقة + تحقق من نوع المستخدم)
    Route::middleware(['auth', 'check.admin.user'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // باقي routes لوحة التحكم...
    });
});
```

#### routes/api.php (تطبيق المكاتب):
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Office\AuthController;
use App\Http\Controllers\Api\Office\PropertyController;

Route::prefix('office')->name('office.')->group(function () {
    
    // تسجيل الدخول (بدون مصادقة)
    Route::post('/login', [AuthController::class, 'login']);
    
    // Routes محمية (تحتاج مصادقة + تحقق من نوع المستخدم)
    Route::middleware(['auth:sanctum', 'check.office.user'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        
        // إدارة العقارات
        Route::apiResource('properties', PropertyController::class);
        
        // باقي API endpoints...
    });
});
```

---

### 5️⃣ تطبيق الحماية في Controllers

#### app/Http/Controllers/Admin/AuthController.php:
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AuthController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLoginForm()
    {
        return Inertia::render('Auth/Login');
    }
    
    /**
     * تسجيل الدخول
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        // محاولة تسجيل الدخول
        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'بيانات الدخول غير صحيحة'
            ]);
        }
        
        $user = Auth::user();
        
        // ✅ التحقق 1: المستخدم من نوع إدارة فقط
        if ($user->user_type !== 'admin') {
            Auth::logout();
            return back()->withErrors([
                'email' => 'غير مصرح لك بالدخول إلى لوحة التحكم الإدارية'
            ]);
        }
        
        // ✅ التحقق 2: الحساب نشط
        if (!$user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'حسابك معطل. يرجى التواصل مع الإدارة'
            ]);
        }
        
        // تحديث آخر تسجيل دخول
        $user->update(['last_login_at' => now()]);
        
        // إعادة توليد الـ session (لمنع session fixation)
        $request->session()->regenerate();
        
        return redirect()->route('admin.dashboard');
    }
    
    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}
```

#### app/Http/Controllers/Api/Office/AuthController.php:
```php
<?php

namespace App\Http\Controllers\Api\Office;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * تسجيل الدخول
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        // ✅ التحقق 1: المستخدم موجود وكلمة المرور صحيحة
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'بيانات الدخول غير صحيحة'
            ], 401);
        }
        
        // ✅ التحقق 2: المستخدم من نوع مكتب فقط
        if (!in_array($user->user_type, ['office_owner', 'office_employee'])) {
            return response()->json([
                'message' => 'غير مصرح لك بالدخول من هنا'
            ], 403);
        }
        
        // ✅ التحقق 3: الحساب نشط
        if (!$user->is_active) {
            return response()->json([
                'message' => 'حسابك معطل. يرجى التواصل مع الإدارة'
            ], 403);
        }
        
        // ✅ التحقق 4: المكتب نشط
        if ($user->office && $user->office->status !== 'active') {
            return response()->json([
                'message' => 'المكتب معطل. يرجى التواصل مع الإدارة'
            ], 403);
        }
        
        // ✅ التحقق 5: المكتب لديه اشتراك نشط
        if ($user->office && !$user->office->hasActiveSubscription()) {
            return response()->json([
                'message' => 'اشتراك المكتب منتهي. يرجى تجديد الاشتراك'
            ], 403);
        }
        
        // تحديث آخر تسجيل دخول
        $user->update(['last_login_at' => now()]);
        
        // إنشاء Token
        $token = $user->createToken('office-app')->plainTextToken;
        
        return response()->json([
            'token' => $token,
            'user' => $user->load('office'),
            'office' => $user->office
        ]);
    }
    
    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        // حذف Token الحالي
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }
    
    /**
     * معلومات المستخدم الحالي
     */
    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load('office'),
            'office' => $request->user()->office
        ]);
    }
}
```

---

## 📊 ملخص الحماية:

| الطبقة | الإدارة (Web) | المكاتب (API) |
|--------|--------------|---------------|
| **المصادقة** | Session (`auth` guard) | Sanctum Token (`auth:sanctum`) |
| **التحقق من النوع** | `user_type = 'admin'` | `user_type IN ('office_owner', 'office_employee')` |
| **Middleware** | `check.admin.user` | `check.office.user` |
| **Routes** | `/admin/*` | `/api/office/*` |
| **Controller** | `Admin\AuthController` | `Api\Office\AuthController` |

---

## ✅ Checklist قبل التنفيذ:

### المرحلة 9 (لوحة الإدارة):
- [ ] إنشاء `CheckAdminUser` Middleware
- [ ] تسجيل Middleware في `bootstrap/app.php`
- [ ] تطبيق Middleware في `routes/web.php`
- [ ] التحقق من `user_type` في `AuthController::login()`
- [ ] اختبار: مستخدم مكتب لا يستطيع الدخول

### المرحلة 11 (API للمكاتب):
- [ ] إنشاء `CheckOfficeUser` Middleware
- [ ] تسجيل Middleware في `bootstrap/app.php`
- [ ] تطبيق Middleware في `routes/api.php`
- [ ] التحقق من `user_type` في `AuthController::login()`
- [ ] التحقق من الاشتراك النشط
- [ ] اختبار: مستخدم إدارة لا يستطيع الدخول

---

## 🧪 اختبارات مهمة:

### 1. اختبار فصل الصلاحيات:
```bash
# محاولة دخول مستخدم إدارة من API
POST /api/office/login
{
  "email": "admin@example.com",
  "password": "password"
}
# النتيجة المتوقعة: 403 Forbidden

# محاولة دخول مستخدم مكتب من Web
POST /admin/login
{
  "email": "office@example.com",
  "password": "password"
}
# النتيجة المتوقعة: خطأ "غير مصرح"
```

### 2. اختبار الحساب المعطل:
```bash
# محاولة دخول حساب معطل
POST /api/office/login
{
  "email": "disabled@example.com",
  "password": "password"
}
# النتيجة المتوقعة: 403 "حسابك معطل"
```

### 3. اختبار الاشتراك المنتهي:
```bash
# محاولة دخول مكتب بدون اشتراك نشط
POST /api/office/login
{
  "email": "expired@example.com",
  "password": "password"
}
# النتيجة المتوقعة: 403 "اشتراك المكتب منتهي"
```

---

## ⚠️ تحذيرات مهمة:

1. **لا تنسى** تطبيق Middleware في جميع Routes المحمية
2. **لا تعتمد** على Frontend فقط للحماية - يجب الحماية في Backend
3. **تأكد** من التحقق من `user_type` في كل من:
   - Login Controller
   - Middleware
   - Routes
4. **اختبر** جميع السيناريوهات قبل النشر

---

## 📚 ملفات ذات صلة:

- `docs/PROJECT-OVERVIEW.md` - نظرة عامة على المشروع
- `docs/tasks.md` - خطة التنفيذ
- `app/Models/User.php` - Model المستخدم
- `config/auth.php` - إعدادات المصادقة

---

**✅ يجب قراءة هذا الملف قبل تنفيذ المرحلة 9 و 11!**

**تاريخ الإنشاء:** 7 مايو 2026
