# Phase 9.6 - إدارة العقارات (Properties Management)

## 🎯 الهدف
إنشاء نظام إدارة العقارات الكامل في لوحة التحكم الإدارية (عرض فقط - بدون إضافة/تعديل)

## 📊 الحالة الحالية
- ✅ جدول `properties` موجود في قاعدة البيانات
- ✅ جدول `property_images` موجود
- ✅ Model `Property` موجود مع جميع العلاقات
- ✅ Model `PropertyImage` موجود
- ✅ جداول `property_types` و `offer_types` موجودة مع البيانات

## 🏗️ البنية المعمارية

### Backend (Laravel):
```
PropertyDTO → PropertyRepository → PropertyService → PropertyController
```

### Frontend (Vue.js):
```
Pages/Admin/Property/
├── Index.vue (قائمة العقارات)
└── Show.vue (تفاصيل العقار)

components/admin/property/
├── ShowProperties.vue (جدول العقارات)
└── PropertyDetails.vue (تفاصيل العقار الكاملة)
```

## 📝 المهام التفصيلية

### 1. Backend - DTO
- [ ] 1.1 إنشاء `PropertyDTO.php`
  - الحقول الأساسية (id, title, description, reference_number)
  - معلومات السعر (price, price_negotiable)
  - معلومات الموقع (governorate, district, area, address)
  - معلومات الاتصال (contact_name, contact_phone, contact_whatsapp)
  - العلاقات (office_name, property_type_name, offer_type_name)
  - الصور (images array, primary_image_url)
  - الحالة والإحصائيات (status, views_count, published_at)
  - التتبع (created_by_name, created_at, updated_at)

### 2. Backend - Repository
- [ ] 2.1 إنشاء `PropertyRepository.php`
  - Method: `all()` - جميع العقارات مع pagination
  - Method: `findById($id)` - عقار واحد مع جميع العلاقات
  - Method: `getByOffice($officeId)` - عقارات مكتب معين
  - Method: `getByStatus($status)` - عقارات حسب الحالة
  - Method: `search($filters)` - بحث متقدم
  - Method: `incrementViews($id)` - زيادة عدد المشاهدات

### 3. Backend - Service (اختياري)
- [ ] 3.1 إنشاء `PropertyService.php` (إذا احتجنا منطق معقد)
  - Method: `getAll($filters)` - مع الفلترة
  - Method: `getById($id)` - مع زيادة المشاهدات
  - Method: `getStatistics()` - إحصائيات العقارات

### 4. Backend - Controller
- [ ] 4.1 إنشاء `Admin\PropertyController.php`
  - Method: `index()` - عرض قائمة العقارات (مع فلترة)
  - Method: `show($id)` - عرض تفاصيل عقار
  - Filters: office, property_type, offer_type, status, governorate, district

### 5. Backend - Routes
- [ ] 5.1 إضافة Routes في `routes/web.php`
  ```php
  Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
      Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
      Route::get('/properties/{id}', [PropertyController::class, 'show'])->name('properties.show');
  });
  ```

### 6. Backend - Service Provider
- [ ] 6.1 تسجيل PropertyRepository في `RepositoryServiceProvider.php`

### 7. Frontend - Pages
- [ ] 7.1 إنشاء `Pages/Admin/Property/Index.vue`
  - استخدام AdminLayout
  - PageBreadcrumb
  - ComponentCard مع ShowProperties
  - Filters (مكتب، نوع العقار، نوع العرض، الحالة، المحافظة)

- [ ] 7.2 إنشاء `Pages/Admin/Property/Show.vue`
  - استخدام AdminLayout
  - PageBreadcrumb
  - ComponentCard مع PropertyDetails

### 8. Frontend - Components
- [ ] 8.1 إنشاء `components/admin/property/ShowProperties.vue`
  - جدول العقارات مع:
    - الصورة الرئيسية (thumbnail)
    - رقم الإعلان (reference_number)
    - العنوان
    - نوع العقار
    - نوع العرض
    - السعر
    - المكتب
    - الموقع (محافظة)
    - الحالة (badge ملون)
    - عدد المشاهدات
    - تاريخ النشر
    - الإجراءات (عرض فقط)
  - Pagination
  - Search
  - Filters

- [ ] 8.2 إنشاء `components/admin/property/PropertyDetails.vue`
  - معلومات أساسية:
    - رقم الإعلان
    - العنوان والوصف
    - نوع العقار ونوع العرض
    - السعر (مع badge قابل للتفاوض)
  - معلومات الموقع:
    - المحافظة، المديرية، المنطقة
    - العنوان التفصيلي
    - خريطة (إذا كان latitude/longitude موجود)
  - معلومات الاتصال:
    - اسم جهة الاتصال
    - رقم الهاتف
    - رقم الواتساب (مع زر للتواصل)
  - معلومات المكتب:
    - اسم المكتب (مع رابط)
    - شعار المكتب
    - تقييم المكتب
  - الصور:
    - معرض صور (Image Gallery)
    - الصورة الرئيسية كبيرة
    - باقي الصور كـ thumbnails
  - الإحصائيات:
    - عدد المشاهدات
    - تاريخ النشر
    - آخر تحديث
  - التتبع:
    - تم الإنشاء بواسطة
    - تاريخ الإنشاء

### 9. Frontend - Translations
- [ ] 9.1 إضافة نصوص في `resources/js/locales/ar.json`
  ```json
  "properties": {
    "properties": "العقارات",
    "propertyDetails": "تفاصيل العقار",
    "referenceNumber": "رقم الإعلان",
    "title": "العنوان",
    "description": "الوصف",
    "price": "السعر",
    "priceNegotiable": "قابل للتفاوض",
    "propertyType": "نوع العقار",
    "offerType": "نوع العرض",
    "office": "المكتب",
    "location": "الموقع",
    "contactInfo": "معلومات الاتصال",
    "contactName": "اسم جهة الاتصال",
    "contactPhone": "رقم الهاتف",
    "contactWhatsapp": "رقم الواتساب",
    "images": "الصور",
    "primaryImage": "الصورة الرئيسية",
    "statistics": "الإحصائيات",
    "viewsCount": "عدد المشاهدات",
    "publishedAt": "تاريخ النشر",
    "status": {
      "available": "متاح",
      "reserved": "محجوز",
      "sold": "مباع",
      "rented": "مؤجر"
    },
    "filters": {
      "allOffices": "جميع المكاتب",
      "allPropertyTypes": "جميع أنواع العقارات",
      "allOfferTypes": "جميع أنواع العروض",
      "allStatuses": "جميع الحالات",
      "allGovernorates": "جميع المحافظات"
    }
  }
  ```

### 10. Frontend - Sidebar
- [ ] 10.1 إضافة رابط العقارات في `AppSidebar.vue`
  ```vue
  <SidebarItem
    :href="route('admin.properties.index')"
    icon="building"
    :label="t('menu.properties')"
    :active="$page.url.startsWith('/properties')"
  />
  ```

### 11. Backend - Ziggy Routes
- [ ] 11.1 توليد Ziggy routes
  ```bash
  php artisan ziggy:generate
  ```

## 🎨 تصميم الواجهة

### صفحة القائمة (Index):
```
┌─────────────────────────────────────────────────────────┐
│ العقارات                                                │
├─────────────────────────────────────────────────────────┤
│ [Filters: مكتب | نوع عقار | نوع عرض | حالة | محافظة]   │
├─────────────────────────────────────────────────────────┤
│ [Search]                                    [عرض: 10 ▼] │
├─────────────────────────────────────────────────────────┤
│ صورة | رقم | عنوان | نوع | عرض | سعر | مكتب | حالة | ⚙ │
│ 🏠   | AQ- | شقة   | شقة | بيع | 50M | عقار | متاح | 👁 │
│      | 001 | فاخرة |     |     |     |      |      |    │
├─────────────────────────────────────────────────────────┤
│ عرض 1 إلى 10 من 50 مدخلات        [< 1 2 3 4 5 >]     │
└─────────────────────────────────────────────────────────┘
```

### صفحة التفاصيل (Show):
```
┌─────────────────────────────────────────────────────────┐
│ تفاصيل العقار - AQ-2026-001                            │
├─────────────────────────────────────────────────────────┤
│ ┌─────────────────┐  ┌───────────────────────────────┐ │
│ │  معرض الصور     │  │ معلومات أساسية                │ │
│ │  [صورة كبيرة]   │  │ العنوان: شقة فاخرة...         │ │
│ │  [🖼 🖼 🖼 🖼]    │  │ النوع: شقة | العرض: للبيع     │ │
│ └─────────────────┘  │ السعر: 50,000,000 ريال        │ │
│                      │ قابل للتفاوض ✓                │ │
│ ┌─────────────────┐  └───────────────────────────────┘ │
│ │ معلومات الموقع  │  ┌───────────────────────────────┐ │
│ │ المحافظة: صنعاء │  │ معلومات الاتصال               │ │
│ │ المديرية: التحرير│  │ الاسم: أحمد محمد              │ │
│ │ العنوان: شارع... │  │ الهاتف: 777777777            │ │
│ └─────────────────┘  │ واتساب: [تواصل عبر واتساب] 💬 │ │
│                      └───────────────────────────────┘ │
│ ┌─────────────────────────────────────────────────────┐ │
│ │ معلومات المكتب                                      │ │
│ │ [شعار] مكتب عقار | ⭐⭐⭐⭐⭐ (4.8)                  │ │
│ └─────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────┘
```

## 🧪 الاختبار

### 1. اختبار Backend:
```bash
# في Tinker
php artisan tinker

# اختبار Repository
$repo = app(PropertyRepository::class);
$properties = $repo->all();
$property = $repo->findById(1);
```

### 2. اختبار Frontend:
- اذهب إلى: http://127.0.0.1:8000/properties
- تحقق من عرض القائمة
- اختبر الفلترة والبحث
- اضغط على "عرض" لعقار
- تحقق من عرض جميع التفاصيل
- تحقق من معرض الصور

## 📊 البيانات التجريبية

حالياً لا توجد عقارات في قاعدة البيانات. يمكن:
1. **إنشاء Seeder** لبيانات تجريبية (اختياري)
2. **انتظار Phase 10** (تطبيق الموبايل) حيث ستضاف العقارات من المكاتب

## ⚠️ ملاحظات مهمة

### 1. عرض فقط (Read-Only):
- ❌ لا توجد صفحة إضافة عقار
- ❌ لا توجد صفحة تعديل عقار
- ❌ لا يوجد حذف عقار
- ✅ عرض القائمة فقط
- ✅ عرض التفاصيل فقط

**السبب:** العقارات تُضاف من تطبيق الموبايل (Phase 10)، الإدارة فقط تعرضها

### 2. الصلاحيات:
```php
'properties' => [
    'view' => 'عرض العقارات',
    'view_details' => 'عرض تفاصيل العقار',
]
```

### 3. الفلترة:
- حسب المكتب
- حسب نوع العقار
- حسب نوع العرض
- حسب الحالة (متاح، محجوز، مباع، مؤجر)
- حسب المحافظة
- حسب المديرية (إذا اخترت محافظة)

### 4. البحث:
- في العنوان
- في الوصف
- في رقم الإعلان

### 5. الترتيب:
- الأحدث أولاً (default)
- الأقدم أولاً
- الأعلى سعراً
- الأقل سعراً
- الأكثر مشاهدة

## 🎯 الأولويات

### Must Have (إلزامي):
1. ✅ عرض قائمة العقارات
2. ✅ عرض تفاصيل العقار
3. ✅ معرض الصور
4. ✅ معلومات المكتب
5. ✅ الفلترة الأساسية

### Nice to Have (اختياري):
1. ⏳ خريطة الموقع (Google Maps)
2. ⏳ زر "تواصل عبر واتساب" (يفتح WhatsApp)
3. ⏳ إحصائيات متقدمة
4. ⏳ تصدير القائمة (Excel/PDF)

## 📚 المراجع

- Model: `app/Models/Property.php`
- Model: `app/Models/PropertyImage.php`
- Migration: `2026_05_07_090953_create_properties_table.php`
- Migration: `2026_05_07_091045_create_property_images_table.php`
- Seeder: `PropertyTypesSeeder.php`
- Seeder: `OfferTypesSeeder.php`

## ✅ Checklist

- [ ] Backend - PropertyDTO
- [ ] Backend - PropertyRepository
- [ ] Backend - PropertyController
- [ ] Backend - Routes
- [ ] Backend - Service Provider
- [ ] Frontend - Index.vue
- [ ] Frontend - Show.vue
- [ ] Frontend - ShowProperties.vue
- [ ] Frontend - PropertyDetails.vue
- [ ] Frontend - Translations
- [ ] Frontend - Sidebar Link
- [ ] Backend - Ziggy Routes
- [ ] Testing - Backend
- [ ] Testing - Frontend
- [ ] Documentation

---

**🚀 جاهز للبدء!**
