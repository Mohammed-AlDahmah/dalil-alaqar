# استكشاف أخطاء رفع صور العقارات

## المشكلة
عند محاولة رفع صورة لعقار عبر API:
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

## الأسباب المحتملة

### 1. العقار غير موجود
العقار برقم `1` غير موجود في قاعدة البيانات.

**الحل:**
- تحقق من وجود العقار:
```bash
php artisan tinker
>>> App\Models\Property::find(1)
```

- إذا لم يكن موجوداً، أنشئ عقار جديد أولاً عبر:
```
POST {{base_url}}/api/office/properties
```

---

### 2. العقار لا ينتمي لمكتبك
العقار موجود لكنه تابع لمكتب آخر، وليس للمكتب الذي أنت مسجل دخول به.

**التحقق:**
```bash
php artisan tinker
>>> $property = App\Models\Property::find(1);
>>> echo "Property Office ID: " . $property->office_id;
>>> $user = App\Models\User::where('email', 'YOUR_EMAIL')->first();
>>> echo "Your Office ID: " . $user->office_id;
```

**الحل:**
- استخدم عقار تابع لمكتبك
- أو أنشئ عقار جديد لمكتبك

---

### 3. المستخدم غير مرتبط بمكتب
المستخدم المسجل دخوله ليس لديه `office_id`.

**التحقق:**
```bash
php artisan tinker
>>> $user = App\Models\User::where('email', 'YOUR_EMAIL')->first();
>>> echo $user->office_id ?? 'NULL';
```

**الحل:**
- تأكد من أن المستخدم من نوع `office_owner` أو `office_employee`
- تأكد من أن `office_id` موجود وليس NULL

---

### 4. المستخدم ليس لديه صلاحية رفع الصور
المستخدم ليس لديه صلاحية `images.upload`.

**التحقق:**
```bash
php artisan tinker
>>> $user = App\Models\User::where('email', 'YOUR_EMAIL')->first();
>>> echo $user->hasPermission('images.upload') ? 'Yes' : 'No';
```

**الحل:**
- تأكد من أن دور المستخدم (`role`) هو أحد التالي:
  - `owner` - كل الصلاحيات
  - `manager` - يشمل `images.upload`
  - `employee` - يشمل `images.upload`
- دور `viewer` لا يمكنه رفع الصور

---

## خطوات استكشاف الأخطاء

### الخطوة 1: تحقق من تسجيل الدخول
```bash
GET {{base_url}}/api/office/user
Authorization: Bearer YOUR_TOKEN
```

**يجب أن يرجع:**
```json
{
  "success": true,
  "data": {
    "id": 9,
    "name": "صاحب المكتب",
    "email": "owner@test.com",
    "user_type": "office_owner",
    "role": "owner",
    "office_id": 10,
    "office": {
      "id": 10,
      "name": "مكتب العقارات"
    }
  }
}
```

**تحقق من:**
- ✅ `office_id` موجود وليس NULL
- ✅ `office` موجود
- ✅ `user_type` هو `office_owner` أو `office_employee`
- ✅ `role` هو `owner`, `manager`, أو `employee`

---

### الخطوة 2: تحقق من وجود العقار
```bash
GET {{base_url}}/api/office/properties/1
Authorization: Bearer YOUR_TOKEN
```

**إذا كان العقار موجوداً وتابع لمكتبك:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "شقة للبيع",
    "office_id": 10,
    ...
  }
}
```

**إذا لم يكن موجوداً أو غير تابع لمكتبك:**
```json
{
  "success": false,
  "message": "العقار غير موجود"
}
```

---

### الخطوة 3: أنشئ عقار جديد (إذا لزم الأمر)
```bash
POST {{base_url}}/api/office/properties
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "property_type_id": 1,
  "offer_type_id": 1,
  "title": "شقة للبيع في صنعاء",
  "description": "شقة واسعة 3 غرف نوم",
  "price": 50000000,
  "price_negotiable": true,
  "governorate_id": 1,
  "district_id": 1,
  "area_id": 1,
  "address": "شارع الزبيري",
  "contact_name": "أحمد محمد",
  "contact_phone": "777111222",
  "contact_whatsapp": "777111222",
  "status": "available"
}
```

**سيرجع:**
```json
{
  "success": true,
  "message": "تم إضافة العقار بنجاح",
  "data": {
    "id": 26,
    "title": "شقة للبيع في صنعاء",
    "office_id": 10,
    ...
  }
}
```

**احفظ `id` العقار الجديد!**

---

### الخطوة 4: ارفع الصورة
```bash
POST {{base_url}}/api/office/properties/26/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

image: [ملف صورة]
is_primary: true
```

**يجب أن يرجع:**
```json
{
  "success": true,
  "message": "تم رفع الصورة بنجاح",
  "data": {
    "id": 1,
    "image_path": "properties/property-26-image-0.jpg",
    "is_primary": true,
    "order": 0
  }
}
```

---

## الحقول المطلوبة لإنشاء عقار

### حقول إلزامية:
- `property_type_id` - نوع العقار (شقة، فيلا، أرض، إلخ)
- `offer_type_id` - نوع العرض (بيع، إيجار)
- `title` - عنوان العقار
- `description` - وصف العقار
- `price` - السعر
- `governorate_id` - المحافظة
- `contact_name` - اسم جهة الاتصال
- `contact_phone` - رقم الهاتف

### حقول اختيارية:
- `price_negotiable` - قابل للتفاوض (boolean)
- `district_id` - المديرية
- `area_id` - المنطقة
- `address` - العنوان التفصيلي
- `latitude` - خط العرض
- `longitude` - خط الطول
- `contact_whatsapp` - رقم الواتساب
- `status` - الحالة (available, reserved, sold, rented)

---

## الحصول على البيانات المرجعية

### 1. أنواع العقارات
```bash
GET {{base_url}}/api/public/property-types
```

**مثال:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "شقة"},
    {"id": 2, "name": "فيلا"},
    {"id": 3, "name": "أرض"},
    {"id": 4, "name": "محل تجاري"}
  ]
}
```

### 2. أنواع العروض
```bash
GET {{base_url}}/api/public/offer-types
```

**مثال:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name": "بيع"},
    {"id": 2, "name": "إيجار"}
  ]
}
```

### 3. المحافظات
```bash
GET {{base_url}}/api/public/governorates
```

**مثال:**
```json
{
  "success": true,
  "data": [
    {"id": 1, "name_ar": "صنعاء"},
    {"id": 2, "name_ar": "عدن"},
    {"id": 3, "name_ar": "تعز"}
  ]
}
```

### 4. المديريات (حسب المحافظة)
```bash
GET {{base_url}}/api/public/governorates/1/districts
```

### 5. المناطق (حسب المديرية)
```bash
GET {{base_url}}/api/public/districts/1/areas
```

---

## مثال كامل: إنشاء عقار ورفع صور

### 1. تسجيل الدخول
```bash
POST {{base_url}}/api/office/login
Content-Type: application/json

{
  "email": "owner@test.com",
  "password": "password"
}
```

**احفظ الـ Token:**
```json
{
  "success": true,
  "token": "1|xxxxxxxxxxxxxxxxxxxxx",
  "user": {...}
}
```

---

### 2. الحصول على أنواع العقارات والعروض
```bash
GET {{base_url}}/api/public/property-types
GET {{base_url}}/api/public/offer-types
GET {{base_url}}/api/public/governorates
```

---

### 3. إنشاء عقار جديد
```bash
POST {{base_url}}/api/office/properties
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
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

**احفظ `id` العقار من الـ Response!**

---

### 4. رفع صورة واحدة
```bash
POST {{base_url}}/api/office/properties/26/images
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
Content-Type: multipart/form-data

image: [ملف صورة]
is_primary: true
```

---

### 5. رفع عدة صور
```bash
POST {{base_url}}/api/office/properties/26/images/multiple
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
Content-Type: multipart/form-data

images[0]: [ملف صورة 1]
images[1]: [ملف صورة 2]
images[2]: [ملف صورة 3]
```

---

## ملاحظات مهمة

### 1. الاشتراك النشط
- يجب أن يكون للمكتب اشتراك نشط لإضافة عقارات
- إذا انتهى الاشتراك، ستحصل على:
```json
{
  "success": false,
  "message": "الاشتراك غير نشط. يرجى تجديد الاشتراك لإضافة عقارات."
}
```

### 2. الحد الأقصى للعقارات
- كل باقة لها حد أقصى للعقارات
- إذا وصلت للحد الأقصى، ستحصل على:
```json
{
  "success": false,
  "message": "تم الوصول للحد الأقصى من العقارات. قم بترقية الباقة للمزيد."
}
```

### 3. الصلاحيات
- **Owner**: كل الصلاحيات
- **Manager**: إنشاء، تعديل، حذف، رفع صور
- **Employee**: إنشاء، تعديل، حذف، رفع صور
- **Viewer**: عرض فقط (لا يمكنه إنشاء أو رفع صور)

### 4. الصور
- الحد الأقصى لحجم الصورة: 5MB
- الأنواع المسموحة: jpeg, png, jpg, webp
- الحد الأقصى لعدد الصور في مرة واحدة: 10 صور
- يمكن تعيين صورة واحدة فقط كصورة رئيسية

### 5. العزل بين المكاتب
- كل مكتب يرى عقاراته فقط
- لا يمكن لمكتب رفع صور لعقار تابع لمكتب آخر
- هذا لضمان الأمان والخصوصية

---

## الأخطاء الشائعة وحلولها

### خطأ 1: "المستخدم غير مرتبط بمكتب"
**السبب:** `office_id` = NULL

**الحل:**
```sql
UPDATE users SET office_id = 10 WHERE email = 'your@email.com';
```

---

### خطأ 2: "العقار غير موجود أو غير مصرح لك بتعديله"
**السبب:** العقار تابع لمكتب آخر أو غير موجود

**الحل:** أنشئ عقار جديد لمكتبك

---

### خطأ 3: "غير مصرح لك برفع الصور"
**السبب:** دور المستخدم هو `viewer`

**الحل:** غيّر الدور إلى `employee` أو `manager`
```sql
UPDATE users SET role = 'employee' WHERE email = 'your@email.com';
```

---

### خطأ 4: "الاشتراك غير نشط"
**السبب:** اشتراك المكتب منتهي

**الحل:** جدد الاشتراك من لوحة التحكم

---

### خطأ 5: "تم الوصول للحد الأقصى من العقارات"
**السبب:** وصلت لحد الباقة

**الحل:** قم بترقية الباقة أو احذف عقارات قديمة

---

## التاريخ
- تاريخ الإنشاء: 2026-05-13
- آخر تحديث: 2026-05-13
- الإصدار: v1.0
