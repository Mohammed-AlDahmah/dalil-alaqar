# 🌱 Database Seeders - دليل الاستخدام

## 📋 نظرة عامة

يحتوي هذا المجلد على Seeders لإنشاء بيانات تجريبية كاملة ومترابطة للنظام.

---

## 🗂️ الملفات:

### 1. **DatabaseSeeder.php** ⭐ (الرئيسي)
الـ Seeder الرئيسي الذي يقوم بتشغيل جميع Seeders الأخرى بترتيب منطقي.

**يستدعي:**
- RolesPermissionsSeeder
- UsersSeeder
- ComprehensiveTestDataSeeder

**يقوم بإنشاء:**
- ✅ الأدوار والصلاحيات (Roles & Permissions)
- ✅ المستخدمين الإداريين (6 مستخدمين)
- ✅ المواقع الجغرافية (3 محافظات، 7 مديريات، 21 منطقة)
- ✅ الباقات (4 باقات)
- ✅ أنواع العقارات (6 أنواع)
- ✅ أنواع العروض (3 أنواع)
- ✅ المكاتب العقارية (8 مكاتب)
- ✅ الاشتراكات والمدفوعات
- ✅ العقارات وصورها (~100+ عقار)
- ✅ مستخدمي المكاتب (Owners, Managers, Employees)

---

### 2. **RolesPermissionsSeeder.php**
إنشاء الأدوار والصلاحيات للنظام الإداري (Spatie Permissions).

**الأدوار:**
- Super Admin (كل الصلاحيات)
- Admin
- Manager
- Editor
- Data Entry
- Viewer

---

### 3. **UsersSeeder.php**
إنشاء المستخدمين الإداريين (6 مستخدمين).

**المستخدمين:**
- admin@aqar.com (Super Admin)
- admin2@aqar.com (Admin)
- manager@aqar.com (Manager)
- editor@aqar.com (Editor)
- dataentry@aqar.com (Data Entry)
- viewer@aqar.com (Viewer)

**كلمة المرور لجميع المستخدمين:** `password`

---

### 4. **ComprehensiveTestDataSeeder.php**
إنشاء بيانات تجريبية شاملة ومترابطة.

**يقوم بإنشاء:**
- المواقع الجغرافية (Governorates → Districts → Areas)
- الباقات (Plans)
- أنواع العقارات والعروض
- المكاتب العقارية (8 مكاتب)
- الاشتراكات (لكل مكتب)
- المدفوعات (لكل اشتراك)
- العقارات (موزعة على المكاتب)
- صور العقارات (2-5 صور لكل عقار)

---

### 5. **README.md**
هذا الملف - دليل استخدام Seeders.

---

## 🚀 كيفية الاستخدام:

### 1️⃣ تشغيل جميع Seeders:

```bash
php artisan db:seed
```

أو:

```bash
php artisan migrate:fresh --seed
```

---

### 2️⃣ تشغيل Seeder محدد:

```bash
php artisan db:seed --class=RolesPermissionsSeeder
php artisan db:seed --class=UsersSeeder
php artisan db:seed --class=ComprehensiveTestDataSeeder
```

---

## 📊 البيانات المُنشأة:

بعد تشغيل `php artisan db:seed`، سيتم إنشاء:

### النظام الأساسي:
- **الأدوار:** 6
- **الصلاحيات:** ~50
- **المستخدمين الإداريين:** 6

### المواقع الجغرافية:
- **المحافظات:** 3 (صنعاء، عدن، تعز)
- **المديريات:** 7
- **المناطق:** 21

### الباقات والأنواع:
- **الباقات:** 4 (Basic, Professional, Enterprise, VIP)
- **أنواع العقارات:** 6 (شقة، فيلا، أرض، محل، مكتب، مزرعة)
- **أنواع العروض:** 3 (للبيع، للإيجار، للبيع أو الإيجار)

### المكاتب والاشتراكات:
- **المكاتب:** 8
- **الاشتراكات:** 8
- **المدفوعات:** 8
- **مستخدمي المكاتب:** 8 (Owners)

### العقارات:
- **العقارات:** ~100+
- **صور العقارات:** ~300+

---

## 🔐 بيانات تسجيل الدخول:

### لوحة التحكم الإدارية:
**URL:** `http://localhost:8000/admin/login`

| الدور | البريد الإلكتروني | كلمة المرور |
|------|-------------------|-------------|
| Super Admin | admin@aqar.com | password |
| Admin | admin2@aqar.com | password |
| Manager | manager@aqar.com | password |
| Editor | editor@aqar.com | password |
| Data Entry | dataentry@aqar.com | password |
| Viewer | viewer@aqar.com | password |

---

### API للمكاتب:
**Base URL:** `http://localhost:8000/api/office`

**مثال:**
- **Email:** العقارات-الذهبية@example.com
- **Password:** password

---

## 📝 ملاحظات مهمة:

1. ✅ جميع كلمات المرور: `password`
2. ✅ البيانات مترابطة ومنطقية
3. ✅ يمكن تشغيل Seeders عدة مرات (سيتم حذف البيانات القديمة)
4. ✅ استخدم `migrate:fresh --seed` لإعادة بناء قاعدة البيانات من الصفر
5. ✅ للاختبار: استخدم Postman Collection المرفق

---

## 🧪 الاختبار:

بعد تشغيل Seeders:

1. **لوحة التحكم:**
   - افتح: `http://localhost:8000/admin/login`
   - سجل دخول بـ: `admin@aqar.com` / `password`

2. **API:**
   - استورد: `Aqar-Office-API-v2.3.postman_collection.json`
   - سجل دخول من: `POST /api/office/login`
   - جرب الـ endpoints

---

## 🔄 إعادة التشغيل:

لإعادة بناء قاعدة البيانات من الصفر:

```bash
php artisan migrate:fresh --seed
```

⚠️ **تحذير:** هذا الأمر سيحذف جميع البيانات الموجودة!

---

## 📚 التوثيق:

للمزيد من المعلومات، راجع:
- `docs/HOW-TO-RUN-TEST-DATA.md`
- `docs/DEFAULT-USERS.md`
- `docs/API-TESTING-GUIDE.md`

---

**آخر تحديث:** 2026-05-14  
**الإصدار:** v2.3
