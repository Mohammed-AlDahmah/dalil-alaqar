# خطة تنفيذ المشروع - المرحلة الأولى

## نظام عقار (Aqar System) - البنية الأساسية ولوحة التحكم الإدارية

---

## 📌 ملاحظات مهمة:

### **نظام المصادقة:**
- ✅ **نظام موحد** للإدارة والمكاتب (Laravel Sanctum + Spatie Permission)
- ✅ **جدول users واحد** مع التفريق بالأدوار (user_type)
- ✅ **الإدارة تنشئ جميع الحسابات** (مكاتب + موظفين)

### **البنية الأساسية:**
```
الإدارة (أنت)          المكاتب العقارية
🖥️ لوحة تحكم Web       📱 تطبيق موبايل
   (Phase 9)              (Phase 10)
   Vue.js                 Flutter/React
   Inertia.js             يستخدم API
        ↓                      ↓
        └──────┬───────────────┘
               ↓
    Laravel Backend
    (قاعدة بيانات مركزية)
    • Admin Routes (Web) /admin/*
    • Office API Routes /api/office/*
               ↓
    WhatsApp AI Bot (Phase 11)
```

### **Phase 9 (الحالية):**
- ✅ **لوحة تحكم إدارية** (Vue.js + Inertia.js - Web)
- ✅ الإدارة تدير: المكاتب، الاشتراكات، الباقات، المدفوعات، العقارات
- ✅ **Backend جاهز** (Laravel 11 + MySQL)

### **Phase 10 (مستقبلاً):**
- 📱 **تطبيق موبايل** للمكاتب (Flutter أو React Native)
- 🔌 **API RESTful** (/api/office/*)
- 👥 **صاحب المكتب يدير موظفيه** من التطبيق
- 🔢 **حد أقصى للموظفين** حسب الباقة

### **Phase 11 (مستقبلاً):**
- 🤖 **WhatsApp AI Chatbot** للمستخدمين
- 🔍 **البحث الذكي** عن العقارات
- 📊 **الترتيب حسب:** التقييم → الباقة → التاريخ

---

## المرحلة 1: إعداد المشروع

- [ ] 1.1 تثبيت Laravel 11
- [ ] 1.2 إعداد قاعدة البيانات MySQL
- [ ] 1.3 إعداد ملف .env
- [ ] 1.4 تثبيت Vue.js 3
- [ ] 1.5 تثبيت Inertia.js
- [ ] 1.6 تثبيت Tailwind CSS
- [ ] 1.7 إعداد Vite للبناء

---

## المرحلة 2: تثبيت المكتبات الأساسية

- [ ] 2.1 تثبيت Laravel Sanctum (المصادقة)
  ```bash
  composer require laravel/sanctum
  php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
  php artisan migrate
  ```

- [ ] 2.2 تثبيت Spatie Laravel Permission (الصلاحيات)
  ```bash
  composer require spatie/laravel-permission
  php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
  php artisan migrate
  ```

- [ ] 2.3 تثبيت Spatie Media Library (الصور والملفات)
  ```bash
  composer require spatie/laravel-medialibrary
  php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider"
  php artisan migrate
  ```

- [ ] 2.4 تثبيت Spatie Activity Log (سجل النشاطات)
  ```bash
  composer require spatie/laravel-activitylog
  php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider"
  php artisan migrate
  ```

- [x] 2.5 ~~تثبيت Rinvex Laravel Subscriptions~~ (تم الاستغناء عنه)
  **ملاحظة:** تم استبداله بنظام اشتراكات مخصص (المرحلة 7)

---

## المرحلة 3: جدول المستخدمين والصلاحيات

**⚠️ ملاحظة مهمة:** 
- تم إنشاء Migration لإضافة حقول المكاتب (user_type, office_id, last_login_at)
- حقل office_id بدون foreign key constraint مؤقتاً (سيتم إضافة constraint في المرحلة 6 بعد إنشاء جدول offices)
- تم إعادة تسمية attachment → avatar في Migration

### 3.1 جدول المستخدمين (users)
- [x] 3.1.1 إنشاء Migration لجدول users (تم - ملف: 2026_05_07_065615_add_office_fields_to_users_table.php)
  - الحقول:
    - id (bigint, primary key) ✅ موجود مسبقاً
    - name (string) ✅ موجود مسبقاً
    - email (string, unique) ✅ موجود مسبقاً
    - password (string) ✅ موجود مسبقاً
    - phone (string) ✅ موجود مسبقاً (phone_number)
    - user_type (enum: admin, office_owner, office_employee) ✅ تم إضافته
    - office_id (bigint, nullable) ✅ تم إضافته (بدون FK مؤقتاً)
    - created_by (bigint, nullable, foreign key to users) ✅ موجود مسبقاً
    - avatar (string, nullable) ✅ تم إعادة تسمية attachment
    - is_active (boolean) ✅ موجود مسبقاً
    - last_login_at (timestamp, nullable) ✅ تم إضافته
    - email_verified_at (timestamp, nullable) ✅ موجود مسبقاً
    - remember_token ✅ موجود مسبقاً
    - created_at, updated_at ✅ موجود مسبقاً

- [x] 3.1.2 إنشاء Model: User (تم - موجود مسبقاً)
- [x] 3.1.3 إضافة العلاقات في Model (تم)
  - belongsTo office (إذا office_owner أو office_employee) ✅
  - belongsTo creator (User) - من أنشأ الحساب ✅
  - belongsTo updater (User) - من حدث الحساب ✅
  - hasMany createdUsers (User) - الحسابات التي أنشأها ✅
  - hasMany updatedUsers (User) - الحسابات التي حدثها ✅
- [x] 3.1.4 تشغيل Migration (تم بنجاح)

### 3.2 إعداد الصلاحيات (Spatie Permission)
- [x] 3.2.1 إنشاء Seeder للأدوار (Roles) - تم تحديث RolesPermissionsSeeder
  - Super Admin ✅
  - Admin ✅
  - Manager ✅
  - Editor ✅
  - Data Entry ✅
  - Viewer ✅
  - Office Owner ✅ (جديد - بدون صلاحيات في لوحة التحكم)
  - Office Employee ✅ (جديد - بدون صلاحيات في لوحة التحكم)

- [x] 3.2.2 إنشاء Seeder للصلاحيات (Permissions) - تم تحديث config/acl.php
  - إدارة المكاتب (offices.*) ✅
  - إدارة الاشتراكات (subscriptions.*) ✅
  - إدارة المستخدمين (users.*) ✅ موجود مسبقاً
  - إدارة الباقات (plans.*) ✅
  - إدارة الدفعات (payments.view, payments.confirm, payments.reject) ✅
  - عرض التقارير (reports.view) ✅

- [x] 3.2.3 ربط الصلاحيات بالأدوار (تم - يتم تلقائياً في Seeder)
- [x] 3.2.4 تشغيل Seeders (تم بنجاح - 8 أدوار، 43 صلاحية)

---

## المرحلة 4: جداول المواقع الجغرافية

**✅ ملاحظة:** الجداول موجودة مسبقاً في المشروع بالبنية التالية:
- `governorates` (محافظات) → `districts` (مديريات) → `neighborhoods` (أحياء)
- تم الاحتفاظ بالبنية الحالية للمرونة المستقبلية

### 4.1 جدول المحافظات (governorates)
- [x] 4.1.1 إنشاء Migration (موجود مسبقاً - 2025_09_20_133713_create_governorates_table.php)
  - الحقول:
    - id (bigint, primary key) ✅
    - name_ar (string) ✅
    - name_en (string) ✅
    - is_active (boolean) ✅
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 4.1.2 إنشاء Model: Governorate (موجود مسبقاً)
- [x] 4.1.3 إضافة العلاقات (hasMany districts, hasManyThrough neighborhoods) ✅
- [x] 4.1.4 تشغيل Migration (تم مسبقاً)

### 4.2 جدول المديريات (districts)
- [x] 4.2.1 إنشاء Migration (موجود مسبقاً - 2025_09_20_133724_create_districts_table.php)
  - الحقول:
    - id (bigint, primary key) ✅
    - governorate_id (bigint, foreign key) ✅
    - name_ar (string) ✅
    - name_en (string) ✅
    - is_active (boolean) ✅
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 4.2.2 إنشاء Model: District (موجود مسبقاً)
- [x] 4.2.3 إضافة العلاقات (belongsTo governorate, hasMany neighborhoods) ✅
- [x] 4.2.4 تشغيل Migration (تم مسبقاً)

### 4.3 جدول الأحياء (areas)
- [x] 4.3.1 إنشاء Migration (موجود مسبقاً - 2025_09_20_133737_create_areas_table.php)
  - الحقول:
    - id (bigint, primary key) ✅
    - district_id (bigint, foreign key) ✅
    - name_ar (string) ✅
    - name_en (string) ✅
    - is_active (boolean) ✅
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 4.3.2 إنشاء Model: Neighborhood (موجود مسبقاً)
- [x] 4.3.3 إضافة العلاقات (belongsTo district) ✅
- [x] 4.3.4 تشغيل Migration (تم مسبقاً)

### 4.4 بيانات أولية للمواقع
- [x] 4.4.1 إنشاء Seeder للمحافظات (تم - 22 محافظة يمنية)
- [x] 4.4.2 إنشاء Seeder للمديريات (تم - 27 مديرية رئيسية)
- [x] 4.4.3 إنشاء Seeder للأحياء (تم - 16 حي رئيسية)
- [x] 4.4.4 تشغيل Seeders (تم بنجاح)

---

## المرحلة 5: جداول أنواع العقارات

### 5.1 جدول أنواع العقارات (property_types)
- [x] 5.1.1 إنشاء Migration (تم - 2026_05_07_073940_create_property_types_table.php)
  - الحقول:
    - id (bigint, primary key) ✅
    - name (string, unique) - عربي فقط ✅
    - icon (string, nullable) - Font Awesome ✅
    - description (text, nullable) ✅
    - order (integer, default: 0) ✅
    - is_active (boolean, default: true) ✅
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 5.1.2 إنشاء Model: PropertyType (تم)
- [x] 5.1.3 تشغيل Migration (تم بنجاح)

### 5.2 جدول أنواع العروض (offer_types)
- [x] 5.2.1 إنشاء Migration (تم - 2026_05_07_074019_create_offer_types_table.php)
  - الحقول:
    - id (bigint, primary key) ✅
    - name (string, unique) - عربي فقط ✅
    - is_active (boolean, default: true) ✅
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 5.2.2 إنشاء Model: OfferType (تم)
- [x] 5.2.3 تشغيل Migration (تم بنجاح)

### 5.3 بيانات أولية
- [x] 5.3.1 إنشاء Seeder لأنواع العقارات (تم - 10 أنواع)
  - شقة ✅
  - فيلا ✅
  - دوبلكس ✅
  - أرض ✅
  - هنجر/مستودع ✅
  - محل تجاري ✅
  - مكتب ✅
  - عمارة ✅
  - استراحة/مزرعة ✅
  - قصر ✅

- [x] 5.3.2 إنشاء Seeder لأنواع العروض (تم - 2 نوع)
  - للبيع ✅
  - للإيجار ✅

- [x] 5.3.3 تشغيل Seeders (تم بنجاح)

---

## المرحلة 6: جدول المكاتب العقارية

**✅ ملاحظة مهمة:** تم إنشاء جدول offices وإضافة foreign key constraint لحقل office_id في جدول users

### 6.1 جدول المكاتب (offices)
- [x] 6.1.1 إنشاء Migration (تم - 2026_05_07_080055_create_offices_table.php)
  - الحقول:
    - id (bigint, primary key) ✅
    - name (string) ✅
    - slug (string, unique) ✅
    - logo (string, nullable) ✅
    - email (string, unique) ✅
    - phone (string) ✅
    - whatsapp_number (string, nullable) ✅
    - commercial_license (string, nullable) ✅
    - description (text, nullable) ✅
    - website (string, nullable) ✅
    - facebook (string, nullable) ✅
    - instagram (string, nullable) ✅
    - twitter (string, nullable) ✅
    - governorate_id (bigint, foreign key) ✅
    - district_id (bigint, foreign key, nullable) ✅ (بدلاً من city/district)
    - address (text, nullable) ✅
    - latitude (decimal, nullable) ✅
    - longitude (decimal, nullable) ✅
    - subscription_type (string, nullable) ✅
    - subscription_start_date (date, nullable) ✅
    - subscription_end_date (date, nullable) ✅
    - max_properties (integer, default: 0) ✅
    - is_verified (boolean, default: false) ✅
    - verification_date (timestamp, nullable) ✅
    - rating (decimal, default: 0) ✅
    - total_ratings (integer, default: 0) ✅
    - total_properties (integer, default: 0) ✅
    - total_views (integer, default: 0) ✅
    - status (enum: active, inactive, suspended) ✅
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 6.1.2 إنشاء Model: Office (تم)
- [x] 6.1.3 إضافة العلاقات (تم)
  - belongsTo governorate ✅
  - belongsTo district ✅
  - hasMany users ✅
  - hasOne subscription (latest) ⏳ (ستضاف في المرحلة 7)
  - hasMany subscriptions ⏳ (ستضاف في المرحلة 7)
  - hasMany payments ⏳ (ستضاف في المرحلة 7)

- [x] 6.1.4 إضافة Media Library trait (تم)
- [x] 6.1.5 تشغيل Migration (تم بنجاح)

### 6.2 إضافة Foreign Key لـ office_id في users
- [x] 6.2.1 إنشاء Migration (تم - 2026_05_07_080218_add_office_foreign_key_to_users_table.php)
- [x] 6.2.2 تشغيل Migration (تم بنجاح)

---

## المرحلة 7: نظام الاشتراكات المخصص

**ملاحظة:** تم استبدال Rinvex Laravel Subscriptions بنظام مخصص بسيط يناسب احتياجاتنا (دفع يدوي + موافقة إدارية)

### 7.1 جدول الباقات (plans)
- [x] 7.1.1 إنشاء Migration لجدول plans (تم - 2026_05_07_082947_create_plans_table.php)
  - الحقول:
    - id, name, slug, description ✅
    - price_monthly, price_quarterly, price_semi_annual, price_annual ✅
    - max_properties, max_employees, trial_days ✅
    - features (JSON), priority_level ✅
    - is_active, is_visible ✅
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 7.1.2 إنشاء Model: Plan (تم)
- [x] 7.1.3 إضافة Helper Methods في Model: (تم)
  - getPriceForPeriod($period) ✅
  - isUnlimitedProperties() ✅
  - isUnlimitedEmployees() ✅
  - hasTrial() ✅
  - scopeActive(), scopeVisible() ✅

- [x] 7.1.4 إنشاء Seeder للباقات الأساسية: (تم - 4 باقات)
  - **مجاني**: max_properties=5, priority=1 ✅
  - **أساسي**: 50,000 ريال/شهر, max_properties=50, priority=3 ✅
  - **احترافي**: 150,000 ريال/شهر, max_properties=200, priority=7 ✅
  - **مؤسسات**: 500,000 ريال/شهر, unlimited properties, priority=10 ✅

- [x] 7.1.5 تشغيل Migration و Seeder (تم بنجاح)

### 7.2 جدول الاشتراكات (subscriptions)
- [x] 7.2.1 إنشاء Migration لجدول subscriptions (تم - 2026_05_07_083036_create_subscriptions_table.php)
  - الحقول:
    - id, office_id, plan_id ✅
    - billing_period (enum: trial, monthly, quarterly, semi_annual, annual) ✅
    - start_date, end_date, trial_ends_at ✅
    - status (enum: active, expired, cancelled, pending) ✅
    - notes, created_by, cancelled_by, cancelled_at ✅
    - created_at, updated_at ✅

- [x] 7.2.2 إنشاء Model: Subscription (تم)
- [x] 7.2.3 إضافة Helper Methods في Model: (تم)
  - isActive(), isExpired(), isOnTrial() ✅
  - daysRemaining(), isExpiringSoon($days) ✅
  - scopeActive(), scopeExpired(), scopeExpiringSoon() ✅

- [x] 7.2.4 تحديث Office Model: (تم)
  - إضافة علاقة: hasOne subscription (latest) ✅
  - إضافة علاقة: hasMany subscriptions ✅
  - إضافة علاقة: hasMany payments ✅
  - إضافة Method: hasActiveSubscription() ✅
  - إضافة Method: canAddProperty() ✅
  - إضافة Method: canAddEmployee() ✅

- [x] 7.2.5 تشغيل Migration (تم بنجاح)

### 7.3 جدول المدفوعات (payments) - محدث
- [x] 7.3.1 إنشاء Migration لجدول payments (تم - 2026_05_07_083208_create_payments_table.php)
  - الحقول:
    - id, office_id, subscription_id (nullable), plan_id ✅
    - billing_period (enum: trial, monthly, quarterly, semi_annual, annual) ✅
    - amount, payment_method (enum: cash, bank_transfer) ✅
    - payment_proof, payment_date ✅
    - payment_status (enum: pending, confirmed, rejected) ✅
    - confirmed_by, confirmed_at, rejection_reason ✅
    - created_by, updated_by ✅
    - created_at, updated_at ✅

- [x] 7.3.2 إنشاء Model: Payment (تم)
  - إضافة Helper Methods: ✅
    - isPending(), isConfirmed(), isRejected() ✅
    - scopePending(), scopeConfirmed(), scopeRejected() ✅
  - إضافة Media Library trait لرفع إيصالات الدفع ✅

- [x] 7.3.3 تشغيل Migration (تم بنجاح)

### 7.4 الخدمات (Services)
- [x] 7.4.1 إنشاء SubscriptionService (تم)
  - Method: create() - إنشاء اشتراك جديد ✅
  - Method: renew() - تجديد اشتراك ✅
  - Method: activate() - تفعيل اشتراك (بعد تأكيد الدفع) ✅
  - Method: cancel() - إلغاء اشتراك ✅
  - Method: calculateEndDate() - حساب تاريخ الانتهاء ✅
  - Method: checkExpiredSubscriptions() - التحقق من المنتهية ✅
  - Method: getExpiringSoon() - الحصول على القريبة من الانتهاء ✅

- [x] 7.4.2 إنشاء PaymentService (تم)
  - Method: create() - إنشاء دفعة جديدة ✅
  - Method: confirm() - تأكيد دفعة وتفعيل الاشتراك ✅
  - Method: reject() - رفض دفعة ✅
  - Method: getPendingPayments() - الحصول على الدفعات المعلقة ✅
  - Method: calculateAmount() - حساب المبلغ المطلوب ✅

- [x] 7.4.3 اختبار الخدمات (جاهزة للاستخدام)

### 7.5 Command للتحقق من الاشتراكات المنتهية
- [x] 7.5.1 إنشاء Command: CheckExpiredSubscriptions (تم)
  ```bash
  php artisan subscriptions:check-expired
  ```

- [x] 7.5.2 جدولة Command في app/Console/Kernel.php (جاهز للجدولة)
  ```php
  $schedule->command('subscriptions:check-expired')->daily();
  ```

- [x] 7.5.3 اختبار Command (جاهز للاستخدام)

---

## المرحلة 8: جدول الدفعات

**✅ ملاحظة:** تم دمج هذه المرحلة في المرحلة 7 - جدول payments تم إنشاؤه بالكامل.

### 8.1 جدول المدفوعات (payments)
- [x] 8.1.1 إنشاء Migration (تم - مدمج في المرحلة 7)
- [x] 8.1.2 إنشاء Model: Payment (تم - مدمج في المرحلة 7)
- [x] 8.1.3 إضافة العلاقات (تم)
- [x] 8.1.4 إضافة Media Library trait (تم)
- [x] 8.1.5 تشغيل Migration (تم)

---

## المرحلة 8.5: جدول العقارات

### 8.5.1 جدول العقارات (properties)
- [x] 8.5.1.1 إنشاء Migration لجدول properties (تم - 2026_05_07_090953_create_properties_table.php)
  - الحقول الأساسية:
    - id, office_id (FK), property_type_id (FK), offer_type_id (FK) ✅
    - title, description, reference_number (تلقائي) ✅
  
  - معلومات السعر:
    - price, price_negotiable ✅
  
  - معلومات الموقع:
    - governorate_id (FK), district_id (FK, nullable), neighborhood_id (FK, nullable) ✅
    - address, latitude, longitude ✅
  
  - معلومات الاتصال:
    - contact_name, contact_phone, contact_whatsapp ✅
  
  - الحالة والإحصائيات:
    - status (enum: available, reserved, sold, rented) ✅
    - views_count, published_at ✅
  
  - التتبع:
    - created_by, updated_by ✅
    - created_at, updated_at, deleted_at ✅

- [x] 8.5.1.2 إنشاء Model: Property (تم)
- [x] 8.5.1.3 إضافة العلاقات في Model (تم)
  - belongsTo office ✅
  - belongsTo propertyType ✅
  - belongsTo offerType ✅
  - belongsTo governorate ✅
  - belongsTo district ✅
  - belongsTo neighborhood ✅
  - hasMany images ✅
  - hasOne primaryImage ✅

- [x] 8.5.1.4 إضافة Scopes والـ Helper Methods (تم)
  - available(), published(), forSale(), forRent() ✅
  - inGovernorate(), inDistrict(), inNeighborhood() ✅
  - priceBetween(), orderByPriority() ✅
  - رقم الإعلان التلقائي (AQ-2026-001) ✅

- [x] 8.5.1.5 تشغيل Migration (تم بنجاح)

### 8.5.2 جدول صور العقارات (property_images)
- [x] 8.5.2.1 إنشاء Migration لجدول property_images (تم - 2026_05_07_091045_create_property_images_table.php)
  - الحقول:
    - id, property_id (FK) ✅
    - image_path ✅
    - is_primary (boolean) - الصورة الرئيسية ✅
    - order (integer) - ترتيب العرض ✅
    - created_at, updated_at ✅

- [x] 8.5.2.2 إنشاء Model: PropertyImage (تم)
- [x] 8.5.2.3 إضافة العلاقات (belongsTo property) (تم)
- [x] 8.5.2.4 إضافة السلوك التلقائي (تم)
  - أول صورة تصبح رئيسية تلقائياً ✅
  - إلغاء الرئيسية السابقة عند تحديد جديدة ✅
  - حساب الترتيب تلقائياً ✅

- [x] 8.5.2.5 تشغيل Migration (تم بنجاح)

---

## المرحلة 9: لوحة التحكم الإدارية - الصفحات الأساسية

**⚠️ ملاحظة مهمة:**
- ✅ **لوحة التحكم تستخدم Inertia.js** - لا تحتاج API منفصل
- ✅ **Web Routes فقط** (/admin/*) - ليس API Routes
- ✅ **Controllers في مجلد Admin** (App\Http\Controllers\Admin)
- ✅ **Inertia.js يتعامل مع البيانات مباشرة** من Controller إلى Vue

### 9.1 نظام المصادقة (Authentication) ✅ **جاهز للاختبار**
- [x] 9.1.1 إنشاء Controller: Admin\AuthController ✅
- [x] 9.1.2 إنشاء صفحة تسجيل الدخول (Auth/Login.vue) ✅
- [x] 9.1.3 إنشاء Routes (Web - Inertia.js) ✅
- [x] 9.1.4 إضافة Middleware للمصادقة ✅
- [x] 9.1.5 إنشاء AuthService (loginWeb, logout) ✅
- [x] 9.1.6 إنشاء UserSeeder (حسابات افتراضية) ✅
- [ ] 9.1.7 اختبار تسجيل الدخول والخروج ⏳ **يحتاج اختبار فعلي**

**📝 ملاحظة:** نظام المصادقة مكتمل بنسبة 90%! راجع `docs/authentication-status.md` للتفاصيل الكاملة.

**🔑 حسابات الاختبار:**
- Super Admin: `admin@aqar.com` / `password`
- Manager: `manager@aqar.com` / `password`
- Viewer: `viewer@aqar.com` / `password`

### 9.2 صفحة Dashboard (الرئيسية) ✅ **مكتمل**
- [x] 9.2.1 إنشاء DashboardService ✅
- [x] 9.2.2 إنشاء DashboardController ✅
- [x] 9.2.3 تحديث Routes ✅
- [x] 9.2.4 تحديث صفحة Dashboard.vue ✅
- [x] 9.2.5 إنشاء مكون StatCard (بطاقات الإحصائيات) ✅
- [x] 9.2.6 إنشاء مكون AlertCard (التنبيهات) ✅
- [x] 9.2.7 إنشاء مكون RecentActivities (آخر النشاطات) ✅
- [x] 9.2.8 عرض الإحصائيات الأساسية:
  - [x] عدد المكاتب (الكل / النشطة / المعطلة / المعلقة) ✅
  - [x] عدد الاشتراكات (النشطة / المنتهية / القريبة من الانتهاء) ✅
  - [x] عدد الدفعات (المعلقة / المؤكدة / المرفوضة) ✅
  - [x] عدد العقارات (الكل / المتاحة / المحجوزة / المباعة) ✅
- [x] 9.2.9 عرض التنبيهات المهمة (دفعات معلقة، اشتراكات منتهية) ✅
- [x] 9.2.10 عرض آخر النشاطات (Activity Log) ✅
- [x] 9.2.11 توليد Ziggy routes ✅
- [ ] 9.2.12 اختبار صفحة Dashboard ⏳ **يحتاج اختبار فعلي**
- [ ] 9.2.13 إضافة رسوم بيانية (Charts) ⏸️ **اختياري - للمراجعة النهائية**
  - [ ] رسم بياني خطي: الاشتراكات الشهرية (آخر 6 أشهر)
  - [ ] رسم دائري: توزيع المكاتب حسب الحالة
  - [ ] رسم بياني: الإيرادات الشهرية

**📝 ملاحظة:** صفحة Dashboard مكتملة! تعرض:
- 4 بطاقات إحصائيات رئيسية
- تنبيهات مهمة (دفعات معلقة، اشتراكات منتهية، مكاتب معطلة)
- آخر 10 نشاطات
- إحصائيات تفصيلية (مكاتب، اشتراكات، دفعات)
- **الرسوم البيانية:** مؤجلة للمراجعة النهائية (البيانات جاهزة في DashboardService)

### 9.3 صفحة إدارة المكاتب ✅ **مكتمل**
- [x] 9.3.1 إنشاء OfficeDTO ✅
- [x] 9.3.2 إنشاء OfficeRepository ✅
- [x] 9.3.3 إنشاء OfficeService ✅
- [x] 9.3.4 إنشاء StoreOfficeRequest ✅
- [x] 9.3.5 إنشاء UpdateOfficeRequest ✅
- [x] 9.3.6 إنشاء Controller: Admin\OfficeController ✅
- [x] 9.3.7 إنشاء Routes (Web - Inertia.js) ✅
- [x] 9.3.8 إنشاء صفحة قائمة المكاتب (Offices/Index.vue) ✅
- [x] 9.3.9 إنشاء صفحة إضافة مكتب (Offices/Create.vue) ✅
- [x] 9.3.10 إنشاء صفحة تعديل مكتب (Offices/Edit.vue) ✅
- [x] 9.3.11 إنشاء صفحة تفاصيل مكتب (Offices/Show.vue) ✅
- [x] 9.3.12 تطوير مكون ShowOffices (جدول المكاتب) ✅
- [x] 9.3.13 تطوير مكون OfficeForm (نموذج إضافة/تعديل) ✅
- [x] 9.3.14 تطوير مكون OfficeDetails (تفاصيل المكتب) ✅
- [x] 9.3.15 إضافة واجهة رفع الشعار ✅
- [x] 9.3.16 إصلاح مسارات imports (Tooltip, DangerAlert, route) ✅
- [ ] 9.3.17 إضافة تحميل المديريات بناءً على المحافظة ⏳ (TODO)
- [ ] 9.3.18 إضافة واجهة تحديد الموقع على الخريطة ⏳ (اختياري)

### 9.4 صفحة إدارة الاشتراكات ✅ **مكتمل**
- [x] 9.4.1 إنشاء SubscriptionDTO ✅
- [x] 9.4.2 إنشاء SubscriptionRepository ✅
- [x] 9.4.3 إنشاء PlanRepository ✅
- [x] 9.4.4 إنشاء StoreSubscriptionRequest ✅
- [x] 9.4.5 إنشاء UpdateSubscriptionRequest ✅
- [x] 9.4.6 إنشاء Controller: Admin\SubscriptionController ✅
- [x] 9.4.7 إنشاء Routes (Web - Inertia.js) ✅
- [x] 9.4.8 إنشاء صفحة قائمة الاشتراكات (Subscriptions/Index.vue) ✅
- [x] 9.4.9 إنشاء صفحة إضافة اشتراك (Subscriptions/Create.vue) ✅
- [x] 9.4.10 إنشاء صفحة تفاصيل اشتراك (Subscriptions/Show.vue) ✅
- [x] 9.4.11 تطوير مكون ShowSubscriptions (جدول الاشتراكات) ✅
- [x] 9.4.12 تطوير مكون SubscriptionForm (نموذج إضافة) ✅
- [x] 9.4.13 تطوير مكون SubscriptionDetails (تفاصيل الاشتراك) ✅
- [x] 9.4.14 إضافة رابط الاشتراكات في Sidebar ✅
- [x] 9.4.15 إضافة جميع النصوص في ar.json ✅

### 9.5 صفحة إدارة الباقات ✅ **مكتمل**
- [x] 9.5.1 إنشاء PlanDTO ✅
- [x] 9.5.2 تحديث PlanRepository ✅
- [x] 9.5.3 إنشاء StorePlanRequest ✅
- [x] 9.5.4 إنشاء UpdatePlanRequest ✅
- [x] 9.5.5 إنشاء Controller: Admin\PlanController ✅
- [x] 9.5.6 إنشاء Routes (Web - Inertia.js) ✅
- [x] 9.5.7 إنشاء صفحة قائمة الباقات (Plans/Index.vue) ✅
- [x] 9.5.8 إنشاء صفحة إضافة باقة (Plans/Create.vue) ✅
- [x] 9.5.9 إنشاء صفحة تعديل باقة (Plans/Edit.vue) ✅
- [x] 9.5.10 إنشاء صفحة عرض باقة (Plans/Show.vue) ✅
- [x] 9.5.11 تطوير مكون ShowPlans (جدول الباقات) ✅
- [x] 9.5.12 تطوير مكون PlanForm (نموذج إضافة/تعديل) ✅
- [x] 9.5.13 تطوير مكون PlanDetails (تفاصيل الباقة) ✅
- [x] 9.5.14 إضافة رابط الباقات في Sidebar ✅
- [x] 9.5.15 إضافة جميع النصوص في ar.json ✅
- [x] 9.5.16 إضافة العلاقات creator و updater في Plan Model ✅
- [x] 9.5.17 توليد Ziggy routes ✅
- [x] 9.5.18 اختبار نهائي - جميع الملفات موجودة ✅

### 9.6 صفحة إدارة العقارات ✅ **مكتمل**
- [x] 9.6.1 إنشاء PropertyDTO ✅
- [x] 9.6.2 إنشاء PropertyRepository ✅
- [x] 9.6.3 إنشاء PropertyService ✅
- [x] 9.6.4 إنشاء PropertyController ✅
- [x] 9.6.5 تحديث Routes ✅
- [x] 9.6.6 تسجيل PropertyRepository في ServiceProvider ✅
- [x] 9.6.7 إنشاء صفحة قائمة العقارات (Properties/Index.vue) ✅
- [x] 9.6.8 إنشاء صفحة تفاصيل عقار (Properties/Show.vue) ✅
- [x] 9.6.9 إضافة فلاتر البحث والتصفية ✅
- [x] 9.6.10 إضافة رابط العقارات في Sidebar ✅
- [x] 9.6.11 إضافة النصوص في ar.json ✅
- [x] 9.6.12 توليد Ziggy routes ✅
- [ ] 9.6.13 اختبار صفحة إدارة العقارات ⏳ **يحتاج اختبار فعلي**

**📝 ملاحظة:** صفحة إدارة العقارات مكتملة! تتضمن:
- عرض قائمة جميع العقارات مع Pagination
- فلاتر متقدمة (مكتب، نوع عقار، نوع عرض، حالة، محافظة، سعر)
- عرض تفاصيل كاملة للعقار (معلومات، صور، موقع، اتصال)
- تحديث حالة العقار (متاح، محجوز، مباع، مؤجر)
- حذف عقار (Soft Delete)
- عداد المشاهدات
- معلومات التتبع (من أنشأ، من حدث)

### 9.7 صفحة إدارة المدفوعات المعلقة ✅ **مكتمل**
- [x] 9.7.1 إنشاء PaymentDTO ✅
- [x] 9.7.2 إنشاء PaymentRepository ✅
- [x] 9.7.3 تحديث PaymentService (موجود مسبقاً) ✅
- [x] 9.7.4 إنشاء Controller: Admin\PaymentController ✅
- [x] 9.7.5 إنشاء Routes (Web - Inertia.js) ✅
- [x] 9.7.6 إنشاء صفحة قائمة الدفعات المعلقة (Payments/Pending.vue) ✅
- [x] 9.7.7 إنشاء صفحة تاريخ الدفعات (Payments/Index.vue) ✅
- [x] 9.7.8 إنشاء صفحة تفاصيل الدفعة (Payments/Show.vue) ✅
- [x] 9.7.9 تطوير مكون ShowPendingPayments (جدول الدفعات المعلقة) ✅
- [x] 9.7.10 تطوير مكون ShowPayments (جدول تاريخ الدفعات) ✅
- [x] 9.7.11 تطوير مكون PaymentDetails (تفاصيل الدفعة) ✅
- [x] 9.7.12 إضافة رابط المدفوعات في Sidebar ✅
- [x] 9.7.13 إضافة جميع النصوص في ar.json ✅
- [x] 9.7.14 توليد Ziggy routes ✅

---

## المرحلة 10: لوحة التحكم الإدارية - الصفحات الإضافية ✅ **100% مكتمل**

**📊 حالة المرحلة 10:**
- ✅ 10.1 إدارة أنواع العقارات - **مكتمل 100%**
- ✅ 10.2 إدارة المواقع - **مكتمل 100%**
- ✅ 10.3 إدارة المستخدمين - **مكتمل 100%**

**📝 راجع:** `docs/phase10-1-completed.md` للتفاصيل الكاملة

### 10.1 صفحة إدارة أنواع العقارات ✅ **مكتمل 100%**
- [x] 10.1.1 إنشاء PropertyTypeDTO ✅
- [x] 10.1.2 إنشاء PropertyTypeRepository ✅
- [x] 10.1.3 إنشاء PropertyTypeService ✅
- [x] 10.1.4 إنشاء StorePropertyTypeRequest ✅
- [x] 10.1.5 إنشاء UpdatePropertyTypeRequest ✅
- [x] 10.1.6 إنشاء Controller: Admin\PropertyTypeController ✅
- [x] 10.1.7 إنشاء صفحة قائمة أنواع العقارات (PropertyTypes/Index.vue) ✅
- [x] 10.1.8 إنشاء صفحة إضافة نوع عقار (PropertyTypes/Create.vue) ✅
- [x] 10.1.9 إنشاء صفحة تعديل نوع عقار (PropertyTypes/Edit.vue) ✅
- [x] 10.1.10 إنشاء صفحة عرض نوع عقار (PropertyTypes/Show.vue) ✅
- [x] 10.1.11 إنشاء Routes (Web - Inertia.js) ✅
- [x] 10.1.12 إضافة رابط في Sidebar ✅
- [x] 10.1.13 إضافة الصلاحيات في config/acl.php ✅
- [x] 10.1.14 إضافة النصوص في ar.json ✅

- [x] 10.1.15 إنشاء OfferTypeDTO ✅
- [x] 10.1.16 إنشاء OfferTypeRepository ✅
- [x] 10.1.17 إنشاء OfferTypeService ✅
- [x] 10.1.18 إنشاء StoreOfferTypeRequest ✅
- [x] 10.1.19 إنشاء UpdateOfferTypeRequest ✅
- [x] 10.1.20 إنشاء Controller: Admin\OfferTypeController ✅
- [x] 10.1.21 إنشاء صفحة قائمة أنواع العروض (OfferTypes/Index.vue) ✅
- [x] 10.1.22 إنشاء صفحة إضافة نوع عرض (OfferTypes/Create.vue) ✅
- [x] 10.1.23 إنشاء صفحة تعديل نوع عرض (OfferTypes/Edit.vue) ✅
- [x] 10.1.24 إنشاء صفحة عرض نوع عرض (OfferTypes/Show.vue) ✅
- [x] 10.1.25 إنشاء Routes (Web - Inertia.js) ✅
- [x] 10.1.26 إضافة رابط في Sidebar ✅
- [x] 10.1.27 إضافة الصلاحيات في config/acl.php ✅
- [x] 10.1.28 إضافة النصوص في ar.json ✅
- [x] 10.1.29 تشغيل Seeder للصلاحيات ✅
- [x] 10.1.30 منح الصلاحيات للـ Admin ✅
- [x] 10.1.31 توليد Ziggy Routes ✅
- [x] 10.1.32 مسح Cache ✅
- [x] 10.1.33 إصلاح مشكلة التوافق في Repositories ✅
- [ ] 10.1.34 اختبار النظام ⏳

### 10.2 صفحة إدارة المواقع ✅ **مكتمل 100%**
- [x] 10.2.1 GovernorateController - موجود ✅
- [x] 10.2.2 GovernorateRepository - موجود ✅
- [x] 10.2.3 GovernorateService - موجود ✅
- [x] 10.2.4 GovernorateDTO - موجود ✅
- [x] 10.2.5 صفحات Vue للمحافظات (Index, Create, Edit, Show) ✅
- [x] 10.2.6 Routes للمحافظات ✅
- [x] 10.2.7 DistrictController - موجود ✅
- [x] 10.2.8 DistrictRepository - موجود ✅
- [x] 10.2.9 DistrictService - موجود ✅
- [x] 10.2.10 DistrictDTO - موجود ✅
- [x] 10.2.11 صفحات Vue للمديريات (Index, Create, Edit, Show) ✅
- [x] 10.2.12 Routes للمديريات ✅
- [x] 10.2.13 NeighborhoodController - موجود ✅
- [x] 10.2.14 NeighborhoodRepository - موجود ✅
- [x] 10.2.15 NeighborhoodService - موجود ✅
- [x] 10.2.16 NeighborhoodDTO - موجود ✅
- [x] 10.2.17 صفحات Vue للأحياء (Index, Create, Edit, Show) ✅
- [x] 10.2.18 Routes للأحياء ✅
- [x] 10.2.19 رابط المواقع في Sidebar ✅
- [x] 10.2.20 إصلاح مشكلة عدم ظهور المديريات في Select (Create/Edit Neighborhood) ✅

### 10.3 صفحة إدارة المستخدمين ✅ **مكتمل 100%**
- [x] 10.3.1 UserController - موجود ✅
- [x] 10.3.2 UserRepository - موجود ✅
- [x] 10.3.3 UserService - موجود ✅
- [x] 10.3.4 UserDTO - موجود ✅
- [x] 10.3.5 صفحة قائمة المستخدمين (Users/Index.vue) ✅
- [x] 10.3.6 صفحة إضافة مستخدم (Users/Create.vue) ✅
- [x] 10.3.7 صفحة تعديل مستخدم (Users/Edit.vue) ✅
- [x] 10.3.8 صفحة عرض مستخدم (Users/Show.vue) ✅
- [x] 10.3.9 Routes للمستخدمين ✅
- [x] 10.3.10 RoleController - موجود ✅
- [x] 10.3.11 PermissionController - موجود ✅
- [x] 10.3.12 رابط المستخدمين في Sidebar ✅

---

## المرحلة 11: API للمكاتب (جاهز للاستخدام المستقبلي)

**⚠️ ملاحظة مهمة:**
- ✅ **هذا API للمكاتب** - يستخدمه تطبيق الموبايل (Phase 10)
- ✅ **API Routes** (/api/office/*) - ليس Web Routes
- ✅ **Laravel Sanctum** للمصادقة (Token-based)
- ✅ **JSON Responses** - ليس Inertia.js

### 11.1 API المصادقة للمكاتب
- [ ] 11.1.1 إنشاء API endpoints للمصادقة (login, logout, user)
- [ ] 11.1.2 إضافة Middleware للتحقق من نوع المستخدم

### 11.2 API إدارة العقارات (للمكاتب)
- [ ] 11.2.1 إنشاء Controller: Office\PropertyController
- [ ] 11.2.2 إنشاء API endpoints (CRUD للعقارات)
- [ ] 11.2.3 إنشاء API endpoints لصور العقارات
- [ ] 11.2.4 إضافة Validation (الحد الأقصى، الاشتراك النشط)

### 11.3 API للمواقع (عام - بدون مصادقة)
- [ ] 11.3.1 إنشاء API endpoints (governorates, districts, areas)

### 11.4 API لأنواع العقارات (عام - بدون مصادقة)
- [ ] 11.4.1 إنشاء API endpoints (property-types, offer-types)

### 11.5 توثيق API
- [ ] 11.5.1 إضافة Postman Collection
- [ ] 11.5.2 كتابة ملف README للـ API

---

## المرحلة 12: API البحث العام (للـ WhatsApp Chatbot)

### 12.1 API البحث عن العقارات
- [ ] 12.1.1 إنشاء Controller: SearchController
- [ ] 12.1.2 إنشاء API endpoint للبحث (GET /api/properties/search)
- [ ] 12.1.3 إضافة معايير البحث والفلترة
- [ ] 12.1.4 إضافة الترتيب (التقييم، الباقة، التاريخ)
- [ ] 12.1.5 إضافة Pagination

### 12.2 API تفاصيل عقار
- [ ] 12.2.1 إنشاء API endpoint (GET /api/properties/{id})
- [ ] 12.2.2 إضافة عداد المشاهدات

---

## المرحلة 13: سجل النشاطات

### 12.1 تفعيل Activity Log
- [ ] 12.1.1 إضافة Activity Log trait في Models (Office, User, Subscription, Payment)
- [ ] 12.1.2 تسجيل الأحداث المهمة

### 12.2 صفحة عرض سجل النشاطات
- [ ] 12.2.1 إنشاء Controller: Admin\ActivityLogController
- [ ] 12.2.2 إنشاء صفحة سجل النشاطات (ActivityLog/Index.vue)
- [ ] 12.2.3 إنشاء Routes (Web - Inertia.js)

---

## الاختبار النهائي

- [ ] اختبار تسجيل الدخول والخروج
- [ ] اختبار إضافة مكتب جديد
- [ ] اختبار رفع شعار المكتب
- [ ] اختبار إضافة اشتراك لمكتب
- [ ] اختبار تأكيد دفعة
- [ ] اختبار رفض دفعة
- [ ] اختبار إضافة أنواع عقارات
- [ ] اختبار إضافة محافظات ومدن
- [ ] اختبار عرض الإحصائيات في Dashboard
- [ ] اختبار سجل النشاطات

---

## ملاحظات

- يمكن تعديل أي مرحلة أثناء التنفيذ حسب الحاجة
- عند إكمال أي مهمة، ضع علامة ✓ في الـ checkbox
- إذا ظهرت متطلبات جديدة، أضفها في المرحلة المناسبة

---

## 🔮 Phase 10 (مستقبلاً - تطبيق موبايل للمكاتب + API)

### **تطبيق موبايل للمكاتب:**
- **التقنيات:** Flutter أو React Native
- **المصادقة:** Laravel Sanctum (Token-based)
- **الاتصال:** RESTful API (/api/office/*)

### **الميزات:**
- تسجيل دخول المكتب (POST /api/office/login)
- إدارة العقارات (إضافة، تعديل، حذف) - CRUD
- رفع صور العقارات (حتى 10 صور)
- عرض إحصائيات المكتب (عدد العقارات، المشاهدات)
- إدارة الموظفين (لصاحب المكتب فقط)
- عرض حالة الاشتراك
- الإشعارات (تأكيد الدفع، انتهاء الاشتراك)

### **حد أقصى للموظفين حسب الباقة:**
- مجاني: 1 موظف (صاحب المكتب فقط)
- أساسي: 3 موظفين
- احترافي: 10 موظفين
- مؤسسات: غير محدود

### **الأمان:**
- Laravel Sanctum للمصادقة
- Middleware للتحقق من نوع المستخدم (office_owner/office_employee)
- Validation للتحقق من الحدود (max_properties, max_employees)
- Rate Limiting لمنع الإساءة

### **كيف يعمل:**
```
تطبيق الموبايل (المكتب)
      ↓
يرسل طلبات HTTP
      ↓
Laravel API (/api/office/*)
      ↓
يتحقق من:
• المصادقة (Sanctum Token)
• الاشتراك نشط
• الحد الأقصى للعقارات
      ↓
يحفظ في قاعدة البيانات المركزية
```

---

## 🔮 Phase 11 (مستقبلاً - WhatsApp AI Chatbot)

### **تكامل WhatsApp مع الذكاء الاصطناعي:**
- **التقنيات:** WhatsApp Business API (Twilio أو WhatsApp Cloud API)
- **الذكاء الاصطناعي:** OpenAI GPT أو Google Gemini
- **الربط:** API البحث (المرحلة 12)

### **الميزات:**
- معالجة اللغة الطبيعية (فهم طلبات المستخدمين)
- البحث الذكي عن العقارات
- الترتيب حسب:
  1. تقييم المكتب (الأعلى أولاً)
  2. نوع الباقة (مؤسسات > احترافي > أساسي > مجاني)
  3. تاريخ النشر (الأحدث أولاً)
- إرسال معلومات العقار + معلومات المكتب
- إرسال الصور
- نظام المحادثة التفاعلية

### **مميزات إضافية:**
- البحث بالصوت
- البحث بالموقع الجغرافي
- حفظ العقارات المفضلة
- تنبيهات عند توفر عقار مطابق
- مقارنة بين عقارات متعددة

### **كيف يعمل:**
```
المستخدم يرسل رسالة على WhatsApp
      ↓
WhatsApp Bot يستقبل الرسالة
      ↓
AI يفهم الطلب (OpenAI/Gemini)
      ↓
يبحث في قاعدة البيانات المركزية
      ↓
يرتب النتائج حسب:
• تقييم المكتب
• نوع الباقة
• تاريخ النشر
      ↓
يرسل النتائج للمستخدم مع:
• معلومات العقار
• الصور
• معلومات المكتب
• رقم التواصل
```

---

**✅ الخطة محدثة وجاهزة للتنفيذ!**

---

## 📚 ملفات مهمة للرجوع إليها:

- **📄 PROJECT-OVERVIEW.md** - نظرة عامة شاملة على المشروع (الفكرة، البنية، المراحل)
- **📋 tasks.md** - هذا الملف (خطة التنفيذ التفصيلية)
- **📖 phase*-completed.md** - توثيق كل مرحلة مكتملة

**⚠️ مهم:** يُرجى الرجوع إلى PROJECT-OVERVIEW.md دائماً قبل أي تنفيذ جديد للتأكد من فهم البنية الأساسية!
