# 📚 API المكاتب - التوثيق الكامل

**التاريخ:** 12 مايو 2026  
**الإصدار:** Phase 11 - مكتمل

---

## 🎯 نظرة عامة

هذا API يسمح للمكاتب بإدارة عقاراتها وموظفيها من تطبيق الموبايل.

### الميزات الرئيسية:
- ✅ **إدارة الموظفين** - إضافة، تعديل، حذف، تفعيل/تعطيل
- ✅ **إدارة العقارات** - CRUD كامل
- ✅ **إدارة الصور** - رفع، حذف، ترتيب، تعيين رئيسية
- ✅ **الإحصائيات** - عقارات، موظفين
- ✅ **الأمان** - عزل كامل بين المكاتب

---

## 🔐 المصادقة

جميع الـ endpoints تحتاج مصادقة عبر **Laravel Sanctum Token**.

### الحصول على Token:

```http
POST /api/office/login
Content-Type: application/json

{
  "email": "owner@office.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "تم تسجيل الدخول بنجاح",
  "data": {
    "token": "1|abc123...",
    "user": {
      "id": 1,
      "name": "محمد أحمد",
      "email": "owner@office.com",
      "user_type": "office_owner",
      "role": "owner",
      "office": {
        "id": 1,
        "name": "مكتب العقارات الذهبية"
      }
    }
  }
}
```

### استخدام Token:

```http
Authorization: Bearer 1|abc123...
```

---

## 📋 الأدوار والصلاحيات

| الدور | الصلاحيات |
|------|-----------|
| **owner** | كل الصلاحيات (موظفين + عقارات + صور) |
| **manager** | موظفين + عقارات + صور |
| **employee** | عقارات + صور فقط |
| **viewer** | عرض فقط |

---

## 🔌 API Endpoints

### 1. المصادقة

#### تسجيل الدخول
```http
POST /api/office/login
```

#### تسجيل الخروج
```http
POST /api/office/logout
Authorization: Bearer {token}
```

#### معلومات المستخدم الحالي
```http
GET /api/office/user
Authorization: Bearer {token}
```

---

### 2. إدارة الموظفين

#### عرض قائمة الموظفين
```http
GET /api/office/employees?per_page=15
Authorization: Bearer {token}
```

#### إضافة موظف
```http
POST /api/office/employees
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "أحمد علي",
  "email": "ahmed@office.com",
  "password": "123456",
  "phone_number": "777123456",
  "role": "employee"
}
```

#### تفاصيل موظف
```http
GET /api/office/employees/{id}
Authorization: Bearer {token}
```

#### تحديث موظف
```http
PUT /api/office/employees/{id}
Authorization: Bearer {token}
```

#### حذف موظف
```http
DELETE /api/office/employees/{id}
Authorization: Bearer {token}
```

#### تفعيل/تعطيل موظف
```http
PATCH /api/office/employees/{id}/toggle-status
Authorization: Bearer {token}
```

#### إحصائيات الموظفين
```http
GET /api/office/employees/stats
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "total": 10,
    "active": 8,
    "inactive": 2,
    "can_add_more": true
  }
}
```

---

### 3. إدارة العقارات

#### عرض قائمة العقارات
```http
GET /api/office/properties?per_page=15
Authorization: Bearer {token}
```

**Query Parameters:**
- `per_page` - عدد النتائج (افتراضي: 15)
- `search` - البحث في العنوان/الوصف
- `property_type_id` - نوع العقار
- `offer_type_id` - نوع العرض
- `status` - الحالة (available, reserved, sold, rented)
- `governorate_id` - المحافظة
- `district_id` - المديرية
- `neighborhood_id` - الحي
- `price_min` - السعر الأدنى
- `price_max` - السعر الأعلى

**Response:**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "title": "شقة للبيع في صنعاء",
        "description": "شقة دور ثاني، 150 متر...",
        "price": 50000000,
        "status": "available",
        "property_type_name": "شقة",
        "offer_type_name": "للبيع",
        "governorate_name": "صنعاء",
        "primary_image": "properties/images/abc123.jpg",
        "views_count": 45,
        "created_at": "2026-05-12 10:00:00"
      }
    ],
    "total": 25,
    "per_page": 15
  }
}
```

#### إضافة عقار
```http
POST /api/office/properties
Authorization: Bearer {token}
Content-Type: application/json

{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع في صنعاء",
  "description": "شقة دور ثاني، 150 متر، 3 غرف نوم، 2 حمام...",
  "price": 50000000,
  "price_negotiable": true,
  "governorate_id": 1,
  "district_id": 5,
  "neighborhood_id": 12,
  "address": "شارع الزبيري، بجوار مسجد الصالح",
  "latitude": 15.3694,
  "longitude": 44.1910,
  "contact_name": "أحمد",
  "contact_phone": "777123456",
  "contact_whatsapp": "777123456",
  "status": "available"
}
```

**Validation:**
- `property_type_id` - مطلوب، موجود
- `offer_type_id` - مطلوب، موجود
- `title` - مطلوب، نص، حد أقصى 255
- `description` - مطلوب، نص
- `price` - مطلوب، رقم، أكبر من 0
- `governorate_id` - مطلوب، موجود
- `contact_name` - مطلوب
- `contact_phone` - مطلوب

**Response:**
```json
{
  "success": true,
  "message": "تم إضافة العقار بنجاح",
  "data": {
    "id": 1,
    "title": "شقة للبيع في صنعاء",
    "reference_number": "AQ-2026-001",
    ...
  }
}
```

**Errors:**
```json
// الاشتراك غير نشط
{
  "success": false,
  "message": "الاشتراك غير نشط. يرجى تجديد الاشتراك لإضافة عقارات."
}

// تجاوز الحد الأقصى
{
  "success": false,
  "message": "تم الوصول للحد الأقصى من العقارات. قم بترقية الباقة للمزيد."
}
```

#### تفاصيل عقار
```http
GET /api/office/properties/{id}
Authorization: Bearer {token}
```

#### تحديث عقار
```http
PUT /api/office/properties/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "شقة للبيع في صنعاء - محدث",
  "price": 55000000,
  ...
}
```

#### حذف عقار
```http
DELETE /api/office/properties/{id}
Authorization: Bearer {token}
```

#### تحديث حالة العقار
```http
PATCH /api/office/properties/{id}/status
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "sold"
}
```

**الحالات المتاحة:**
- `available` - متاح
- `reserved` - محجوز
- `sold` - مباع
- `rented` - مؤجر

#### إحصائيات العقارات
```http
GET /api/office/properties/stats
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "total": 25,
    "available": 15,
    "reserved": 5,
    "sold": 3,
    "rented": 2
  }
}
```

---

### 4. إدارة صور العقارات

#### عرض صور عقار
```http
GET /api/office/properties/{property_id}/images
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "image_path": "properties/images/abc123.jpg",
      "is_primary": true,
      "order": 1
    },
    {
      "id": 2,
      "image_path": "properties/images/def456.jpg",
      "is_primary": false,
      "order": 2
    }
  ]
}
```

#### رفع صورة واحدة
```http
POST /api/office/properties/{property_id}/images
Authorization: Bearer {token}
Content-Type: multipart/form-data

image: [file]
is_primary: false
```

**Validation:**
- `image` - مطلوب، صورة (jpeg, png, jpg, webp)، حد أقصى 5MB
- `is_primary` - اختياري، boolean

**Response:**
```json
{
  "success": true,
  "message": "تم رفع الصورة بنجاح",
  "data": {
    "id": 3,
    "image_path": "properties/images/ghi789.jpg",
    "is_primary": false,
    "order": 3
  }
}
```

#### رفع عدة صور
```http
POST /api/office/properties/{property_id}/images/multiple
Authorization: Bearer {token}
Content-Type: multipart/form-data

images[]: [file1]
images[]: [file2]
images[]: [file3]
```

**Validation:**
- `images` - مطلوب، array، حد أدنى 1، حد أقصى 10
- `images.*` - مطلوب، صورة، حد أقصى 5MB

**Response:**
```json
{
  "success": true,
  "message": "تم رفع الصور بنجاح",
  "data": [
    {
      "id": 4,
      "image_path": "properties/images/img1.jpg",
      "is_primary": false,
      "order": 4
    },
    {
      "id": 5,
      "image_path": "properties/images/img2.jpg",
      "is_primary": false,
      "order": 5
    }
  ]
}
```

#### تعيين صورة كرئيسية
```http
PATCH /api/office/properties/{property_id}/images/{image_id}/primary
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "تم تعيين الصورة كرئيسية بنجاح"
}
```

#### حذف صورة
```http
DELETE /api/office/properties/{property_id}/images/{image_id}
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "تم حذف الصورة بنجاح"
}
```

#### إعادة ترتيب الصور
```http
POST /api/office/properties/{property_id}/images/reorder
Authorization: Bearer {token}
Content-Type: application/json

{
  "image_ids": [3, 1, 2, 5, 4]
}
```

**Response:**
```json
{
  "success": true,
  "message": "تم إعادة ترتيب الصور بنجاح"
}
```

---

## 🔒 الأمان والعزل

### 1. التحقق من الاشتراك
```php
// قبل إضافة عقار:
if (!$office->hasActiveSubscription()) {
    return error('الاشتراك غير نشط');
}

// قبل إضافة عقار - التحقق من الحد:
if (!$office->canAddProperty()) {
    return error('تم الوصول للحد الأقصى');
}
```

### 2. التحقق من الصلاحيات
```php
// فقط من لديه صلاحية:
if (!auth()->user()->hasPermission('properties.create')) {
    return error('غير مصرح');
}
```

### 3. العزل بين المكاتب
```php
// كل مكتب يشوف عقاراته فقط:
$office = auth()->user()->office;
$properties = Property::where('office_id', $office->id)->get();

// ✅ صحيح: نستخدم office_id من المستخدم
// ❌ خطأ: نستخدم office_id من الـ Request
```

---

## 📱 أمثلة الاستخدام

### مثال 1: إضافة عقار مع صور (JavaScript)

```javascript
// 1. تسجيل الدخول
const loginResponse = await fetch('/api/office/login', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    email: 'owner@office.com',
    password: 'password'
  })
});
const { data: { token } } = await loginResponse.json();

// 2. إضافة عقار
const propertyResponse = await fetch('/api/office/properties', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    property_type_id: 1,
    offer_type_id: 1,
    title: 'شقة للبيع في صنعاء',
    description: 'شقة دور ثاني، 150 متر...',
    price: 50000000,
    governorate_id: 1,
    contact_name: 'أحمد',
    contact_phone: '777123456'
  })
});
const { data: property } = await propertyResponse.json();

// 3. رفع الصور
const formData = new FormData();
formData.append('images[]', imageFile1);
formData.append('images[]', imageFile2);
formData.append('images[]', imageFile3);

await fetch(`/api/office/properties/${property.id}/images/multiple`, {
  method: 'POST',
  headers: { 'Authorization': `Bearer ${token}` },
  body: formData
});
```

### مثال 2: عرض العقارات مع فلاتر (Flutter/Dart)

```dart
Future<List<Property>> getProperties({
  String? search,
  int? propertyTypeId,
  String? status,
}) async {
  final queryParams = {
    'per_page': '20',
    if (search != null) 'search': search,
    if (propertyTypeId != null) 'property_type_id': propertyTypeId.toString(),
    if (status != null) 'status': status,
  };

  final uri = Uri.parse('$baseUrl/api/office/properties')
      .replace(queryParameters: queryParams);

  final response = await http.get(
    uri,
    headers: {
      'Authorization': 'Bearer $token',
      'Accept': 'application/json',
    },
  );

  if (response.statusCode == 200) {
    final data = json.decode(response.body);
    return (data['data']['data'] as List)
        .map((e) => Property.fromJson(e))
        .toList();
  } else {
    throw Exception('فشل تحميل العقارات');
  }
}
```

---

## ⚠️ رموز الأخطاء

| الكود | المعنى | السبب |
|------|--------|-------|
| 200 | نجاح | العملية تمت بنجاح |
| 201 | تم الإنشاء | تم إنشاء المورد بنجاح |
| 401 | غير مصادق | Token غير صحيح أو منتهي |
| 403 | محظور | غير مصرح بالعملية |
| 404 | غير موجود | المورد غير موجود |
| 422 | خطأ في البيانات | البيانات المرسلة غير صحيحة |
| 500 | خطأ في الخادم | خطأ داخلي |

---

## 📊 ملخص الـ Endpoints

```
المصادقة:
├── POST   /api/office/login
├── POST   /api/office/logout
└── GET    /api/office/user

الموظفين:
├── GET    /api/office/employees
├── POST   /api/office/employees
├── GET    /api/office/employees/stats
├── GET    /api/office/employees/{id}
├── PUT    /api/office/employees/{id}
├── DELETE /api/office/employees/{id}
└── PATCH  /api/office/employees/{id}/toggle-status

العقارات:
├── GET    /api/office/properties
├── POST   /api/office/properties
├── GET    /api/office/properties/stats
├── GET    /api/office/properties/{id}
├── PUT    /api/office/properties/{id}
├── DELETE /api/office/properties/{id}
└── PATCH  /api/office/properties/{id}/status

الصور:
├── GET    /api/office/properties/{id}/images
├── POST   /api/office/properties/{id}/images
├── POST   /api/office/properties/{id}/images/multiple
├── POST   /api/office/properties/{id}/images/reorder
├── PATCH  /api/office/properties/{id}/images/{image_id}/primary
└── DELETE /api/office/properties/{id}/images/{image_id}
```

**إجمالي: 24 endpoint** ✅

---

**✅ API كامل وجاهز للاستخدام!**
