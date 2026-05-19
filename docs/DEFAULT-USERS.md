# 👥 المستخدمين الافتراضيين - Default Users

## 🔐 بيانات تسجيل الدخول

تم إنشاء 3 مستخدمين افتراضيين للاختبار:

---

### 1️⃣ Super Admin (مدير النظام)
- **البريد الإلكتروني:** `admin@aqar.com`
- **كلمة المرور:** `password`
- **الدور:** Super Admin
- **الصلاحيات:** جميع الصلاحيات (view, create, update, delete)
- **الاستخدام:** إدارة كاملة للنظام

---

### 2️⃣ Manager (مدير)
- **البريد الإلكتروني:** `manager@aqar.com`
- **كلمة المرور:** `password`
- **الدور:** Admin
- **الصلاحيات:** جميع الصلاحيات ما عدا الحذف (view, create, update)
- **الاستخدام:** إدارة النظام بدون صلاحية الحذف

---

### 3️⃣ Viewer (مشاهد)
- **البريد الإلكتروني:** `viewer@aqar.com`
- **كلمة المرور:** `password`
- **الدور:** Viewer
- **الصلاحيات:** مشاهدة فقط (view)
- **الاستخدام:** عرض البيانات بدون تعديل

---

## 📋 جميع الأدوار المتاحة

### 1. Super Admin (مدير النظام)
- **الصلاحيات:** جميع الصلاحيات (CRUD كامل)
- **الموارد:** users, roles, permissions, offices, subscriptions, plans, payments, properties, governorates, districts, areas

### 2. Admin (مشرف)
- **الصلاحيات:** view, create, update (بدون delete)
- **الموارد:** جميع الموارد

### 3. Manager (مدير)
- **الصلاحيات:** view, create, update للمواقع الجغرافية
- **الصلاحيات:** view فقط للمستخدمين والأدوار والصلاحيات

### 4. Editor (محرر)
- **الصلاحيات:** view, update للمواقع الجغرافية
- **الموارد:** governorates, districts, areas

### 5. Data Entry (مدخل بيانات)
- **الصلاحيات:** view, create للمواقع الجغرافية
- **الموارد:** governorates, districts, areas

### 6. Viewer (مشاهد)
- **الصلاحيات:** view فقط لجميع الموارد

### 7. Office Owner (صاحب مكتب)
- **الصلاحيات:** لا صلاحيات في لوحة التحكم الإدارية
- **الاستخدام:** تطبيق الموبايل (Phase 10)

### 8. Office Employee (موظف مكتب)
- **الصلاحيات:** لا صلاحيات في لوحة التحكم الإدارية
- **الاستخدام:** تطبيق الموبايل (Phase 10)

---

## 🔑 الصلاحيات المتاحة

### إدارة المستخدمين (users.*)
- `users.view` - عرض المستخدمين
- `users.create` - إضافة مستخدم
- `users.update` - تعديل مستخدم
- `users.delete` - حذف مستخدم

### إدارة الأدوار (roles.*)
- `roles.view` - عرض الأدوار
- `roles.create` - إضافة دور
- `roles.update` - تعديل دور
- `roles.delete` - حذف دور

### إدارة الصلاحيات (permissions.*)
- `permissions.view` - عرض الصلاحيات
- `permissions.create` - إضافة صلاحية
- `permissions.update` - تعديل صلاحية
- `permissions.delete` - حذف صلاحية

### إدارة المكاتب (offices.*)
- `offices.view` - عرض المكاتب
- `offices.create` - إضافة مكتب
- `offices.update` - تعديل مكتب
- `offices.delete` - حذف مكتب
- `offices.verify` - توثيق مكتب

### إدارة الاشتراكات (subscriptions.*)
- `subscriptions.view` - عرض الاشتراكات
- `subscriptions.create` - إضافة اشتراك
- `subscriptions.update` - تعديل اشتراك
- `subscriptions.delete` - حذف اشتراك
- `subscriptions.renew` - تجديد اشتراك
- `subscriptions.cancel` - إلغاء اشتراك

### إدارة الباقات (plans.*)
- `plans.view` - عرض الباقات
- `plans.create` - إضافة باقة
- `plans.update` - تعديل باقة
- `plans.delete` - حذف باقة

### إدارة المدفوعات (payments.*)
- `payments.view` - عرض المدفوعات
- `payments.confirm` - تأكيد دفعة
- `payments.reject` - رفض دفعة

### إدارة العقارات (properties.*)
- `properties.view` - عرض العقارات
- `properties.create` - إضافة عقار
- `properties.update` - تعديل عقار
- `properties.delete` - حذف عقار

### إدارة المواقع الجغرافية
- `governorates.*` - إدارة المحافظات
- `districts.*` - إدارة المديريات
- `areas.*` - إدارة الأحياء

### التقارير
- `reports.view` - عرض التقارير

---

## 🚀 كيفية تسجيل الدخول

1. افتح المتصفح وانتقل إلى: `http://127.0.0.1:8000/admin/login`
2. أدخل البريد الإلكتروني: `admin@aqar.com`
3. أدخل كلمة المرور: `password`
4. اضغط على "تسجيل الدخول"

---

## 🔄 إعادة تشغيل Seeders

إذا أردت إعادة إنشاء البيانات الأولية:

```bash
cd aqar-system
php artisan migrate:fresh --seed
```

**⚠️ تحذير:** هذا الأمر سيحذف جميع البيانات الموجودة في قاعدة البيانات!

---

## 📝 ملاحظات مهمة

1. **كلمة المرور الافتراضية:** `password` - يجب تغييرها في الإنتاج
2. **البريد الإلكتروني:** يمكن تغييره من `UserSeeder.php`
3. **الأدوار:** يتم إنشاؤها تلقائياً من `RolesPermissionsSeeder.php`
4. **الصلاحيات:** يتم إنشاؤها تلقائياً من `config/acl.php`

---

## 🔐 الأمان

- جميع كلمات المرور مشفرة باستخدام `Hash::make()`
- يتم استخدام Laravel Sanctum للمصادقة
- يتم استخدام Spatie Permission لإدارة الصلاحيات
- جميع المستخدمين نشطين افتراضياً (`is_active = true`)

---

**✅ تم إنشاء المستخدمين بنجاح!**
**📅 تاريخ الإنشاء:** 9 مايو 2026
