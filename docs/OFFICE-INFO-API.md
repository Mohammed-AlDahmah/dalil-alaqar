# API معلومات المكتب

## نظرة عامة
يوفر هذا API إمكانية عرض وتحديث معلومات المكتب العقاري.

## المصادقة
جميع endpoints تتطلب Bearer Token في header:
```
Authorization: Bearer YOUR_TOKEN_HERE
```

---

## Endpoints

### 1. عرض معلومات المكتب
```http
GET /api/office/office
```

**الصلاحية:** جميع مستخدمي المكتب (صاحب المكتب، المدير، الموظف، العرض فقط)

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "مكتب العقارات الذهبية",
    "email": "office@example.com",
    "phone": "777111222",
    "whatsapp_number": "777111222",
    "website": "https://example.com",
    "facebook": "https://facebook.com/office",
    "instagram": "https://instagram.com/office",
    "twitter": "https://twitter.com/office",
    "description": "مكتب عقاري متخصص في بيع وإيجار العقارات السكنية والتجارية",
    "address": "شارع الزبيري، صنعاء، اليمن",
    "logo": "offices/logos/abc123.jpg",
    "logo_url": "http://127.0.0.1:8000/storage/offices/logos/abc123.jpg",
    "status": "active",
    "created_at": "2026-05-10 10:00:00",
    "updated_at": "2026-05-13 12:00:00"
  }
}
```

**الحقول المعروضة:**
- `id`: معرف المكتب
- `name`: اسم المكتب
- `email`: البريد الإلكتروني
- `phone`: رقم الهاتف
- `whatsapp_number`: رقم الواتساب
- `website`: الموقع الإلكتروني
- `facebook`: رابط فيسبوك
- `instagram`: رابط انستقرام
- `twitter`: رابط تويتر
- `description`: وصف المكتب
- `address`: العنوان
- `logo`: مسار الشعار
- `logo_url`: رابط الشعار الكامل
- `status`: حالة المكتب (active, inactive, suspended)
- `created_at`: تاريخ الإنشاء
- `updated_at`: تاريخ آخر تحديث

**أخطاء محتملة:**

1. **غير مرتبط بمكتب (403):**
```json
{
  "success": false,
  "message": "المستخدم غير مرتبط بمكتب"
}
```

---

### 2. تحديث معلومات المكتب
```http
PUT /api/office/office
```

**الصلاحية المطلوبة:** صاحب المكتب فقط

**Body (JSON):**
```json
{
  "phone": "777111222",
  "whatsapp_number": "777111222",
  "email": "newemail@office.com",
  "website": "https://example.com",
  "facebook": "https://facebook.com/office",
  "instagram": "https://instagram.com/office",
  "twitter": "https://twitter.com/office",
  "description": "مكتب عقاري متخصص في بيع وإيجار العقارات",
  "address": "شارع الزبيري، صنعاء"
}
```

**الحقول (جميعها اختيارية):**
- `phone`: رقم الهاتف (string, max: 20)
- `whatsapp_number`: رقم الواتساب (string, max: 20, nullable)
- `email`: البريد الإلكتروني (email, unique)
- `website`: الموقع الإلكتروني (url, max: 255, nullable)
- `facebook`: رابط فيسبوك (url, max: 255, nullable)
- `instagram`: رابط انستقرام (url, max: 255, nullable)
- `twitter`: رابط تويتر (url, max: 255, nullable)
- `description`: وصف المكتب (string, nullable)
- `address`: العنوان (string, nullable)

**ملاحظة:** يمكنك إرسال الحقول التي تريد تحديثها فقط، لا حاجة لإرسال جميع الحقول.

**Response:**
```json
{
  "success": true,
  "message": "تم تحديث معلومات المكتب بنجاح",
  "data": {
    "id": 1,
    "name": "مكتب العقارات الذهبية",
    "email": "newemail@office.com",
    "phone": "777111222",
    "whatsapp_number": "777111222",
    "website": "https://example.com",
    "facebook": "https://facebook.com/office",
    "instagram": "https://instagram.com/office",
    "twitter": "https://twitter.com/office",
    "description": "مكتب عقاري متخصص في بيع وإيجار العقارات",
    "address": "شارع الزبيري، صنعاء"
  }
}
```

**أخطاء محتملة:**

1. **غير مصرح (403):**
```json
{
  "success": false,
  "message": "غير مصرح لك بتعديل معلومات المكتب"
}
```

2. **البريد مستخدم (422):**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "email": ["البريد الإلكتروني مستخدم بالفعل"]
  }
}
```

3. **رابط غير صحيح (422):**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "website": ["يجب أن يكون الموقع الإلكتروني رابط صحيح"]
  }
}
```

---

### 3. رفع شعار المكتب
```http
POST /api/office/office/logo
```

**الصلاحية المطلوبة:** صاحب المكتب فقط

**Body (multipart/form-data):**
```
logo: [ملف صورة]
```

**المتطلبات:**
- نوع الملف: صورة (jpeg, png, jpg)
- الحد الأقصى: 2MB

**Response:**
```json
{
  "success": true,
  "message": "تم رفع شعار المكتب بنجاح",
  "data": {
    "logo": "offices/logos/abc123.jpg",
    "logo_url": "http://127.0.0.1:8000/storage/offices/logos/abc123.jpg"
  }
}
```

**ملاحظات:**
- سيتم حذف الشعار القديم تلقائياً عند رفع شعار جديد
- يتم حفظ الشعار في مجلد `storage/app/public/offices/logos`
- يمكن الوصول للشعار عبر `storage/offices/logos/filename.jpg`

**أخطاء محتملة:**

1. **غير مصرح (403):**
```json
{
  "success": false,
  "message": "غير مصرح لك بتعديل شعار المكتب"
}
```

2. **ملف غير صحيح (422):**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "logo": ["يجب أن يكون الشعار صورة من نوع: jpeg, png, jpg"]
  }
}
```

3. **حجم كبير (422):**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "logo": ["يجب ألا يتجاوز حجم الشعار 2048 كيلوبايت"]
  }
}
```

---

## أمثلة الاستخدام

### مثال 1: عرض معلومات المكتب
```bash
GET /api/office/office
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
```

### مثال 2: تحديث رقم الهاتف فقط
```bash
PUT /api/office/office
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
Content-Type: application/json

{
  "phone": "777999888"
}
```

### مثال 3: تحديث معلومات التواصل الاجتماعي
```bash
PUT /api/office/office
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
Content-Type: application/json

{
  "facebook": "https://facebook.com/myoffice",
  "instagram": "https://instagram.com/myoffice",
  "twitter": "https://twitter.com/myoffice"
}
```

### مثال 4: تحديث الوصف والعنوان
```bash
PUT /api/office/office
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
Content-Type: application/json

{
  "description": "مكتب عقاري رائد في مجال بيع وإيجار العقارات السكنية والتجارية في صنعاء",
  "address": "شارع حدة، بجوار مول اليمن، صنعاء"
}
```

### مثال 5: رفع شعار المكتب
```bash
POST /api/office/office/logo
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
Content-Type: multipart/form-data

logo: [ملف صورة]
```

---

## سير العمل الموصى به

### 1. عرض المعلومات الحالية
قبل التحديث، اعرض المعلومات الحالية للمستخدم:
```bash
GET /api/office/office
```

### 2. تحديث المعلومات
بعد عرض المعلومات، يمكن للمستخدم تعديلها:
```bash
PUT /api/office/office
{
  "phone": "777111222",
  "description": "وصف جديد"
}
```

### 3. رفع الشعار (اختياري)
إذا أراد المستخدم تغيير الشعار:
```bash
POST /api/office/office/logo
logo: [ملف صورة]
```

---

## ملاحظات مهمة

### 1. الصلاحيات
- **عرض المعلومات**: جميع مستخدمي المكتب
- **تحديث المعلومات**: صاحب المكتب فقط
- **رفع الشعار**: صاحب المكتب فقط

### 2. البريد الإلكتروني
- يجب أن يكون فريداً في النظام
- يستخدم لتسجيل الدخول
- يمكن تغييره من خلال هذا الـ endpoint

### 3. الروابط
- يجب أن تكون روابط صحيحة (تبدأ بـ http:// أو https://)
- يمكن تركها فارغة (null)

### 4. الشعار
- يتم حفظه في `storage/app/public/offices/logos`
- يتم حذف الشعار القديم تلقائياً
- الحد الأقصى للحجم: 2MB
- الأنواع المسموحة: jpeg, png, jpg

### 5. الحقول الاختيارية
- جميع الحقول في endpoint التحديث اختيارية
- يمكنك إرسال حقل واحد أو أكثر
- الحقول التي لا ترسلها لن تتغير

---

## الاختبار

### 1. تسجيل الدخول كصاحب مكتب
```bash
POST /api/office/login
{
  "email": "owner@test.com",
  "password": "password"
}
```

### 2. عرض معلومات المكتب
```bash
GET /api/office/office
Authorization: Bearer YOUR_TOKEN
```

### 3. تحديث المعلومات
```bash
PUT /api/office/office
Authorization: Bearer YOUR_TOKEN
{
  "phone": "777111222",
  "description": "وصف جديد"
}
```

### 4. رفع شعار
```bash
POST /api/office/office/logo
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

logo: [ملف صورة]
```

---

## التاريخ
- تاريخ الإنشاء: 2026-05-13
- آخر تحديث: 2026-05-13
- الإصدار: v2.0
