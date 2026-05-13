# حل مشكلة رفع صور العقارات

## المشكلة
عند محاولة رفع صورة للعقار رقم 1:
```
POST {{base_url}}/api/office/properties/1/images
```

تظهر رسالة الخطأ:
```json
{
  "success": false,
  "message": "العقار غير موجود أو غير مصرح لك بتعديله"
}
```

---

## السبب
بعد التحقق، وجدنا أن:
- ✅ المستخدم `s@gmail.com` موجود ونشط
- ✅ المستخدم مرتبط بالمكتب رقم 10
- ✅ الاشتراك نشط
- ✅ المستخدم لديه صلاحية رفع الصور (دور: owner)
- ✅ العقار رقم 1 موجود
- ❌ **لكن العقار رقم 1 تابع للمكتب رقم 1، وليس المكتب رقم 10**

**النتيجة:** لا يمكنك رفع صور لعقار تابع لمكتب آخر (عزل كامل بين المكاتب).

---

## الحل

### الخيار 1: استخدام عقار تابع لمكتبك ✅

المكتب رقم 10 لديه العقارات التالية:
- **العقار رقم 88**: شقة للبيع في صنعاء
- **العقار رقم 89**: شقة للبيع في شبوة

**استخدم أحد هذه العقارات:**

#### رفع صورة للعقار 88:
```bash
POST {{base_url}}/api/office/properties/88/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

image: [ملف صورة]
is_primary: true
```

#### رفع صورة للعقار 89:
```bash
POST {{base_url}}/api/office/properties/89/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

image: [ملف صورة]
is_primary: true
```

---

### الخيار 2: إنشاء عقار جديد ✅

إذا أردت إنشاء عقار جديد:

#### 1. احصل على البيانات المرجعية:
```bash
# أنواع العقارات
GET {{base_url}}/api/public/property-types

# أنواع العروض
GET {{base_url}}/api/public/offer-types

# المحافظات
GET {{base_url}}/api/public/governorates

# المديريات (مثال: محافظة صنعاء)
GET {{base_url}}/api/public/governorates/1/districts

# المناطق (مثال: مديرية الصافية)
GET {{base_url}}/api/public/districts/1/areas
```

#### 2. أنشئ العقار:
```bash
POST {{base_url}}/api/office/properties
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع - 3 غرف نوم",
  "description": "شقة واسعة في موقع مميز، 3 غرف نوم، 2 حمام، صالة كبيرة",
  "price": 50000000,
  "price_negotiable": true,
  "governorate_id": 1,
  "district_id": 1,
  "area_id": 1,
  "address": "شارع الزبيري، بجوار مول اليمن",
  "latitude": 15.3694,
  "longitude": 44.1910,
  "contact_name": "أحمد محمد",
  "contact_phone": "777111222",
  "contact_whatsapp": "777111222",
  "status": "available"
}
```

**Response:**
```json
{
  "success": true,
  "message": "تم إضافة العقار بنجاح",
  "data": {
    "id": 90,
    "title": "شقة للبيع - 3 غرف نوم",
    "office_id": 10,
    ...
  }
}
```

#### 3. ارفع الصور للعقار الجديد:
```bash
POST {{base_url}}/api/office/properties/90/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

image: [ملف صورة]
is_primary: true
```

---

## التحقق من العقارات التابعة لمكتبك

### عبر API:
```bash
GET {{base_url}}/api/office/properties
Authorization: Bearer YOUR_TOKEN
```

**Response:**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 88,
        "title": "شقة للبيع في صنعاء",
        "office_id": 10,
        ...
      },
      {
        "id": 89,
        "title": "شقة للبيع في شبوة",
        "office_id": 10,
        ...
      }
    ],
    "total": 2
  }
}
```

### عبر السكريبت:
```bash
php check-office-properties.php 10
```

---

## سكريبت التحقق من إمكانية الوصول

تم إنشاء سكريبت للتحقق من إمكانية الوصول لأي عقار:

```bash
php check-property-access.php <property_id> <user_email>
```

**مثال:**
```bash
php check-property-access.php 88 s@gmail.com
```

**Output:**
```
🔍 التحقق من إمكانية الوصول للعقار...
============================================================

1️⃣ التحقق من المستخدم:
   ✅ المستخدم موجود
   - ID: 9
   - الاسم: أحمد محمد المحدث
   - النوع: office_owner
   - الدور: owner
   - Office ID: 10

2️⃣ التحقق من المكتب:
   ✅ المكتب موجود
   - ID: 10
   - الاسم: مكتب شبوة
   - الحالة: active

3️⃣ التحقق من الاشتراك:
   ✅ الاشتراك نشط

4️⃣ التحقق من العقار:
   ✅ العقار موجود
   - ID: 88
   - العنوان: شقة للبيع في صنعاء
   - Office ID: 10
   - الحالة: available

5️⃣ التحقق من الملكية:
   ✅ العقار ينتمي لمكتبك

6️⃣ التحقق من الصلاحيات:
   ✅ صلاحية رفع الصور: موجودة

============================================================
✅ يمكنك رفع صور لهذا العقار!

استخدم هذا الـ endpoint:
POST /api/office/properties/88/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

Body:
image: [ملف صورة]
is_primary: true
============================================================
```

---

## مثال كامل في Postman

### 1. تسجيل الدخول
```
POST {{base_url}}/api/office/login
Content-Type: application/json

{
  "email": "s@gmail.com",
  "password": "123456789"
}
```

**احفظ الـ Token من الـ Response**

---

### 2. عرض عقاراتك
```
GET {{base_url}}/api/office/properties
Authorization: Bearer YOUR_TOKEN
```

**احفظ `id` أحد العقارات**

---

### 3. رفع صورة واحدة
```
POST {{base_url}}/api/office/properties/88/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

image: [اختر ملف صورة من جهازك]
is_primary: true
```

**Response:**
```json
{
  "success": true,
  "message": "تم رفع الصورة بنجاح",
  "data": {
    "id": 1,
    "image_path": "properties/property-88-image-0.jpg",
    "is_primary": true,
    "order": 0
  }
}
```

---

### 4. رفع عدة صور
```
POST {{base_url}}/api/office/properties/88/images/multiple
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

images[0]: [صورة 1]
images[1]: [صورة 2]
images[2]: [صورة 3]
```

**Response:**
```json
{
  "success": true,
  "message": "تم رفع الصور بنجاح",
  "data": [
    {
      "id": 2,
      "image_path": "properties/property-88-image-1.jpg",
      "is_primary": false,
      "order": 1
    },
    {
      "id": 3,
      "image_path": "properties/property-88-image-2.jpg",
      "is_primary": false,
      "order": 2
    },
    {
      "id": 4,
      "image_path": "properties/property-88-image-3.jpg",
      "is_primary": false,
      "order": 3
    }
  ]
}
```

---

### 5. عرض صور العقار
```
GET {{base_url}}/api/office/properties/88/images
Authorization: Bearer YOUR_TOKEN
```

---

### 6. تعيين صورة كرئيسية
```
PATCH {{base_url}}/api/office/properties/88/images/2/primary
Authorization: Bearer YOUR_TOKEN
```

---

### 7. حذف صورة
```
DELETE {{base_url}}/api/office/properties/88/images/3
Authorization: Bearer YOUR_TOKEN
```

---

## ملاحظات مهمة

### 1. العزل بين المكاتب 🔒
- كل مكتب يرى عقاراته فقط
- لا يمكن لمكتب الوصول لعقارات مكتب آخر
- هذا لضمان الأمان والخصوصية

### 2. متطلبات رفع الصور 📸
- الحد الأقصى لحجم الصورة: **5MB**
- الأنواع المسموحة: **jpeg, png, jpg, webp**
- الحد الأقصى لعدد الصور في مرة واحدة: **10 صور**
- يمكن تعيين صورة واحدة فقط كصورة رئيسية

### 3. الصلاحيات 👥
- **Owner**: كل الصلاحيات
- **Manager**: رفع وتعديل وحذف الصور
- **Employee**: رفع وتعديل وحذف الصور
- **Viewer**: عرض فقط (لا يمكنه رفع صور)

### 4. الاشتراك 💳
- يجب أن يكون الاشتراك نشطاً لإضافة عقارات ورفع صور
- إذا انتهى الاشتراك، لن تتمكن من إضافة عقارات جديدة

---

## الملفات المساعدة

### 1. سكريبت التحقق من الوصول
```bash
php check-property-access.php <property_id> <user_email>
```

### 2. سكريبت عرض عقارات المكتب
```bash
php check-office-properties.php <office_id>
```

### 3. التوثيق الشامل
- `docs/PROPERTY-IMAGES-UPLOAD-TROUBLESHOOTING.md` - دليل استكشاف الأخطاء الشامل
- `docs/PROPERTY-IMAGES-SOLUTION.md` - هذا الملف

---

## الخلاصة

✅ **الحل البسيط:**
استخدم العقار رقم **88** أو **89** بدلاً من العقار رقم **1**

```bash
POST {{base_url}}/api/office/properties/88/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

image: [ملف صورة]
is_primary: true
```

---

## التاريخ
- تاريخ المشكلة: 2026-05-13
- تاريخ الحل: 2026-05-13
- المطور: Kiro AI Assistant
