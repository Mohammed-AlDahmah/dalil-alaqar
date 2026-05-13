# الـ URLs الصحيحة لرفع صور العقارات

## ⚠️ تنبيه مهم

عندما تقول "العقار الأول تبع مكتب شبوة"، يجب استخدام **ID العقار الفعلي** وليس الرقم 1!

---

## 📊 عقارات مكتب شبوة (Office ID: 10)

| ID العقار | العنوان | الحالة |
|-----------|---------|--------|
| **88** | شقة للبيع في صنعاء | available |
| **89** | شقة للبيع في شبوة | available |

---

## ✅ الـ URLs الصحيحة

### 1. رفع صورة واحدة للعقار 88
```
POST {{base_url}}/api/office/properties/88/images
```

### 2. رفع عدة صور للعقار 88
```
POST {{base_url}}/api/office/properties/88/images/multiple
```

### 3. رفع صورة واحدة للعقار 89
```
POST {{base_url}}/api/office/properties/89/images
```

### 4. رفع عدة صور للعقار 89
```
POST {{base_url}}/api/office/properties/89/images/multiple
```

---

## ❌ URLs خاطئة (لا تستخدمها!)

### ❌ خطأ: استخدام رقم 1
```
POST {{base_url}}/api/office/properties/1/images
POST {{base_url}}/api/office/properties/1/images/multiple
```

**السبب:** العقار رقم 1 تابع لمكتب آخر (Office ID: 1)، وليس لمكتب شبوة (Office ID: 10)

---

## 📝 مثال كامل في Postman

### الخطوة 1: تسجيل الدخول
```
POST {{base_url}}/api/office/login
Content-Type: application/json

{
  "email": "s@gmail.com",
  "password": "123456789"
}
```

**Response:**
```json
{
  "success": true,
  "token": "10|abcdefghijklmnopqrstuvwxyz123456",
  "user": {
    "id": 9,
    "name": "أحمد محمد المحدث",
    "email": "s@gmail.com",
    "office_id": 10,
    "office": {
      "id": 10,
      "name": "مكتب شبوة"
    }
  }
}
```

**احفظ الـ Token!**

---

### الخطوة 2: عرض عقاراتك
```
GET {{base_url}}/api/office/properties
Authorization: Bearer 10|abcdefghijklmnopqrstuvwxyz123456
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
        "office_name": "مكتب شبوة",
        ...
      },
      {
        "id": 89,
        "title": "شقة للبيع في شبوة",
        "office_id": 10,
        "office_name": "مكتب شبوة",
        ...
      }
    ],
    "total": 2
  }
}
```

---

### الخطوة 3: رفع صورة واحدة للعقار 88
```
POST {{base_url}}/api/office/properties/88/images
Authorization: Bearer 10|abcdefghijklmnopqrstuvwxyz123456
Content-Type: multipart/form-data

image: [اختر ملف صورة]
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

### الخطوة 4: رفع عدة صور للعقار 88
```
POST {{base_url}}/api/office/properties/88/images/multiple
Authorization: Bearer 10|abcdefghijklmnopqrstuvwxyz123456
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

## 🔧 إعدادات Postman

### 1. إنشاء Environment Variable
في Postman، أنشئ متغير بيئة:
- **Variable:** `base_url`
- **Initial Value:** `http://127.0.0.1:8000`
- **Current Value:** `http://127.0.0.1:8000`

### 2. حفظ الـ Token تلقائياً
في request تسجيل الدخول، أضف في **Tests**:
```javascript
if (pm.response.code === 200) {
    var jsonData = pm.response.json();
    pm.environment.set("auth_token", jsonData.token);
}
```

### 3. استخدام الـ Token تلقائياً
في requests الأخرى، استخدم:
```
Authorization: Bearer {{auth_token}}
```

---

## 🐛 استكشاف الأخطاء

### خطأ: "العقار غير موجود أو غير مصرح لك بتعديله"

#### السبب 1: استخدام ID خاطئ
```
❌ POST /api/office/properties/1/images
✅ POST /api/office/properties/88/images
```

#### السبب 2: Token منتهي الصلاحية
**الحل:** سجل دخول مرة أخرى واحصل على token جديد

#### السبب 3: استخدام token مستخدم آخر
**الحل:** تأكد من استخدام token المستخدم `s@gmail.com`

---

## 🧪 اختبار سريع

### اختبار 1: تحقق من تسجيل الدخول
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
    "email": "s@gmail.com",
    "office_id": 10,
    "office": {
      "id": 10,
      "name": "مكتب شبوة"
    }
  }
}
```

### اختبار 2: تحقق من العقار
```bash
GET {{base_url}}/api/office/properties/88
Authorization: Bearer YOUR_TOKEN
```

**يجب أن يرجع:**
```json
{
  "success": true,
  "data": {
    "id": 88,
    "title": "شقة للبيع في صنعاء",
    "office_id": 10,
    ...
  }
}
```

### اختبار 3: ارفع الصورة
```bash
POST {{base_url}}/api/office/properties/88/images
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

image: [ملف صورة]
is_primary: true
```

---

## 📋 Checklist قبل رفع الصور

- [ ] سجلت دخول بنجاح وحصلت على token
- [ ] تحققت من office_id = 10
- [ ] استخدمت ID العقار الصحيح (88 أو 89)
- [ ] استخدمت الـ URL الصحيح: `/api/office/properties/88/images`
- [ ] أضفت Authorization header مع الـ token
- [ ] اخترت ملف صورة صحيح (jpeg, png, jpg, webp)
- [ ] حجم الصورة أقل من 5MB

---

## 💡 نصائح

### 1. استخدم السكريبت للتحقق
```bash
php check-property-access.php 88 s@gmail.com
```

### 2. اعرض عقاراتك أولاً
```bash
GET {{base_url}}/api/office/properties
```

### 3. احفظ IDs العقارات
احفظ IDs عقاراتك في ملف نصي:
```
عقارات مكتب شبوة:
- العقار 88: شقة للبيع في صنعاء
- العقار 89: شقة للبيع في شبوة
```

---

## 🎯 الخلاصة

### ✅ استخدم هذا:
```
POST {{base_url}}/api/office/properties/88/images/multiple
Authorization: Bearer YOUR_TOKEN
Content-Type: multipart/form-data

images[0]: [صورة 1]
images[1]: [صورة 2]
images[2]: [صورة 3]
```

### ❌ لا تستخدم هذا:
```
POST {{base_url}}/api/office/properties/1/images/multiple
```

**السبب:** العقار رقم 1 ليس تابعاً لمكتبك!

---

## التاريخ
- تاريخ الإنشاء: 2026-05-13
- آخر تحديث: 2026-05-13
- المطور: Kiro AI Assistant
