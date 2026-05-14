# إصلاح مشكلة تحديث بيانات الموظف

## المشكلة
عند محاولة تحديث بيانات موظف عبر API:
```
PUT {{base_url}}/api/office/employees/10
{
  "name": "محمد صالح العولقي",
  "email": "emp@gmail.com",
  "phone_number": "777555444"
}
```

كان يفشل التحديث بسبب validation error على حقل `role` (مطلوب).

## السبب
في `UpdateOfficeEmployeeRequest`، جميع الحقول كانت `required`، مما يعني أنه يجب إرسال جميع الحقول في كل طلب تحديث، حتى لو كنت تريد تحديث حقل واحد فقط.

## الحل المنفذ
تم تحديث `UpdateOfficeEmployeeRequest` لاستخدام `sometimes` بدلاً من `required` للحقول الأساسية:

### قبل الإصلاح:
```php
return [
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
    'phone_number' => ['required', 'string', 'max:20'],
    'role' => ['required', 'in:manager,employee,viewer'],
    // ...
];
```

### بعد الإصلاح:
```php
return [
    'name' => ['sometimes', 'required', 'string', 'max:255'],
    'email' => ['sometimes', 'required', 'email', Rule::unique('users', 'email')->ignore($userId)],
    'phone_number' => ['sometimes', 'required', 'string', 'max:20'],
    'role' => ['sometimes', 'required', 'in:manager,employee,viewer'],
    // ...
];
```

## معنى `sometimes`
- `sometimes`: يعني "إذا كان الحقل موجود في الطلب، طبق عليه الـ validation"
- `required`: يعني "الحقل مطلوب دائماً"

الآن يمكنك:
- تحديث حقل واحد فقط
- تحديث عدة حقول
- تحديث جميع الحقول

## أمثلة الاستخدام

### 1. تحديث الاسم فقط:
```json
PUT /api/office/employees/10
{
  "name": "محمد صالح العولقي"
}
```

### 2. تحديث الاسم والبريد:
```json
PUT /api/office/employees/10
{
  "name": "محمد صالح العولقي",
  "email": "emp@gmail.com"
}
```

### 3. تحديث الاسم والبريد والهاتف:
```json
PUT /api/office/employees/10
{
  "name": "محمد صالح العولقي",
  "email": "emp@gmail.com",
  "phone_number": "777555444"
}
```

### 4. تحديث جميع البيانات:
```json
PUT /api/office/employees/10
{
  "name": "محمد صالح العولقي",
  "email": "emp@gmail.com",
  "phone_number": "777555444",
  "whatsapp_number": "777555444",
  "address": "صنعاء، اليمن",
  "role": "manager"
}
```

### 5. تغيير كلمة المرور:
```json
PUT /api/office/employees/10
{
  "password": "newpassword123"
}
```

## الملفات المعدلة
- ✅ `app/Http/Requests/UpdateOfficeEmployeeRequest.php`

## الاختبار
جرب الآن تحديث بيانات الموظف بإرسال الحقول التي تريد تحديثها فقط.

---
**التاريخ**: 2026-05-14  
**الحالة**: ✅ تم الإصلاح
