# المرحلة 7: نظام الاشتراكات المخصص ✅

## 🚀 البدء السريع

### 1. التحقق من الباقات المتاحة:
```bash
php artisan tinker --execute="App\Models\Plan::all(['name', 'price_monthly'])->each(fn(\$p) => print_r(\$p->toArray()));"
```

### 2. التحقق من الاشتراكات المنتهية:
```bash
php artisan subscriptions:check-expired
```

---

## 📚 استخدام Services

### SubscriptionService

#### إنشاء اشتراك جديد:
```php
use App\Services\SubscriptionService;
use App\Models\Office;
use App\Models\Plan;

$subscriptionService = app(SubscriptionService::class);

$office = Office::find(1);
$plan = Plan::where('slug', 'basic')->first();

$subscription = $subscriptionService->create(
    office: $office,
    plan: $plan,
    billingPeriod: 'monthly',
    createdBy: auth()->id()
);
```

#### تفعيل اشتراك (بعد تأكيد الدفع):
```php
$subscriptionService->activate($subscription, auth()->id());
```

#### تجديد اشتراك:
```php
$newSubscription = $subscriptionService->renew(
    subscription: $subscription,
    billingPeriod: 'annual', // يمكن تغيير الفترة
    createdBy: auth()->id()
);
```

#### إلغاء اشتراك:
```php
$subscriptionService->cancel(
    subscription: $subscription,
    reason: 'طلب المكتب',
    cancelledBy: auth()->id()
);
```

---

### PaymentService

#### إنشاء دفعة جديدة:
```php
use App\Services\PaymentService;

$paymentService = app(PaymentService::class);

$payment = $paymentService->create(
    office: $office,
    plan: $plan,
    billingPeriod: 'monthly',
    amount: $plan->price_monthly,
    paymentMethod: 'bank_transfer',
    paymentProof: 'path/to/receipt.jpg',
    paymentDate: now(),
    createdBy: auth()->id()
);
```

#### تأكيد دفعة (وتفعيل الاشتراك تلقائياً):
```php
$paymentService->confirm($payment, auth()->id());
```

#### رفض دفعة:
```php
$paymentService->reject(
    payment: $payment,
    reason: 'الإيصال غير واضح',
    rejectedBy: auth()->id()
);
```

#### الحصول على الدفعات المعلقة:
```php
$pendingPayments = $paymentService->getPendingPayments();
```

---

## 🔍 استخدام Models

### Plan Model

```php
// الحصول على الباقات النشطة
$activePlans = Plan::active()->visible()->get();

// الحصول على سعر باقة حسب الفترة
$plan = Plan::find(1);
$monthlyPrice = $plan->getPriceForPeriod('monthly');
$annualPrice = $plan->getPriceForPeriod('annual');

// التحقق من الحدود
if ($plan->isUnlimitedProperties()) {
    echo 'عقارات غير محدودة';
}
```

### Subscription Model

```php
// الحصول على الاشتراكات النشطة
$activeSubscriptions = Subscription::active()->get();

// الحصول على الاشتراكات القريبة من الانتهاء
$expiringSoon = Subscription::expiringSoon(7)->get();

// التحقق من حالة اشتراك
$subscription = Subscription::find(1);

if ($subscription->isActive()) {
    echo 'الاشتراك نشط';
}

if ($subscription->isExpiringSoon(7)) {
    echo "باقي {$subscription->daysRemaining()} يوم";
}
```

### Payment Model

```php
// الحصول على الدفعات المعلقة
$pendingPayments = Payment::pending()->get();

// الحصول على الدفعات المؤكدة
$confirmedPayments = Payment::confirmed()->get();

// التحقق من حالة دفعة
$payment = Payment::find(1);

if ($payment->isPending()) {
    echo 'في انتظار المراجعة';
}
```

### Office Model (محدث)

```php
$office = Office::find(1);

// التحقق من الاشتراك النشط
if ($office->hasActiveSubscription()) {
    echo 'المكتب لديه اشتراك نشط';
}

// التحقق من إمكانية إضافة عقار
if ($office->canAddProperty()) {
    // إضافة عقار جديد
} else {
    echo 'تم الوصول للحد الأقصى من العقارات';
}

// التحقق من إمكانية إضافة موظف
if ($office->canAddEmployee()) {
    // إضافة موظف جديد
} else {
    echo 'تم الوصول للحد الأقصى من الموظفين';
}

// الحصول على الاشتراك النشط
$activeSubscription = $office->subscription;

// الحصول على كل الاشتراكات
$allSubscriptions = $office->subscriptions;

// الحصول على كل المدفوعات
$allPayments = $office->payments;
```

---

## 🎯 أمثلة عملية

### مثال 1: سير عمل اشتراك كامل

```php
use App\Services\{SubscriptionService, PaymentService};
use App\Models\{Office, Plan};

// 1. المكتب يختار باقة
$office = Office::find(1);
$plan = Plan::where('slug', 'pro')->first();

// 2. إنشاء دفعة
$paymentService = app(PaymentService::class);
$payment = $paymentService->create(
    office: $office,
    plan: $plan,
    billingPeriod: 'annual',
    amount: $plan->price_annual,
    paymentMethod: 'bank_transfer',
    createdBy: auth()->id()
);

// 3. المكتب يرفع إيصال الدفع (عبر الواجهة)
// يتم رفع الصورة باستخدام Media Library

// 4. الإدارة تراجع وتؤكد
$paymentService->confirm($payment, auth()->id());

// ✅ الآن:
// - تم إنشاء الاشتراك تلقائياً
// - تم تفعيل الاشتراك
// - تم تحديث معلومات المكتب
// - تم ربط الدفعة بالاشتراك
```

### مثال 2: التحقق من الاشتراكات المنتهية يومياً

```php
// في app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    // كل يوم الساعة 1 صباحاً
    $schedule->command('subscriptions:check-expired')->dailyAt('01:00');
}
```

### مثال 3: إرسال تنبيهات للاشتراكات القريبة من الانتهاء

```php
use App\Services\SubscriptionService;
use Illuminate\Support\Facades\Notification;

$subscriptionService = app(SubscriptionService::class);
$expiringSoon = $subscriptionService->getExpiringSoon(7);

foreach ($expiringSoon as $subscription) {
    $office = $subscription->office;
    $daysRemaining = $subscription->daysRemaining();
    
    // إرسال إشعار للمكتب
    // Notification::send($office->users, new SubscriptionExpiring($subscription));
    
    echo "{$office->name}: باقي {$daysRemaining} يوم\n";
}
```

---

## 📊 قاعدة البيانات

### الباقات المتاحة:

| ID | الاسم | السعر الشهري | العقارات | الموظفين | الأولوية |
|----|-------|--------------|----------|----------|----------|
| 1 | مجاني | 0 | 5 | 1 | 1 |
| 2 | أساسي | 50,000 | 50 | 3 | 3 |
| 3 | احترافي | 150,000 | 200 | 10 | 7 |
| 4 | مؤسسات | 500,000 | غير محدود | غير محدود | 10 |

### فترات الدفع المتاحة:

- `trial` - تجريبي (7 أيام)
- `monthly` - شهري
- `quarterly` - ربع سنوي (خصم 10%)
- `semi_annual` - نصف سنوي (خصم 15%)
- `annual` - سنوي (خصم 20%)

### حالات الاشتراك:

- `pending` - معلق (في انتظار تأكيد الدفع)
- `active` - نشط
- `expired` - منتهي
- `cancelled` - ملغي

### حالات الدفع:

- `pending` - معلق (في انتظار المراجعة)
- `confirmed` - مؤكد
- `rejected` - مرفوض

---

## 🔐 الأمان

- ✅ استخدام **Transactions** في جميع العمليات الحساسة
- ✅ **Foreign Key Constraints** لضمان سلامة البيانات
- ✅ **Soft Deletes** للحفاظ على السجلات
- ✅ **Activity Log** لتتبع جميع التغييرات
- ✅ **created_by/updated_by** لمعرفة من قام بالعملية

---

## 📝 ملاحظات

1. **اشتراك واحد نشط فقط:** عند تفعيل اشتراك جديد، يتم إلغاء الاشتراكات النشطة الأخرى تلقائياً
2. **الدفعة الأولى:** subscription_id يكون null، ويتم ربطه تلقائياً عند التأكيد
3. **تحديث المكتب:** عند تفعيل اشتراك، يتم تحديث معلومات المكتب تلقائياً
4. **الفترة التجريبية:** تُحسب من تاريخ إنشاء الاشتراك (trial_days من الباقة)

---

## 🎯 الخطوة التالية

**المرحلة 8.5:** إنشاء جدول العقارات (properties)

---

**✅ نظام الاشتراكات جاهز للاستخدام!**
