# 📚 API إدارة الموظفين - التوثيق الكامل

**التاريخ:** 12 مايو 2026  
**الإصدار:** Phase 9.5

---

## 🎯 نظرة عامة

هذا API يسمح لأصحاب المكاتب بإدارة موظفيهم من تطبيق الموبايل.

### المبادئ الأساسية:
- ✅ **بدون حد على الموظفين** - المكتب يضيف الموظفين الي يبغاهم
- ✅ **الحد فقط على العقارات** - حسب الباقة
- ✅ **صلاحيات بسيطة** - 4 أدوار فقط (owner, manager, employee, viewer)
- ✅ **عزل كامل** - كل مكتب يشوف موظفيه فقط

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
| **owner** | كل الصلاحيات (إدارة موظفين + عقارات + إحصائيات) |
| **manager** | إدارة موظفين + عقارات + إحصائيات |
| **employee** | إدارة عقارات فقط |
| **viewer** | عرض العقارات فقط |

---

## 🔌 API Endpoints

### 1. عرض قائمة الموظفين

```http
GET /api/office/employees
Authorization: Bearer {token}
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
        "id": 2,
        "name": "أحمد علي",
        "email": "ahmed@office.com",
        "phone_number": "777123456",
        "user_type": "office_employee",
        "role": "employee",
        "office": {
          "id": 1,
          "name": "مكتب العقارات الذهبية",
          "email": "info@office.com"
        },
        "is_active": true,
        "avatar": null,
        "created_at": "2026-05-12 10:00:00"
      }
    ],
    "total": 5,
    "per_page": 15
  }
}
```

---

### 2. إضافة موظف جديد

```http
POST /api/office/employees
Authorization: Bearer {token}
Content-Type: application/json
```

**Body:**
```json
{
  "name": "أحمد علي",
  "email": "ahmed@office.com",
  "password": "123456",
  "phone_number": "777123456",
  "whatsapp_number": "777123456",
  "address": "صنعاء، شارع الزبيري",
  "role": "employee"
}
```

**Body (مع صورة):**
```http
POST /api/office/employees
Authorization: Bearer {token}
Content-Type: multipart/form-data

name: أحمد علي
email: ahmed@office.com
password: 123456
phone_number: 777123456
role: employee
avatar: [file]
```

**Validation Rules:**
- `name`: مطلوب، نص، حد أقصى 255 حرف
- `email`: مطلوب، بريد إلكتروني، فريد
- `password`: مطلوب، نص، حد أدنى 6 أحرف
- `phone_number`: مطلوب، نص، حد أقصى 20 حرف
- `whatsapp_number`: اختياري، نص، حد أقصى 20 حرف
- `address`: اختياري، نص، حد أقصى 500 حرف
- `role`: مطلوب، أحد القيم: `manager`, `employee`, `viewer`
- `avatar`: اختياري، صورة (jpeg, png, jpg, webp)، حد أقصى 2MB

**Response (Success):**
```json
{
  "success": true,
  "message": "تم إضافة الموظف بنجاح",
  "data": {
    "id": 2,
    "name": "أحمد علي",
    "email": "ahmed@office.com",
    "phone_number": "777123456",
    "user_type": "office_employee",
    "role": "employee",
    "office_id": 1,
    "is_active": true,
    "created_at": "2026-05-12 10:00:00"
  }
}
```

**Response (Error - الاشتراك غير نشط):**
```json
{
  "success": false,
  "message": "الاشتراك غير نشط. يرجى تجديد الاشتراك لإضافة موظفين."
}
```

**Response (Error - غير مصرح):**
```json
{
  "success": false,
  "message": "غير مصرح لك بإضافة موظفين"
}
```

---

### 3. عرض تفاصيل موظف

```http
GET /api/office/employees/{id}
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 2,
    "name": "أحمد علي",
    "email": "ahmed@office.com",
    "address": "صنعاء، شارع الزبيري",
    "phone_number": "777123456",
    "whatsapp_number": "777123456",
    "user_type": "office_employee",
    "role": "employee",
    "office_id": 1,
    "office": {
      "id": 1,
      "name": "مكتب العقارات الذهبية",
      "email": "info@office.com"
    },
    "is_active": true,
    "avatar": null,
    "locale": "ar",
    "last_login_at": "2026-05-12 09:30:00",
    "created_at": "2026-05-12 10:00:00",
    "updated_at": "2026-05-12 10:00:00"
  }
}
```

---

### 4. تحديث بيانات موظف

```http
PUT /api/office/employees/{id}
Authorization: Bearer {token}
Content-Type: application/json
```

**Body:**
```json
{
  "name": "أحمد علي المحدث",
  "email": "ahmed.updated@office.com",
  "password": "newpassword123",
  "phone_number": "777999888",
  "whatsapp_number": "777999888",
  "address": "صنعاء، شارع حدة",
  "role": "manager"
}
```

**ملاحظات:**
- `password` اختياري - إذا لم يتم إرساله، لن يتم تغيير كلمة المرور
- جميع الحقول الأخرى مطلوبة

**Response:**
```json
{
  "success": true,
  "message": "تم تحديث بيانات الموظف بنجاح",
  "data": {
    "id": 2,
    "name": "أحمد علي المحدث",
    "email": "ahmed.updated@office.com",
    "role": "manager",
    ...
  }
}
```

---

### 5. حذف موظف

```http
DELETE /api/office/employees/{id}
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "message": "تم حذف الموظف بنجاح"
}
```

**ملاحظة:** الحذف هو **Soft Delete** - السجل يبقى في قاعدة البيانات لأغراض التدقيق.

---

### 6. تبديل حالة الموظف (تفعيل/تعطيل)

```http
PATCH /api/office/employees/{id}/toggle-status
Authorization: Bearer {token}
```

**Response (تفعيل):**
```json
{
  "success": true,
  "message": "تم تفعيل الموظف بنجاح",
  "data": {
    "id": 2,
    "name": "أحمد علي",
    "is_active": true,
    ...
  }
}
```

**Response (تعطيل):**
```json
{
  "success": true,
  "message": "تم تعطيل الموظف بنجاح",
  "data": {
    "id": 2,
    "name": "أحمد علي",
    "is_active": false,
    ...
  }
}
```

---

### 7. إحصائيات الموظفين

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

## 🔒 الأمان والعزل

### 1. التحقق من الاشتراك
```php
// قبل إضافة موظف:
if (!$office->canAddEmployee()) {
    return error('الاشتراك غير نشط');
}
```

### 2. التحقق من الصلاحيات
```php
// فقط صاحب المكتب يقدر يضيف/يعدل/يحذف موظفين:
if (!auth()->user()->isOwner()) {
    return error('غير مصرح');
}
```

### 3. العزل بين المكاتب
```php
// كل مكتب يشوف موظفيه فقط:
$office = auth()->user()->office;
$employees = User::where('office_id', $office->id)->get();

// ✅ صحيح: نستخدم office_id من المستخدم المسجل دخوله
// ❌ خطأ: نستخدم office_id من الـ Request (ثغرة أمنية!)
```

---

## 📱 أمثلة الاستخدام

### مثال 1: إضافة موظف (JavaScript)

```javascript
const addEmployee = async () => {
  const response = await fetch('/api/office/employees', {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      name: 'أحمد علي',
      email: 'ahmed@office.com',
      password: '123456',
      phone_number: '777123456',
      role: 'employee'
    })
  });

  const data = await response.json();
  
  if (data.success) {
    console.log('تم إضافة الموظف:', data.data);
  } else {
    console.error('خطأ:', data.message);
  }
};
```

### مثال 2: رفع صورة مع البيانات (JavaScript)

```javascript
const addEmployeeWithAvatar = async (formData) => {
  const response = await fetch('/api/office/employees', {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${token}`
      // لا تضيف Content-Type - المتصفح يضيفه تلقائياً مع boundary
    },
    body: formData // FormData object
  });

  return await response.json();
};

// الاستخدام:
const formData = new FormData();
formData.append('name', 'أحمد علي');
formData.append('email', 'ahmed@office.com');
formData.append('password', '123456');
formData.append('phone_number', '777123456');
formData.append('role', 'employee');
formData.append('avatar', imageFile); // File object

await addEmployeeWithAvatar(formData);
```

### مثال 3: عرض قائمة الموظفين (Flutter/Dart)

```dart
Future<List<Employee>> getEmployees() async {
  final response = await http.get(
    Uri.parse('$baseUrl/api/office/employees'),
    headers: {
      'Authorization': 'Bearer $token',
      'Accept': 'application/json',
    },
  );

  if (response.statusCode == 200) {
    final data = json.decode(response.body);
    return (data['data']['data'] as List)
        .map((e) => Employee.fromJson(e))
        .toList();
  } else {
    throw Exception('فشل تحميل الموظفين');
  }
}
```

---

## ⚠️ رموز الأخطاء

| الكود | المعنى | السبب |
|------|--------|-------|
| 200 | نجاح | العملية تمت بنجاح |
| 201 | تم الإنشاء | تم إنشاء الموظف بنجاح |
| 401 | غير مصادق | Token غير صحيح أو منتهي |
| 403 | محظور | غير مصرح بالعملية |
| 404 | غير موجود | الموظف غير موجود |
| 422 | خطأ في البيانات | البيانات المرسلة غير صحيحة |
| 500 | خطأ في الخادم | خطأ داخلي |

---

## 🧪 الاختبار

### اختبار بـ Postman:

1. **تسجيل الدخول:**
```
POST http://localhost:8000/api/office/login
Body (JSON):
{
  "email": "owner@office.com",
  "password": "password"
}
```

2. **نسخ Token من الـ Response**

3. **إضافة موظف:**
```
POST http://localhost:8000/api/office/employees
Headers:
  Authorization: Bearer {token}
  Content-Type: application/json
Body (JSON):
{
  "name": "أحمد علي",
  "email": "ahmed@office.com",
  "password": "123456",
  "phone_number": "777123456",
  "role": "employee"
}
```

---

## 📝 ملاحظات مهمة

1. ✅ **الاشتراك النشط مطلوب** - لا يمكن إضافة موظفين بدون اشتراك نشط
2. ✅ **فقط صاحب المكتب** - يقدر يضيف/يعدل/يحذف موظفين
3. ✅ **العزل الكامل** - كل مكتب يشوف موظفيه فقط
4. ✅ **Soft Delete** - الموظفين المحذوفين يبقون في قاعدة البيانات
5. ✅ **Activity Log** - كل العمليات تُسجل تلقائياً

---

**✅ API جاهز للاستخدام!**
