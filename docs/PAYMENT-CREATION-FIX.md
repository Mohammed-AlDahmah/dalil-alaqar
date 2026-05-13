# إصلاح ميزة إضافة المدفوعات
## Payment Creation Feature Fix

## المشكلة الأصلية
عند محاولة إضافة مدفوعة جديدة واختيار مكتب، كانت تظهر رسالة "لا توجد اشتراكات معلقة لهذا المكتب" رغم وجود اشتراكات معلقة في قاعدة البيانات.

## السبب
1. كان الـ controller يحاول إرجاع JSON من نفس method الـ `create()` مما تسبب في تعارض مع Inertia.js
2. الـ Ziggy routes لم تكن محدثة بعد إضافة الـ route الجديد

## الحل المطبق

### 1. Backend Changes (PaymentController.php)

#### قبل:
```php
public function create(Request $request)
{
    // كان يحاول معالجة AJAX requests في نفس الـ method
    if ($request->ajax() || $request->wantsJson()) {
        // إرجاع JSON
    }
    
    return Inertia::render(...);
}
```

#### بعد:
```php
// Method منفصل لعرض الصفحة
public function create(Request $request)
{
    $offices = \App\Models\Office::select('id', 'name')->orderBy('name')->get();

    return Inertia::render('Admin/Payment/Create', [
        'offices' => $offices,
        'payment_methods' => [
            ['value' => 'cash', 'label' => 'نقدي'],
            ['value' => 'bank_transfer', 'label' => 'تحويل بنكي'],
        ],
    ]);
}

// Method منفصل للـ API
public function getOfficeSubscriptions($office_id)
{
    $subscriptions = \App\Models\Subscription::with('plan')
        ->where('office_id', $office_id)
        ->where('status', 'pending')
        ->get()
        ->map(function ($subscription) {
            return [
                'id' => $subscription->id,
                'plan_name' => $subscription->plan->name,
                'billing_period' => $subscription->billing_period,
                'amount' => $subscription->plan->getPriceForPeriod($subscription->billing_period),
                'start_date' => $subscription->start_date->format('Y-m-d'),
                'end_date' => $subscription->end_date->format('Y-m-d'),
            ];
        });

    return response()->json([
        'subscriptions' => $subscriptions
    ]);
}
```

### 2. Frontend Changes (PaymentForm.vue)

#### قبل:
```javascript
const response = await axios.get(route('admin.payments.create'), {
  params: { office_id: form.office_id },
  headers: {
    'X-Requested-With': 'XMLHttpRequest',
    'Accept': 'application/json',
  }
})
```

#### بعد:
```javascript
const response = await axios.get(route('admin.payments.subscriptions', form.office_id))
```

### 3. Routes (web.php)

تم التأكد من وجود الـ route:
```php
Route::get('payments/subscriptions/{office_id}', [PaymentController::class, 'getOfficeSubscriptions'])
    ->name('admin.payments.subscriptions');
```

### 4. Ziggy Routes

تم تحديث الـ Ziggy routes:
```bash
php artisan ziggy:generate
```

## الخطوات المطبقة

1. ✅ فصل الـ API endpoint عن الـ page rendering
2. ✅ تحديث الـ PaymentForm.vue لاستخدام الـ route الصحيح
3. ✅ إزالة الـ `subscriptions` prop من Create.vue
4. ✅ إضافة logging للـ debugging
5. ✅ تحديث الـ Ziggy routes
6. ✅ بناء الـ assets

## البيانات المتاحة للاختبار

### المكاتب التي لديها اشتراكات معلقة:

1. **مكب العاصمة** (office_id: 9)
   - Subscription ID: 10
   - Plan: Basic
   - Billing Period: monthly
   - Amount: 10,000 ريال
   - Status: pending

2. **العقارات الذهبية** (office_id: 1)
   - Subscription ID: 11
   - Plan: Professional
   - Billing Period: monthly
   - Status: pending

## كيفية الاختبار

1. سجل الدخول كـ admin: `admin@aqar.com` / `password`
2. اذهب إلى صفحة المدفوعات
3. اضغط على زر "إضافة مدفوعة"
4. اختر "مكب العاصمة" من قائمة المكاتب
5. يجب أن تظهر بطاقة الاشتراك المعلق (Basic - monthly - 10,000 ريال)
6. افتح Console في المتصفح لرؤية الـ logs:
   - `Loading subscriptions for office_id: 9`
   - `Request URL: /payments/subscriptions/9`
   - `Response: {subscriptions: [...]}`
   - `Available subscriptions: [...]`

## الملفات المعدلة

1. `app/Http/Controllers/Admin/PaymentController.php`
2. `resources/js/components/admin/payment/PaymentForm.vue`
3. `resources/js/Pages/Admin/Payment/Create.vue`
4. `routes/web.php` (تم التحقق فقط)

## ملاحظات مهمة

- الـ route `admin.payments.subscriptions` يجب أن يكون متاحاً في JavaScript عبر Ziggy
- إذا لم تظهر الاشتراكات، تحقق من:
  1. Console في المتصفح للأخطاء
  2. Network tab لرؤية الـ request/response
  3. Laravel logs في `storage/logs/laravel.log`

## الخطوات التالية

بعد التأكد من أن تحميل الاشتراكات يعمل:
1. اختبار إضافة مدفوعة كاملة
2. اختبار رفع صورة الإيصال
3. اختبار تأكيد المدفوعة
4. اختبار رفض المدفوعة
