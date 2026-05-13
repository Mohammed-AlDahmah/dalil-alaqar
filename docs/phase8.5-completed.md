# المرحلة 8.5: جدول العقارات ✅

**تاريخ الإكمال:** 7 مايو 2026

---

## ✅ ما تم إنجازه

### 1. جدول العقارات (properties)
**الملف:** `database/migrations/2026_05_07_090953_create_properties_table.php`

**الحقول:**

#### العلاقات الأساسية:
- `id` - المعرف الفريد
- `office_id` (FK) - المكتب المالك للعقار
- `property_type_id` (FK) - نوع العقار (شقة، فيلا، إلخ)
- `offer_type_id` (FK) - نوع العرض (بيع/إيجار)

#### المعلومات الأساسية:
- `title` - عنوان الإعلان
- `description` - وصف تفصيلي كامل (نص حر)
- `reference_number` - رقم الإعلان (تلقائي: AQ-2026-001)

#### معلومات السعر:
- `price` - السعر
- `price_negotiable` - قابل للتفاوض

#### معلومات الموقع:
- `governorate_id` (FK) - المحافظة (إجباري)
- `district_id` (FK, nullable) - المديرية (اختياري)
- `area_id` (FK, nullable) - المنطقة (اختياري)
- `address` - العنوان التفصيلي (نص حر)
- `latitude` - خط العرض (للخريطة، اختياري)
- `longitude` - خط الطول (للخريطة، اختياري)

#### معلومات الاتصال:
- `contact_name` - اسم جهة الاتصال
- `contact_phone` - رقم الهاتف
- `contact_whatsapp` - رقم الواتساب (اختياري)

#### الحالة والإحصائيات:
- `status` (ENUM) - حالة العقار:
  - `available` - متاح
  - `reserved` - محجوز
  - `sold` - مباع
  - `rented` - مؤجر
- `views_count` - عدد المشاهدات
- `published_at` - تاريخ النشر

#### التتبع:
- `created_by`, `updated_by`
- `created_at`, `updated_at`, `deleted_at`

**Indexes للبحث السريع:**
- `(office_id, status)`
- `(property_type_id, offer_type_id)`
- `(governorate_id, district_id, area_id)`
- `status`
- `published_at`
- `price`

---

### 2. جدول صور العقارات (property_images)
**الملف:** `database/migrations/2026_05_07_091045_create_property_images_table.php`

**الحقول:**
- `id` - المعرف الفريد
- `property_id` (FK) - العقار
- `image_path` - مسار الصورة
- `is_primary` - الصورة الرئيسية
- `order` - ترتيب العرض
- `created_at`, `updated_at`

**القيود:**
- حد أقصى: 10 صور لكل عقار
- حجم الصورة: 5MB كحد أقصى
- أول صورة تصبح رئيسية تلقائياً

**Indexes:**
- `(property_id, is_primary)`
- `(property_id, order)`

---

### 3. Models

#### Property Model
**الملف:** `app/Models/Property.php`

**العلاقات:**
- `belongsTo(Office)` - المكتب المالك
- `belongsTo(PropertyType)` - نوع العقار
- `belongsTo(OfferType)` - نوع العرض
- `belongsTo(Governorate)` - المحافظة
- `belongsTo(District)` - المديرية
- `belongsTo(Area)` - المنطقة
- `hasMany(PropertyImage)` - الصور
- `hasOne(PropertyImage)->primary` - الصورة الرئيسية

**Scopes:**
- `available()` - العقارات المتاحة
- `published()` - المنشورة
- `forSale()` - للبيع
- `forRent()` - للإيجار
- `inGovernorate($id)` - في محافظة معينة
- `inDistrict($id)` - في مديرية معينة
- `inArea($id)` - في منطقة معينة
- `priceBetween($min, $max)` - نطاق السعر
- `orderByPriority()` - **الترتيب حسب الأولوية** ⭐

**Helper Methods:**
- `isAvailable()` - هل متاح
- `isReserved()` - هل محجوز
- `isSold()` - هل مباع
- `isRented()` - هل مؤجر
- `isPublished()` - هل منشور
- `incrementViews()` - زيادة عدد المشاهدات
- `getPrimaryImageUrl()` - الحصول على الصورة الرئيسية
- `hasLocation()` - هل يوجد موقع على الخريطة
- `generateReferenceNumber()` - توليد رقم الإعلان تلقائياً

**رقم الإعلان التلقائي:**
```php
// يتم توليده تلقائياً عند الإنشاء
AQ-2026-001
AQ-2026-002
AQ-2026-003
// يبدأ من جديد كل سنة
```

---

#### PropertyImage Model
**الملف:** `app/Models/PropertyImage.php`

**العلاقات:**
- `belongsTo(Property)` - العقار

**Helper Methods:**
- `isPrimary()` - هل رئيسية
- `getFullUrl()` - الحصول على URL كامل

**السلوك التلقائي:**
- أول صورة تصبح رئيسية تلقائياً
- عند تحديد صورة كرئيسية، يتم إلغاء الرئيسية السابقة
- الترتيب يُحسب تلقائياً

---

#### تحديث Office Model
**الملف:** `app/Models/Office.php`

**العلاقة الجديدة:**
- `hasMany(Property)` - العقارات

---

## 🎯 الترتيب في نتائج البحث (WhatsApp Bot)

### الأولوية:
```sql
ORDER BY:
1. offices.rating DESC          -- تقييم المكتب (الأعلى أولاً)
2. plans.priority_level DESC    -- نوع الباقة (مؤسسات > احترافي > أساسي > مجاني)
3. properties.published_at DESC -- تاريخ النشر (الأحدث أولاً)
```

### مثال:
```php
$properties = Property::with(['office', 'office.subscription.plan'])
    ->available()
    ->published()
    ->orderByPriority()
    ->paginate(20);
```

---

## 📝 قرارات التصميم

### ✅ ما تم الإبقاء عليه:
1. **الموقع الجغرافي** (governorate, district, area) - للبحث والفلترة
2. **الإحداثيات** (latitude, longitude) - لعرض الموقع على الخريطة
3. **السعر** - للبحث والفلترة
4. **الحالة** - للبحث والفلترة

### ❌ ما تم حذفه:
1. **المميزات المحددة** (has_elevator, has_parking, إلخ) → يكتبها في الوصف
2. **معلومات المساحة المحددة** (area, bedrooms, bathrooms, إلخ) → يكتبها في الوصف
3. **عمر العقار** (age enum) → يكتبه في الوصف
4. **نوع الإطلالة** (view_type enum) → يكتبه في الوصف
5. **is_featured** - الترتيب يعتمد على التقييم والباقة فقط
6. **expires_at** - لا يوجد انتهاء (طالما الاشتراك نشط)

### 💡 السبب:
- **مرونة أكبر** - المكتب يكتب ما يريد بحرية
- **أبسط للمكتب** - لا يحتاج ملء حقول كثيرة
- **أسهل في الصيانة** - لا حاجة لتحديث ENUMs
- **عادل** - الترتيب حسب الجودة (التقييم) والباقة

---

## 🔄 سير العمل

### 1️⃣ المكتب ينشر عقار:
```php
$property = Property::create([
    'office_id' => $office->id,
    'property_type_id' => 1, // شقة
    'offer_type_id' => 1, // للبيع
    'title' => 'شقة للبيع في صنعاء - حدة',
    'description' => 'شقة دور ثاني، المساحة 150 متر، 3 غرف نوم...',
    'price' => 50000000,
    'price_negotiable' => true,
    'governorate_id' => 1,
    'district_id' => 5,
    'contact_name' => 'أحمد محمد',
    'contact_phone' => '777123456',
    'published_at' => now(),
]);

// رقم الإعلان يُولّد تلقائياً: AQ-2026-001
```

### 2️⃣ رفع الصور:
```php
// أول صورة تصبح رئيسية تلقائياً
PropertyImage::create([
    'property_id' => $property->id,
    'image_path' => 'properties/1/image1.jpg',
]);

PropertyImage::create([
    'property_id' => $property->id,
    'image_path' => 'properties/1/image2.jpg',
]);
```

### 3️⃣ البحث (WhatsApp Bot):
```php
$properties = Property::with(['office', 'primaryImage'])
    ->available()
    ->published()
    ->inGovernorate(1) // صنعاء
    ->forSale()
    ->priceBetween(40000000, 60000000)
    ->orderByPriority() // الترتيب حسب التقييم والباقة
    ->paginate(20);
```

---

## 📊 الإحصائيات

- **2 جداول** تم إنشاؤها
- **2 Models** تم إنشاؤها
- **1 Model** تم تحديثه (Office)
- **10+ Scopes** للبحث والفلترة
- **رقم إعلان تلقائي** مع إعادة ضبط سنوية

---

## 🎯 الخطوة التالية

**المرحلة 9:** لوحة التحكم الإدارية - الصفحات الأساسية (Frontend)
- نظام المصادقة
- صفحة Dashboard
- صفحة إدارة المكاتب
- صفحة إدارة الاشتراكات
- صفحة إدارة الباقات
- صفحة إدارة العقارات

---

**✅ المرحلة 8.5 مكتملة بنجاح!**
