# المرحلة 7: نظام الاشتراكات المخصص ✅

**تاريخ الإكمال:** 7 مايو 2026

---

## ✅ ما تم إنجازه

### 1. جدول الباقات (plans)
**الملف:** `database/migrations/2026_05_07_082947_create_plans_table.php`

**الحقول:**
- `id` - المعرف الفريد
- `name` - اسم الباقة (عربي)
- `slug` - معرف الباقة (unique)
- `description` - وصف الباقة
- **الأسعار (بالريال اليمني):**
  - `price_monthly` - السعر الشهري
  - `price_quarterly` - السعر الربع سنوي
  - `price_semi_annual` - السعر النصف سنوي
  - `price_annual` - السعر السنوي
- **الحدود:**
  - `max_properties` - الحد الأقصى للعقارات (0 = غير محدود)
  - `max_employees` - الحد الأقصى للموظفين (0 = غير محدود)
  - `trial_days` - عدد أيام التجربة المجانية
- `features` (JSON) - مميزات الباقة
- `priority_level` - مستوى الأولوية في البحث (1-10)
- `is_active` - الباقة نشطة
- `is_visible` - ظاهرة للمكاتب
- `created_by`, `updated_by` - التتبع
- `created_at`, `updated_at`, `deleted_at`

**الباقات المُنشأة:**
1. **مجاني** - 5 عقارات، موظف واحد، أولوية 1
2. **أساسي** - 50 عقار، 3 موظفين، 7 أيام تجربة، أولوية 3
3. **احترافي** - 200 عقار، 10 موظفين، 14 يوم تجربة، أولوية 7
4. **مؤسسات** - غير محدود، 30 يوم تجربة، أولوية 10

---

### 2. جدول الاشتراكات (subscriptions)
**الملف:** `database/migrations/2026_05_07_083036_create_subscriptions_table.php`

**الحقول:**
- `id` - المعرف الفريد
- `office_id` (FK) - المكتب
- `plan_id` (FK) - الباقة
- `billing_period` (ENUM) - فترة الدفع:
  - `trial` - تجريبي
  - `monthly` - شهري
  - `quarterly` - ربع سنوي
  - `semi_annual` - نصف سنوي
  - `annual` - سنوي
- `start_date` - تاريخ البداية
- `end_date` - تاريخ الانتهاء
- `trial_ends_at` - تاريخ انتهاء الفترة التجريبية
- `status` (ENUM) - الحالة:
  - `pending` - معلق (قبل تأكيد الدفع)
  - `active` - نشط
  - `expired` - منتهي
  - `cancelled` - ملغي
- `notes` - ملاحظات إدارية
- `created_by`, `updated_by`, `cancelled_by` - التتبع
- `cancelled_at` - تاريخ الإلغاء
- `created_at`, `updated_at`, `deleted_at`

**Indexes:**
- `(office_id, status)` - للبحث السريع
- `end_date` - للتحقق من الاشتراكات المنتهية

---

### 3. جدول المدفوعات (payments)
**الملف:** `database/migrations/2026_05_07_083208_create_payments_table.php`

**الحقول:**
- `id` - المعرف الفريد
- `office_id` (FK) - المكتب
- `subscription_id` (FK, nullable) - الاشتراك (nullable للدفعة الأولى)
- `plan_id` (FK) - الباقة
- `billing_period` (ENUM) - نفس قيم subscriptions
- `amount` - المبلغ المدفوع
- `payment_method` (ENUM):
  - `cash` - نقدي
  - `bank_transfer` - تحويل بنكي
- `payment_proof` - صورة إيصال الدفع
- `payment_date` - تاريخ الدفع الفعلي
- `payment_status` (ENUM):
  - `pending` - معلق
  - `confirmed` - مؤكد
  - `rejected` - مرفوض
- `confirmed_by` (FK) - المسؤول الذي أكد/رفض
- `confirmed_at` - تاريخ التأكيد/الرفض
- `rejection_reason` - سبب الرفض
- `created_by`, `updated_by` - التتبع
- `created_at`, `updated_at`

**Indexes:**
- `(office_id, payment_status)` - للبحث السريع
- `payment_status` - للدفعات المعلقة
- `payment_date` - للتقارير

---

### 4. Models

#### Plan Model
**الملف:** `app/Models/Plan.php`

**العلاقات:**
- `hasMany(Subscription)` - الاشتراكات
- `hasMany(Payment)` - المدفوعات

**Scopes:**
- `active()` - الباقات النشطة
- `visible()` - الباقات الظاهرة

**Helper Methods:**
- `getPriceForPeriod($period)` - الحصول على السعر حسب الفترة
- `isUnlimitedProperties()` - هل العقارات غير محدودة
- `isUnlimitedEmployees()` - هل الموظفين غير محدودين
- `hasTrial()` - هل يوجد فترة تجريبية

---

#### Subscription Model
**الملف:** `app/Models/Subscription.php`

**العلاقات:**
- `belongsTo(Office)` - المكتب
- `belongsTo(Plan)` - الباقة
- `hasMany(Payment)` - المدفوعات
- `belongsTo(User, 'cancelled_by')` - من ألغى

**Scopes:**
- `active()` - الاشتراكات النشطة
- `expired()` - المنتهية
- `pending()` - المعلقة
- `expiringSoon($days)` - القريبة من الانتهاء

**Helper Methods:**
- `isActive()` - هل نشط
- `isExpired()` - هل منتهي
- `isPending()` - هل معلق
- `isCancelled()` - هل ملغي
- `isOnTrial()` - هل في فترة تجريبية
- `daysRemaining()` - الأيام المتبقية
- `isExpiringSoon($days)` - هل قريب من الانتهاء

---

#### Payment Model
**الملف:** `app/Models/Payment.php`

**العلاقات:**
- `belongsTo(Office)` - المكتب
- `belongsTo(Subscription)` - الاشتراك
- `belongsTo(Plan)` - الباقة
- `belongsTo(User, 'confirmed_by')` - من أكد/رفض

**Scopes:**
- `pending()` - المعلقة
- `confirmed()` - المؤكدة
- `rejected()` - المرفوضة

**Helper Methods:**
- `isPending()` - هل معلقة
- `isConfirmed()` - هل مؤكدة
- `isRejected()` - هل مرفوضة

**Media Collections:**
- `payment_proof` - صورة إيصال الدفع (JPEG, PNG, PDF)

---

#### تحديث Office Model
**الملف:** `app/Models/Office.php`

**العلاقات الجديدة:**
- `hasOne(Subscription)->active()` - الاشتراك النشط
- `hasMany(Subscription)` - كل الاشتراكات
- `hasMany(Payment)` - المدفوعات

**Helper Methods المحدثة:**
- `hasActiveSubscription()` - هل يوجد اشتراك نشط
- `canAddProperty()` - هل يمكن إضافة عقار (بناءً على حد الباقة)
- `canAddEmployee()` - هل يمكن إضافة موظف (بناءً على حد الباقة)

---

### 5. Services

#### SubscriptionService
**الملف:** `app/Services/SubscriptionService.php`

**Methods:**
- `create()` - إنشاء اشتراك جديد
- `renew()` - تجديد اشتراك
- `activate()` - تفعيل اشتراك (بعد تأكيد الدفع)
- `cancel()` - إلغاء اشتراك
- `calculateEndDate()` - حساب تاريخ الانتهاء
- `checkExpiredSubscriptions()` - التحقق من المنتهية
- `getExpiringSoon()` - الحصول على القريبة من الانتهاء

**الميزات:**
- إلغاء الاشتراكات النشطة الأخرى تلقائياً عند التفعيل
- تحديث معلومات المكتب تلقائياً
- استخدام Transactions للأمان

---

#### PaymentService
**الملف:** `app/Services/PaymentService.php`

**Methods:**
- `create()` - إنشاء دفعة جديدة
- `confirm()` - تأكيد دفعة وتفعيل الاشتراك
- `reject()` - رفض دفعة
- `getPendingPayments()` - الحصول على الدفعات المعلقة
- `calculateAmount()` - حساب المبلغ المطلوب

**الميزات:**
- إنشاء اشتراك تلقائياً عند تأكيد الدفعة الأولى
- ربط الدفعة بالاشتراك تلقائياً
- استخدام Transactions للأمان

---

### 6. Command للاشتراكات المنتهية
**الملف:** `app/Console/Commands/CheckExpiredSubscriptions.php`

**الأمر:** `php artisan subscriptions:check-expired`

**الوظيفة:**
- التحقق من الاشتراكات المنتهية وتحديث حالتها
- عرض الاشتراكات القريبة من الانتهاء (خلال 7 أيام)

**الجدولة:** يمكن جدولته يومياً في `app/Console/Kernel.php`:
```php
$schedule->command('subscriptions:check-expired')->daily();
```

---

## 📊 الإحصائيات

- **3 جداول** تم إنشاؤها
- **4 Models** تم إنشاؤها/تحديثها
- **2 Services** تم إنشاؤها
- **1 Command** تم إنشاؤه
- **4 باقات** تم إنشاؤها في قاعدة البيانات

---

## 🔄 سير العمل (Workflow)

### 1. إنشاء اشتراك جديد:
```
المكتب يطلب اشتراك
  ↓
الإدارة تنشئ دفعة (pending)
  ↓
المكتب يرفع إيصال الدفع
  ↓
الإدارة تراجع وتؤكد الدفعة
  ↓
يتم إنشاء الاشتراك تلقائياً وتفعيله
  ↓
تحديث معلومات المكتب
```

### 2. تجديد اشتراك:
```
الاشتراك قريب من الانتهاء
  ↓
الإدارة تنشئ دفعة تجديد
  ↓
المكتب يرفع إيصال الدفع
  ↓
الإدارة تؤكد الدفعة
  ↓
يتم إنشاء اشتراك جديد وإلغاء القديم
```

### 3. التحقق اليومي:
```
Command يعمل يومياً
  ↓
يحدث الاشتراكات المنتهية
  ↓
يعرض تنبيهات للقريبة من الانتهاء
```

---

## ✅ الخطوة التالية

**المرحلة 8:** جدول الدفعات (تم دمجه في المرحلة 7)

**المرحلة 8.5:** جدول العقارات (properties)

---

**ملاحظة:** نظام الاشتراكات جاهز بالكامل ويعمل بشكل مستقل عن أي مكتبة خارجية.
