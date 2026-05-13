# إصلاح حقل الدور (Role) في إدارة المستخدمين

## المشكلة
كان هناك خلط بين نظامين للأدوار:
1. **نظام Spatie Permissions**: يستخدم جدول `roles` مع `role_id` - للمستخدمين الإداريين فقط
2. **نظام الأدوار البسيط**: يستخدم حقل `role` enum في جدول `users` - لجميع المستخدمين

### الأعراض
- حقل الدور لا يظهر قيمته في صفحة التعديل
- استخدام `role_id` بدلاً من `role` في النماذج
- الخلط بين النظامين في الكود

## الحل

### 1. تحديث Validation Rules

#### StoreUserRequest.php
```php
'role' => 'required|in:owner,manager,employee,viewer',
```

#### UpdateUserRequest.php
```php
'role' => 'sometimes|in:owner,manager,employee,viewer',
```

### 2. تحديث Vue Components

#### CreateUser.vue
- تغيير `form.role_id` إلى `form.role`
- استخدام قيم enum مباشرة: owner, manager, employee, viewer
- إزالة الاعتماد على `roles` prop

#### EditUser.vue
- تغيير `form.role_id` إلى `form.role`
- استخدام قيم enum مباشرة: owner, manager, employee, viewer
- إزالة الاعتماد على `roles` prop

### 3. تحديث Controllers

#### UserController.php
- إزالة `$roles = Role::all()` من `create()` و `edit()`
- إزالة `'roles' => $roles` من Inertia render
- إزالة `use App\Models\Role`

### 4. تحديث Pages

#### Create.vue
- إزالة `:roles="roles"` من props
- إزالة `const roles = computed(() => usePage().props.roles)`

#### Edit.vue
- إزالة `:roles="roles"` من props
- إزالة `const roles = computed(() => usePage().props.roles)`

### 5. إضافة الترجمات

#### ar.json
```json
"roles": {
  "roleInformation": "معلومات الدور",
  "selectRole": "اختر الدور",
  "types": {
    "owner": "صاحب المكتب",
    "manager": "مدير",
    "employee": "موظف",
    "viewer": "عرض فقط"
  }
}
```

#### en.json
```json
"roles": {
  "roleInformation": "Role Information",
  "selectRole": "Select Role",
  "types": {
    "owner": "Office Owner",
    "manager": "Manager",
    "employee": "Employee",
    "viewer": "Viewer"
  }
}
```

## بنية حقل role

### Migration
```php
$table->enum('role', ['owner', 'manager', 'employee', 'viewer'])
      ->default('employee')
      ->after('user_type')
      ->comment('دور المستخدم في المكتب');
```

### القيم المسموحة
- `owner`: صاحب المكتب - كل الصلاحيات
- `manager`: مدير - صلاحيات إدارة العقارات والموظفين
- `employee`: موظف - صلاحيات إدارة العقارات فقط
- `viewer`: عرض فقط - صلاحية القراءة فقط

## الفرق بين النظامين

### نظام Spatie Permissions (للإداريين)
- جدول `roles` منفصل
- علاقة many-to-many مع `users`
- يستخدم `role_id`
- للمستخدمين من نوع `admin` فقط

### نظام الأدوار البسيط (للمكاتب)
- حقل `role` enum في جدول `users`
- قيم ثابتة: owner, manager, employee, viewer
- للمستخدمين من نوع `office_owner` و `office_employee`

## الملفات المعدلة

### Backend
1. `app/Http/Requests/StoreUserRequest.php`
2. `app/Http/Requests/UpdateUserRequest.php`
3. `app/Http/Controllers/Admin/UserController.php`

### Frontend
1. `resources/js/components/admin/user/CreateUser.vue`
2. `resources/js/components/admin/user/EditUser.vue`
3. `resources/js/Pages/Admin/User/Create.vue`
4. `resources/js/Pages/Admin/User/Edit.vue`

### Translations
1. `resources/js/locales/ar.json`
2. `resources/js/locales/en.json`

## الاختبار

### 1. إنشاء مستخدم جديد
- افتح صفحة إنشاء مستخدم
- اختر نوع المستخدم (office_owner أو office_employee)
- اختر الدور من القائمة المنسدلة
- تأكد من ظهور الترجمات الصحيحة
- احفظ المستخدم

### 2. تعديل مستخدم موجود
- افتح صفحة تعديل مستخدم
- تأكد من ظهور قيمة الدور الحالية
- تأكد من ظهور اسم المكتب
- تأكد من ظهور نوع المستخدم
- عدّل الدور واحفظ

### 3. عرض قائمة المستخدمين
- تأكد من ظهور نوع المستخدم لكل مستخدم
- تأكد من ظهور الدور بشكل صحيح

## النتيجة
✅ حقل الدور يظهر قيمته في صفحة التعديل
✅ حقل المكتب يظهر قيمته في صفحة التعديل
✅ نوع المستخدم يظهر في قائمة المستخدمين
✅ الترجمات تعمل بشكل صحيح
✅ Validation يعمل بشكل صحيح
✅ لا يوجد خلط بين النظامين

## تاريخ الإصلاح
- التاريخ: 2026-05-13
- المطور: Kiro AI Assistant
