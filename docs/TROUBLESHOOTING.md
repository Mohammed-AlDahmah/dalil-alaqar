# 🔧 دليل حل المشاكل - Troubleshooting

## المشكلة: زر "إضافة مكتب" لا يستجيب

### الأعراض:
- الضغط على زر "إضافة مكتب" في صفحة قائمة المكاتب لا يؤدي إلى أي شيء
- لا يتم الانتقال إلى صفحة الإضافة

### الأسباب المحتملة:

#### 1️⃣ **مشكلة في الصلاحيات**
**التحقق:**
```bash
cd aqar-system
php artisan tinker
```

```php
$user = \App\Models\User::where('email', 'admin@aqar.com')->first();
$user->can('offices.create'); // يجب أن يكون true
```

**الحل:**
إذا كانت النتيجة `false`، قم بإعادة تشغيل Seeders:
```bash
php artisan migrate:fresh --seed
```

---

#### 2️⃣ **مشكلة في Ziggy Routes**
**التحقق:**
افتح Console في المتصفح (F12) واكتب:
```javascript
route('admin.offices.create')
```

**الحل:**
إذا ظهر خطأ، قم بتحديث Ziggy:
```bash
php artisan ziggy:generate
```

---

#### 3️⃣ **مشكلة في JavaScript**
**التحقق:**
افتح Console في المتصفح (F12) وابحث عن أخطاء JavaScript

**الحل:**
1. تأكد من أن Vite يعمل:
```bash
npm run dev
```

2. امسح cache المتصفح (Ctrl+Shift+Delete)

3. أعد تحميل الصفحة (Ctrl+F5)

---

#### 4️⃣ **مشكلة في Inertia.js**
**التحقق:**
افتح Network tab في المتصفح وتحقق من الطلبات

**الحل:**
```bash
# امسح cache Laravel
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# أعد تشغيل الخوادم
php artisan serve
npm run dev
```

---

### خطوات التشخيص السريع:

1. **افتح Console في المتصفح** (F12 → Console)
2. **اضغط على زر "إضافة مكتب"**
3. **تحقق من الرسائل في Console:**
   - `handleCreateClick called` - الزر يعمل ✅
   - `canCreate: true` - الصلاحيات موجودة ✅
   - `Navigating to: http://...` - الرابط صحيح ✅

4. **إذا لم تظهر أي رسائل:**
   - المشكلة في event listener
   - تحقق من أن الزر غير معطل (`disabled`)

5. **إذا ظهرت رسالة `No permission to create`:**
   - المشكلة في الصلاحيات
   - راجع القسم 1️⃣ أعلاه

---

### الحل النهائي (إذا لم ينجح شيء):

```bash
# 1. أوقف جميع الخوادم (Ctrl+C)

# 2. امسح جميع الـ cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear

# 3. أعد بناء assets
npm run build

# 4. أعد تشغيل الخوادم
php artisan serve
npm run dev

# 5. امسح cache المتصفح وأعد تحميل الصفحة
```

---

## مشاكل أخرى شائعة

### المشكلة: "Route [admin.offices.index] not defined"

**الحل:**
```bash
php artisan route:list | grep offices
php artisan ziggy:generate
```

---

### المشكلة: "Permission denied" عند الوصول للصفحة

**الحل:**
تحقق من Middleware في `OfficeController`:
```php
$this->middleware('permission:offices.view')->only(['index', 'show']);
```

---

### المشكلة: صفحة بيضاء بدون أخطاء

**الحل:**
1. تحقق من Laravel logs:
```bash
tail -f storage/logs/laravel.log
```

2. تحقق من Vite console:
```bash
# في terminal حيث يعمل npm run dev
```

3. تحقق من Browser console (F12)

---

## معلومات مفيدة

### الخوادم المطلوبة:
- **Laravel**: `php artisan serve` → http://127.0.0.1:8000
- **Vite**: `npm run dev` → http://localhost:5173

### الملفات المهمة:
- `routes/web.php` - تعريف Routes
- `resources/js/ziggy.js` - Routes للـ JavaScript
- `resources/js/route.js` - Route helper
- `app/Http/Controllers/Admin/OfficeController.php` - Controller
- `resources/js/Pages/Admin/Office/Index.vue` - الصفحة الرئيسية
- `resources/js/components/admin/office/ShowOffices.vue` - مكون الجدول

### أوامر مفيدة:
```bash
# عرض جميع routes
php artisan route:list

# عرض routes المكاتب فقط
php artisan route:list | grep offices

# تحديث Ziggy
php artisan ziggy:generate

# إعادة تشغيل Seeders
php artisan migrate:fresh --seed

# مسح جميع الـ cache
php artisan optimize:clear
```

---

**✅ إذا اتبعت هذه الخطوات ولم تحل المشكلة، تحقق من:**
1. Browser Console (F12 → Console)
2. Network Tab (F12 → Network)
3. Laravel Logs (`storage/logs/laravel.log`)
4. Vite Terminal Output
