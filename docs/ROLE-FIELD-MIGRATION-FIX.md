# إصلاح مشكلة حقل role في جدول users

## المشكلة
عند محاولة إنشاء موظف من Postman، ظهر الخطأ التالي:
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'role' in 'field list'
```

## السبب
الـ migration الخاص بإضافة حقل `role` إلى جدول `users` لم يتم تشغيله.

## الحل

### 1. تشغيل Migration
```bash
php artisan migrate
```

هذا سيشغل الـ migration:
- `2026_05_12_100000_add_role_to_users_table.php`

### 2. تحديث أدوار المستخدمين الموجودين
تم إنشاء migration إضافي لتحديث أدوار المستخدمين الموجودين:
- `2026_05_13_100000_update_existing_users_roles.php`

هذا الـ migration يقوم بـ:
- تحديث دور أصحاب المكاتب (`user_type: office_owner`) إلى `role: owner`
- تحديث دور موظفي المكاتب (`user_type: office_employee`) إلى `role: employee`
- تحديث دور المستخدمين الإداريين (`user_type: admin`) إلى `role: manager`

## بنية حقل role

### Migration
```php
$table->enum('role', ['owner', 'manager', 'employee', 'viewer'])
      ->default('employee')
      ->after('user_type')
      ->comment('دور المستخدم في المكتب');
```

### القيم المسموحة
- `owner`: صاحب المكتب
- `manager`: مدير
- `employee`: موظف (القيمة الافتراضية)
- `viewer`: عرض فقط

## التحقق من الإصلاح

### 1. التحقق من وجود الحقل
```bash
php artisan tinker --execute="echo json_encode(DB::select('SHOW COLUMNS FROM users WHERE Field = \'role\''))"
```

**النتيجة المتوقعة:**
```json
[{
  "Field": "role",
  "Type": "enum('owner','manager','employee','viewer')",
  "Null": "NO",
  "Key": "",
  "Default": "employee",
  "Extra": ""
}]
```

### 2. التحقق من أدوار أصحاب المكاتب
```bash
php artisan tinker --execute="echo json_encode(App\Models\User::where('user_type', 'office_owner')->get(['id', 'name', 'email', 'user_type', 'role'])->toArray())"
```

**النتيجة المتوقعة:**
```json
[{
  "id": 8,
  "name": "AmerAli",
  "email": "Amer@gmail.com",
  "user_type": "office_owner",
  "role": "owner"
}]
```

### 3. اختبار إنشاء موظف من Postman
```bash
POST /api/office/employees
Authorization: Bearer YOUR_TOKEN

{
  "name": "محمد صالح",
  "email": "emp@gmail.com",
  "password": "password",
  "phone_number": "777555444",
  "whatsapp_number": "777555444",
  "role": "employee"
}
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم إضافة الموظف بنجاح",
  "data": {
    "id": 10,
    "name": "محمد صالح",
    "email": "emp@gmail.com",
    "user_type": "office_employee",
    "role": "employee",
    ...
  }
}
```

## الملفات المعدلة

### Migrations
1. `database/migrations/2026_05_12_100000_add_role_to_users_table.php` - إضافة حقل role
2. `database/migrations/2026_05_13_100000_update_existing_users_roles.php` - تحديث أدوار المستخدمين الموجودين

### Models
- `app/Models/User.php` - يحتوي على حقل `role` في `$fillable`

## ملاحظات مهمة

### 1. القيمة الافتراضية
- القيمة الافتراضية لحقل `role` هي `employee`
- عند إنشاء مستخدم جديد بدون تحديد `role`, سيتم تعيين `employee` تلقائياً

### 2. العلاقة بين user_type و role
- `user_type`: يحدد نوع المستخدم في النظام (admin, office_owner, office_employee)
- `role`: يحدد صلاحيات المستخدم داخل المكتب (owner, manager, employee, viewer)

### 3. التحديثات التلقائية
عند إنشاء مستخدم جديد:
- إذا كان `user_type: office_owner`, يجب تعيين `role: owner`
- إذا كان `user_type: office_employee`, يمكن تعيين أي دور (manager, employee, viewer)
- إذا كان `user_type: admin`, لا يستخدم حقل `role` (يستخدم Spatie Permissions)

## الاختبار

### 1. إنشاء موظف عادي
```json
{
  "name": "موظف جديد",
  "email": "employee@test.com",
  "password": "password",
  "phone_number": "777555444",
  "role": "employee"
}
```

### 2. إنشاء مدير
```json
{
  "name": "مدير المكتب",
  "email": "manager@test.com",
  "password": "password",
  "phone_number": "777666555",
  "role": "manager"
}
```

### 3. إنشاء موظف عرض فقط
```json
{
  "name": "موظف عرض",
  "email": "viewer@test.com",
  "password": "password",
  "phone_number": "777777888",
  "role": "viewer"
}
```

## التاريخ
- تاريخ المشكلة: 2026-05-13
- تاريخ الإصلاح: 2026-05-13
- المطور: Kiro AI Assistant
