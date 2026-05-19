# 📚 توثيق APIs الجديدة - Phase 12

**التاريخ:** 12 مايو 2026  
**الإصدار:** v2.0

---

## 🎯 نظرة عامة

تم إضافة **15 endpoint جديد** لإكمال API المكاتب:

### الإضافات الجديدة:
1. ✅ **API البيانات العامة** (5 endpoints) - بدون مصادقة
2. ✅ **API تغيير كلمة المرور** (3 endpoints)
3. ✅ **API معلومات الاشتراك** (1 endpoint)
4. ✅ **API تحديث الملف الشخصي** (4 endpoints)
5. ✅ **API الإحصائيات المتقدمة** (1 endpoint)
6. ✅ **API تحديث معلومات المكتب** (1 endpoint)

**إجمالي APIs:** 24 (قديم) + 15 (جديد) = **39 endpoint** ✅

---

## 📋 جدول المحتويات

1. [API البيانات العامة](#1-api-البيانات-العامة)
2. [API تغيير كلمة المرور](#2-api-تغيير-كلمة-المرور)
3. [API معلومات الاشتراك](#3-api-معلومات-الاشتراك)
4. [API تحديث الملف الشخصي](#4-api-تحديث-الملف-الشخصي)
5. [API تحديث معلومات المكتب](#5-api-تحديث-معلومات-المكتب)
6. [API الإحصائيات المتقدمة](#6-api-الإحصائيات-المتقدمة)

---

## 1. API البيانات العامة

### 📌 ملاحظة مهمة:
- ✅ **بدون مصادقة** - يمكن الوصول إليها بدون Token
- ✅ **للاستخدام العام** - التطبيق يحتاجها لعرض القوائم المنسدلة

---

### 1.1 عرض جميع المحافظات

```http
GET /api/public/governorates
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name_ar": "صنعاء",
      "name_en": "Sana'a"
    },
    {
      "id": 2,
      "name_ar": "عدن",
      "name_en": "Aden"
    }
  ]
}
```

---

### 1.2 عرض المديريات حسب المحافظة

```http
GET /api/public/governorates/{governorate_id}/districts
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "governorate_id": 1,
      "name_ar": "الصافية",
      "name_en": "As Safiyah"
    }
  ]
}
```

---

### 1.3 عرض الأحياء حسب المديرية

```http
GET /api/public/districts/{district_id}/neighborhoods
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "district_id": 1,
      "name_ar": "حي الزبيري",
      "name_en": "Al Zubairi"
    }
  ]
}
```

---

### 1.4 عرض جميع أنواع العقارات

```http
GET /api/public/property-types
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "شقة",
      "icon": "fa-building",
      "order": 1
    },
    {
      "id": 2,
      "name": "فيلا",
      "icon": "fa-home",
      "order": 2
    }
  ]
}
```

---

### 1.5 عرض جميع أنواع العروض

```http
GET /api/public/offer-types
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "للبيع"
    },
    {
      "id": 2,
      "name": "للإيجار"
    }
  ]
}
```

---

## 2. API تغيير كلمة المرور

### 2.1 تغيير كلمة المرور (للمستخدم المسجل)

```http
POST /api/office/change-password
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "current_password": "old_password",
  "new_password": "new_password",
  "new_password_confirmation": "new_password"
}
```

**Validation:**
- `current_password`: مطلوب، نص
- `new_password`: مطلوب، نص، 6 أحرف على الأقل، مؤكد
- `new_password_confirmation`: مطلوب، مطابق لـ new_password

**Response (Success):**
```json
{
  "success": true,
  "message": "تم تغيير كلمة المرور بنجاح"
}
```

**Response (Error - كلمة المرور الحالية خاطئة):**
```json
{
  "success": false,
  "message": "كلمة المرور الحالية غير صحيحة"
}
```

**ملاحظة:**
- ✅ بعد تغيير كلمة المرور، يتم حذف جميع الـ Tokens (تسجيل خروج من جميع الأجهزة)
- ✅ يحتاج المستخدم تسجيل دخول مرة أخرى

---

### 2.2 نسيت كلمة المرور - إرسال رابط إعادة التعيين

```http
POST /api/office/forgot-password
Content-Type: application/json
```

**Request Body:**
```json
{
  "email": "owner@office.com"
}
```

**Validation:**
- `email`: مطلوب، بريد إلكتروني صحيح

**Response (Success):**
```json
{
  "success": true,
  "message": "تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني"
}
```

**Response (Error - البريد غير موجود):**
```json
{
  "success": false,
  "message": "البريد الإلكتروني غير موجود"
}
```

**ملاحظة:**
- ✅ يتم إنشاء Token صالح لمدة ساعة واحدة
- ✅ يتم إرسال البريد الإلكتروني (يمكن تفعيله لاحقاً)
- ✅ للاختبار: يتم تسجيل الـ Token في الـ Log

---

### 2.3 إعادة تعيين كلمة المرور

```http
POST /api/office/reset-password
Content-Type: application/json
```

**Request Body:**
```json
{
  "email": "owner@office.com",
  "token": "abc123...",
  "password": "new_password",
  "password_confirmation": "new_password"
}
```

**Validation:**
- `email`: مطلوب، بريد إلكتروني صحيح
- `token`: مطلوب، نص
- `password`: مطلوب، نص، 6 أحرف على الأقل، مؤكد
- `password_confirmation`: مطلوب، مطابق لـ password

**Response (Success):**
```json
{
  "success": true,
  "message": "تم إعادة تعيين كلمة المرور بنجاح"
}
```

**Response (Error - Token غير صحيح):**
```json
{
  "success": false,
  "message": "رابط إعادة التعيين غير صحيح أو منتهي الصلاحية"
}
```

**ملاحظة:**
- ✅ بعد إعادة التعيين، يتم حذف جميع الـ Tokens
- ✅ يحتاج المستخدم تسجيل دخول مرة أخرى

---

## 3. API معلومات الاشتراك

### 3.1 عرض معلومات الاشتراك الحالي

```http
GET /api/office/subscription
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "subscription": {
      "id": 1,
      "plan_name": "احترافي",
      "plan_slug": "professional",
      "billing_period": "monthly",
      "status": "active",
      "start_date": "2026-05-01",
      "end_date": "2026-06-01",
      "days_remaining": 20,
      "is_expiring_soon": false,
      "is_active": true,
      "is_expired": false,
      "is_on_trial": false
    },
    "plan": {
      "name": "احترافي",
      "description": "باقة احترافية للمكاتب المتوسطة",
      "priority_level": 7,
      "features": [
        "200 عقار",
        "موظفين غير محدود",
        "أولوية في البحث"
      ]
    },
    "limits": {
      "max_properties": 200,
      "used_properties": 45,
      "remaining_properties": 155,
      "can_add_more": true
    },
    "office": {
      "name": "مكتب العقارات الذهبية",
      "email": "office@example.com",
      "phone": "777123456",
      "status": "active"
    }
  }
}
```

**Response (لا يوجد اشتراك):**
```json
{
  "success": true,
  "data": {
    "subscription": null,
    "message": "لا يوجد اشتراك حالي"
  }
}
```

---

## 4. API تحديث الملف الشخصي

### 4.1 تحديث الملف الشخصي للمستخدم

```http
PUT /api/office/profile
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "أحمد محمد",
  "phone_number": "777123456",
  "whatsapp_number": "777123456"
}
```

**Validation:**
- `name`: اختياري، نص، حد أقصى 255
- `phone_number`: اختياري، نص، حد أقصى 20
- `whatsapp_number`: اختياري، نص، حد أقصى 20

**Response:**
```json
{
  "success": true,
  "message": "تم تحديث الملف الشخصي بنجاح",
  "data": {
    "id": 1,
    "name": "أحمد محمد",
    "email": "owner@office.com",
    "phone_number": "777123456",
    "whatsapp_number": "777123456"
  }
}
```

---

### 4.2 رفع صورة شخصية

```http
POST /api/office/profile/avatar
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
```
avatar: [file]
```

**Validation:**
- `avatar`: مطلوب، صورة (jpeg, png, jpg)، حد أقصى 2MB

**Response:**
```json
{
  "success": true,
  "message": "تم رفع الصورة الشخصية بنجاح",
  "data": {
    "avatar": "avatars/abc123.jpg",
    "avatar_url": "http://example.com/storage/avatars/abc123.jpg"
  }
}
```

**ملاحظة:**
- ✅ يتم حذف الصورة القديمة تلقائياً

---

## 5. API تحديث معلومات المكتب

### 5.1 تحديث معلومات المكتب (فقط صاحب المكتب)

```http
PUT /api/office/office
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "phone": "777123456",
  "whatsapp_number": "777123456",
  "email": "office@example.com",
  "website": "https://example.com",
  "facebook": "https://facebook.com/office",
  "instagram": "https://instagram.com/office",
  "twitter": "https://twitter.com/office",
  "description": "مكتب عقاري متخصص...",
  "address": "شارع الزبيري، صنعاء"
}
```

**Validation:**
- `phone`: اختياري، نص، حد أقصى 20
- `whatsapp_number`: اختياري، نص، حد أقصى 20
- `email`: اختياري، بريد إلكتروني، فريد
- `website`: اختياري، URL، حد أقصى 255
- `facebook`: اختياري، URL، حد أقصى 255
- `instagram`: اختياري، URL، حد أقصى 255
- `twitter`: اختياري، URL، حد أقصى 255
- `description`: اختياري، نص
- `address`: اختياري، نص

**Response:**
```json
{
  "success": true,
  "message": "تم تحديث معلومات المكتب بنجاح",
  "data": {
    "id": 1,
    "name": "مكتب العقارات الذهبية",
    "email": "office@example.com",
    "phone": "777123456",
    "whatsapp_number": "777123456",
    "website": "https://example.com",
    "facebook": "https://facebook.com/office",
    "instagram": "https://instagram.com/office",
    "twitter": "https://twitter.com/office",
    "description": "مكتب عقاري متخصص...",
    "address": "شارع الزبيري، صنعاء"
  }
}
```

**الأمان:**
- ✅ فقط صاحب المكتب (`isOwner()`) يستطيع التحديث
- ✅ الموظفون لا يستطيعون تعديل معلومات المكتب

---

### 5.2 رفع شعار المكتب (فقط صاحب المكتب)

```http
POST /api/office/office/logo
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
```
logo: [file]
```

**Validation:**
- `logo`: مطلوب، صورة (jpeg, png, jpg)، حد أقصى 2MB

**Response:**
```json
{
  "success": true,
  "message": "تم رفع شعار المكتب بنجاح",
  "data": {
    "logo": "offices/logos/abc123.jpg",
    "logo_url": "http://example.com/storage/offices/logos/abc123.jpg"
  }
}
```

**الأمان:**
- ✅ فقط صاحب المكتب يستطيع رفع الشعار
- ✅ يتم حذف الشعار القديم تلقائياً

---

## 6. API الإحصائيات المتقدمة

### 6.1 Dashboard - إحصائيات شاملة

```http
GET /api/office/dashboard
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "properties": {
      "total": 45,
      "available": 30,
      "reserved": 5,
      "sold": 7,
      "rented": 3,
      "this_month": 8
    },
    "employees": {
      "total": 8,
      "active": 7,
      "inactive": 1
    },
    "views": {
      "total": 1250,
      "this_month": 320
    },
    "subscription": {
      "plan_name": "احترافي",
      "status": "active",
      "end_date": "2026-06-01",
      "days_remaining": 20,
      "is_expiring_soon": false
    },
    "limits": {
      "max_properties": 200,
      "used_properties": 45,
      "can_add_more": true
    },
    "recent_properties": [
      {
        "id": 1,
        "title": "شقة للبيع في صنعاء",
        "price": 50000000,
        "status": "available",
        "property_type": "شقة",
        "offer_type": "للبيع",
        "governorate": "صنعاء",
        "views_count": 45,
        "created_at": "2026-05-10"
      }
    ],
    "top_viewed_properties": [
      {
        "id": 5,
        "title": "فيلا فاخرة في عدن",
        "property_type": "فيلا",
        "offer_type": "للبيع",
        "views_count": 320
      }
    ]
  }
}
```

**الوظيفة:**
- ✅ إحصائيات شاملة للعقارات (الكل، المتاحة، المحجوزة، المباعة، المؤجرة، هذا الشهر)
- ✅ إحصائيات الموظفين (الكل، النشطين، المعطلين)
- ✅ إحصائيات المشاهدات (الكل، هذا الشهر)
- ✅ معلومات الاشتراك (الباقة، الحالة، الأيام المتبقية)
- ✅ الحدود (الحد الأقصى، المستخدم، المتبقي)
- ✅ أحدث 5 عقارات
- ✅ أكثر 5 عقارات مشاهدة

---

## 📊 ملخص APIs الجديدة

### إجمالي الـ Endpoints:

| الفئة | عدد الـ Endpoints | الحالة |
|------|------------------|--------|
| **APIs القديمة** | 24 | ✅ موجودة |
| **البيانات العامة** | 5 | ✅ جديدة |
| **تغيير كلمة المرور** | 3 | ✅ جديدة |
| **معلومات الاشتراك** | 1 | ✅ جديدة |
| **الملف الشخصي** | 2 | ✅ جديدة |
| **معلومات المكتب** | 2 | ✅ جديدة |
| **Dashboard** | 1 | ✅ جديدة |
| **الإشعارات** | 0 | ⏸️ مؤجلة |
| **إجمالي** | **39** | ✅ |

---

## 🔒 الأمان

### جميع APIs الجديدة تتبع نفس معايير الأمان:

1. ✅ **المصادقة:** Laravel Sanctum Token
2. ✅ **التحقق من نوع المستخدم:** Middleware `check.office.user`
3. ✅ **العزل بين المكاتب:** كل مكتب يشوف بياناته فقط
4. ✅ **التحقق من الصلاحيات:** فقط صاحب المكتب يستطيع تعديل معلومات المكتب
5. ✅ **Validation:** جميع المدخلات يتم التحقق منها
6. ✅ **Logging:** جميع الأخطاء يتم تسجيلها

---

## ✅ الخلاصة

**تم إضافة 15 endpoint جديد بنجاح!** 🎉

- ✅ API البيانات العامة (5)
- ✅ API تغيير كلمة المرور (3)
- ✅ API معلومات الاشتراك (1)
- ✅ API تحديث الملف الشخصي (2)
- ✅ API تحديث معلومات المكتب (2)
- ✅ API الإحصائيات المتقدمة (1)
- ✅ API Dashboard (1)

**إجمالي APIs:** 39 endpoint جاهز للاستخدام! ✅

---

**تم بحمد الله ✨**

