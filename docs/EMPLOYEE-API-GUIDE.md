# دليل API إدارة الموظفين

## نظرة عامة
يوفر هذا API إمكانية إدارة موظفي المكتب العقاري من خلال 7 endpoints.

## المصادقة
جميع endpoints تتطلب Bearer Token في header:
```
Authorization: Bearer YOUR_TOKEN_HERE
```

## الأدوار المتاحة

### 1. Manager (مدير)
**الصلاحيات:**
- إدارة العقارات (إنشاء، تعديل، حذف، عرض)
- إدارة الموظفين
- رفع الصور
- عرض الإحصائيات

**مثال:**
```json
{
  "role": "manager"
}
```

### 2. Employee (موظف)
**الصلاحيات:**
- إدارة العقارات (إنشاء، تعديل، حذف، عرض)
- رفع الصور

**مثال:**
```json
{
  "role": "employee"
}
```

### 3. Viewer (عرض فقط)
**الصلاحيات:**
- عرض العقارات فقط

**مثال:**
```json
{
  "role": "viewer"
}
```

---

## Endpoints

### 1. عرض قائمة الموظفين
```http
GET /api/office/employees
```

**Query Parameters:**
- `per_page` (optional): عدد النتائج في الصفحة (افتراضي: 15)

**Response:**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "name": "موظف جديد",
        "email": "employee@test.com",
        "phone_number": "777555444",
        "user_type": "office_employee",
        "role": "employee",
        "office": {
          "id": 1,
          "name": "مكتب العقارات",
          "email": "office@test.com"
        },
        "is_active": true,
        "avatar": null,
        "created_at": "2026-05-13 10:00:00"
      }
    ],
    "total": 5
  }
}
```

---

### 2. إضافة موظف جديد
```http
POST /api/office/employees
```

**الصلاحية المطلوبة:** صاحب المكتب فقط

**Body (JSON):**
```json
{
  "name": "موظف جديد",
  "email": "employee@test.com",
  "password": "password",
  "phone_number": "777555444",
  "whatsapp_number": "777555444",
  "address": "صنعاء، اليمن",
  "role": "employee"
}
```

**الحقول المطلوبة:**
- `name`: اسم الموظف (string, max: 255)
- `email`: البريد الإلكتروني (email, unique)
- `password`: كلمة المرور (string, min: 6)
- `phone_number`: رقم الهاتف (string, max: 20)
- `role`: الدور (enum: manager, employee, viewer)

**الحقول الاختيارية:**
- `whatsapp_number`: رقم الواتساب (string, max: 20)
- `address`: العنوان (string, max: 500)
- `avatar`: الصورة الشخصية (image: jpeg, png, jpg, webp, max: 2MB)

**Response (201):**
```json
{
  "success": true,
  "message": "تم إضافة الموظف بنجاح",
  "data": {
    "id": 1,
    "name": "موظف جديد",
    "email": "employee@test.com",
    "phone_number": "777555444",
    "whatsapp_number": "777555444",
    "user_type": "office_employee",
    "role": "employee",
    "office_id": 1,
    "office": {
      "id": 1,
      "name": "مكتب العقارات",
      "email": "office@test.com"
    },
    "is_active": true,
    "avatar": null,
    "locale": "ar",
    "last_login_at": null,
    "created_at": "2026-05-13 10:00:00",
    "updated_at": "2026-05-13 10:00:00"
  }
}
```

**أخطاء محتملة:**

1. **الاشتراك غير نشط (403):**
```json
{
  "success": false,
  "message": "الاشتراك غير نشط. يرجى تجديد الاشتراك لإضافة موظفين."
}
```

2. **غير مصرح (403):**
```json
{
  "success": false,
  "message": "غير مصرح لك بإضافة موظفين"
}
```

3. **البريد مستخدم (422):**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "email": ["البريد الإلكتروني مستخدم بالفعل"]
  }
}
```

---

### 3. إحصائيات الموظفين
```http
GET /api/office/employees/stats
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

### 4. عرض تفاصيل موظف
```http
GET /api/office/employees/{id}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "موظف جديد",
    "email": "employee@test.com",
    "phone_number": "777555444",
    "whatsapp_number": "777555444",
    "address": "صنعاء، اليمن",
    "user_type": "office_employee",
    "role": "employee",
    "office_id": 1,
    "office": {
      "id": 1,
      "name": "مكتب العقارات",
      "email": "office@test.com"
    },
    "is_active": true,
    "avatar": null,
    "locale": "ar",
    "last_login_at": "2026-05-13 09:00:00",
    "created_at": "2026-05-13 08:00:00",
    "updated_at": "2026-05-13 10:00:00"
  }
}
```

---

### 5. تحديث بيانات موظف
```http
PUT /api/office/employees/{id}
```

**الصلاحية المطلوبة:** صاحب المكتب فقط

**Body (JSON):**
```json
{
  "name": "موظف محدث",
  "phone_number": "777666555",
  "whatsapp_number": "777666555",
  "address": "صنعاء، شارع الزبيري",
  "role": "manager"
}
```

**ملاحظة:** جميع الحقول اختيارية، يمكنك إرسال الحقول التي تريد تحديثها فقط.

**Response:**
```json
{
  "success": true,
  "message": "تم تحديث بيانات الموظف بنجاح",
  "data": {
    "id": 1,
    "name": "موظف محدث",
    "email": "employee@test.com",
    "phone_number": "777666555",
    "role": "manager",
    ...
  }
}
```

---

### 6. حذف موظف
```http
DELETE /api/office/employees/{id}
```

**الصلاحية المطلوبة:** صاحب المكتب فقط

**Response:**
```json
{
  "success": true,
  "message": "تم حذف الموظف بنجاح"
}
```

---

### 7. تفعيل/تعطيل موظف
```http
PATCH /api/office/employees/{id}/toggle-status
```

**الصلاحية المطلوبة:** صاحب المكتب فقط

**Response:**
```json
{
  "success": true,
  "message": "تم تفعيل الموظف بنجاح",
  "data": {
    "id": 1,
    "name": "موظف جديد",
    "is_active": true,
    ...
  }
}
```

---

## أمثلة Postman

### مثال 1: إضافة موظف عادي
```json
{
  "name": "أحمد محمد",
  "email": "ahmed@test.com",
  "password": "password123",
  "phone_number": "777111222",
  "whatsapp_number": "777111222",
  "role": "employee"
}
```

### مثال 2: إضافة مدير
```json
{
  "name": "محمد علي",
  "email": "manager@test.com",
  "password": "password123",
  "phone_number": "777333444",
  "whatsapp_number": "777333444",
  "address": "صنعاء، حدة",
  "role": "manager"
}
```

### مثال 3: إضافة موظف عرض فقط
```json
{
  "name": "خالد أحمد",
  "email": "viewer@test.com",
  "password": "password123",
  "phone_number": "777555666",
  "role": "viewer"
}
```

---

## ملاحظات مهمة

### 1. الاشتراك النشط
- يجب أن يكون للمكتب اشتراك نشط لإضافة موظفين
- إذا انتهى الاشتراك، لن تتمكن من إضافة موظفين جدد
- الموظفون الحاليون لن يتمكنوا من تسجيل الدخول إذا انتهى الاشتراك

### 2. الصلاحيات
- فقط صاحب المكتب (`user_type: office_owner`) يمكنه:
  - إضافة موظفين
  - تعديل موظفين
  - حذف موظفين
  - تفعيل/تعطيل موظفين

### 3. الأدوار
- الدور يحدد صلاحيات الموظف داخل النظام
- لا يمكن تعيين دور `owner` عبر API (محجوز لصاحب المكتب)
- القيم المسموحة فقط: `manager`, `employee`, `viewer`

### 4. البريد الإلكتروني
- يجب أن يكون فريداً في النظام
- يستخدم لتسجيل الدخول
- لا يمكن تغييره بعد الإنشاء (حالياً)

### 5. كلمة المرور
- الحد الأدنى 6 أحرف
- يتم تشفيرها تلقائياً
- يمكن للموظف تغييرها من خلال endpoint تغيير كلمة المرور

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

### 2. حفظ الـ Token
```
Token: 1|xxxxxxxxxxxxxxxxxxxxx
```

### 3. إضافة موظف
```bash
POST /api/office/employees
Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxx
{
  "name": "موظف جديد",
  "email": "employee@test.com",
  "password": "password",
  "phone_number": "777555444",
  "role": "employee"
}
```

### 4. تسجيل دخول الموظف
```bash
POST /api/office/login
{
  "email": "employee@test.com",
  "password": "password"
}
```

---

## التاريخ
- آخر تحديث: 2026-05-13
- الإصدار: v2.0
