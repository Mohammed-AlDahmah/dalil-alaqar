# تحديث: جميع APIs تحتاج مصادقة

## التاريخ
13 مايو 2026

## القرار
بما أن التطبيق **للمكاتب فقط** (وليس للعامة)، تم اتخاذ قرار بأن **جميع APIs تحتاج مصادقة**.

---

## ❌ قبل التحديث

### Public APIs (بدون مصادقة)
```http
GET /api/public/property-types
GET /api/public/offer-types
GET /api/public/governorates
GET /api/public/governorates/1/districts
GET /api/public/districts/1/neighborhoods
```

**المشكلة:**
- ❌ غير متسق مع باقي التطبيق
- ❌ أي شخص يقدر يطلب البيانات
- ❌ لا يوجد تتبع للاستخدام
- ❌ أمان أقل

---

## ✅ بعد التحديث

### Basic Data APIs (يحتاج Token)
```http
GET /api/office/data/property-types
Authorization: Bearer {{token}}

GET /api/office/data/offer-types
Authorization: Bearer {{token}}

GET /api/office/data/governorates
Authorization: Bearer {{token}}

GET /api/office/data/governorates/1/districts
Authorization: Bearer {{token}}

GET /api/office/data/districts/1/neighborhoods
Authorization: Bearer {{token}}
```

**الفوائد:**
- ✅ متسق مع باقي التطبيق
- ✅ فقط المكاتب المسجلة يمكنها الوصول
- ✅ تتبع كامل للاستخدام
- ✅ أمان أفضل

---

## 🔧 التغييرات المنفذة

### 1. Routes (routes/api.php)

#### قبل:
```php
// Public APIs (بدون مصادقة)
Route::prefix('public')->name('public.')->group(function () {
    Route::get('/governorates', [PublicDataController::class, 'governorates']);
    Route::get('/property-types', [PublicDataController::class, 'propertyTypes']);
    // ...
});
```

#### بعد:
```php
// داخل auth:sanctum middleware
Route::middleware(['auth:sanctum', 'check.office.user'])->group(function () {
    // البيانات الأساسية (محمية - للمكاتب المسجلة فقط)
    Route::prefix('data')->name('data.')->group(function () {
        Route::get('/governorates', [PublicDataController::class, 'governorates']);
        Route::get('/property-types', [PublicDataController::class, 'propertyTypes']);
        // ...
    });
});
```

### 2. Postman Collection

#### التغييرات:
1. ✅ تم تغيير `/api/public` إلى `/api/office/data`
2. ✅ تم إضافة `Authorization: Bearer {{token}}` لجميع الطلبات
3. ✅ تم تحديث الوصف من "Public Data (بدون مصادقة)" إلى "Basic Data (يحتاج Token)"

---

## 📋 الترتيب الجديد للاستخدام

### 1️⃣ تسجيل الدخول
```http
POST /api/office/login
{
  "email": "owner@test.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "token": "1|xxxxxxxxxxxxx"
  }
}
```

### 2️⃣ احفظ الـ Token
```
Token: 1|xxxxxxxxxxxxx
```

### 3️⃣ احصل على البيانات الأساسية
```http
GET /api/office/data/property-types
Authorization: Bearer 1|xxxxxxxxxxxxx
```

### 4️⃣ أنشئ عقار
```http
POST /api/office/properties
Authorization: Bearer 1|xxxxxxxxxxxxx
{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع",
  ...
}
```

---

## 🔐 المصادقة المطلوبة

### جميع APIs تحتاج:
1. ✅ **Token صالح** من تسجيل الدخول
2. ✅ **نوع المستخدم**: `office_owner` أو `office_employee`
3. ✅ **حالة المستخدم**: `is_active = true`
4. ✅ **المكتب**: لديه اشتراك نشط

### الاستثناءات الوحيدة (بدون Token):
- ❌ `/api/office/login`
- ❌ `/api/office/forgot-password`
- ❌ `/api/office/reset-password`

---

## 📊 المقارنة

| الميزة | قبل | بعد |
|-------|-----|-----|
| **الأمان** | ⚠️ متوسط | ✅ عالي |
| **الاتساق** | ❌ مختلف | ✅ موحد |
| **التتبع** | ❌ لا يوجد | ✅ كامل |
| **الوصول** | 🌍 أي شخص | 🔒 مكاتب فقط |
| **URL** | `/api/public/*` | `/api/office/data/*` |

---

## 🚨 Breaking Changes

### للمبرمجين:

#### ❌ لن يعمل:
```http
GET /api/public/property-types
```

#### ✅ الطريقة الصحيحة:
```http
GET /api/office/data/property-types
Authorization: Bearer {{token}}
```

### للتطبيقات الموجودة:

1. **تحديث Base URL:**
   ```javascript
   // قبل
   const url = '/api/public/property-types';
   
   // بعد
   const url = '/api/office/data/property-types';
   ```

2. **إضافة Authorization Header:**
   ```javascript
   fetch(url, {
     headers: {
       'Authorization': `Bearer ${token}`
     }
   });
   ```

---

## ✅ الفوائد

### 1. **أمان أفضل**
- فقط المكاتب المسجلة يمكنها الوصول
- لا يمكن لأي شخص طلب البيانات

### 2. **تتبع كامل**
- نعرف من استخدم أي API
- نقدر نحلل الاستخدام
- نقدر نحد الطلبات (Rate Limiting)

### 3. **اتساق**
- كل API بنفس الطريقة
- لا يوجد استثناءات
- سهل الفهم للمبرمجين

### 4. **بساطة**
- لا حاجة لـ Public vs Private routes
- كل شيء في مكان واحد
- أسهل في الصيانة

---

## 🎯 الخلاصة

```
✅ جميع APIs تحتاج Token
✅ للمكاتب المسجلة فقط
✅ أمان أفضل
✅ تتبع كامل
✅ متسق مع باقي التطبيق
```

---

## 📚 ملفات ذات صلة

- `routes/api.php` - تم تحديث Routes
- `Aqar-Office-API-v2.2.postman_collection.json` - Collection محدث
- `docs/POSTMAN-REORGANIZATION.md` - تنظيم Collection
- `docs/HOW-TO-CREATE-PROPERTY.md` - دليل إنشاء عقار (يحتاج تحديث)
- `docs/QUICK-START-API.md` - دليل البداية السريع (يحتاج تحديث)
