# 🚀 Setup Property Types & Offer Types

## الأوامر المطلوبة للتشغيل

### 1️⃣ تشغيل Seeder للصلاحيات
```bash
cd aqar-system
php artisan db:seed --class=RolesPermissionsSeeder
```

### 2️⃣ منح الصلاحيات للمستخدم Admin
```bash
php artisan tinker
```

ثم في Tinker:
```php
$user = User::where('email', 'admin@aqar.com')->first();
$user->givePermissionTo([
    'property-types.view',
    'property-types.create',
    'property-types.update',
    'property-types.delete',
    'offer-types.view',
    'offer-types.create',
    'offer-types.update',
    'offer-types.delete'
]);
exit
```

### 3️⃣ توليد Ziggy Routes
```bash
php artisan ziggy:generate
```

### 4️⃣ مسح الـ Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 5️⃣ بناء Frontend (اختياري)
```bash
npm run build
# أو للتطوير:
npm run dev
```

---

## ✅ بعد التشغيل

1. سجل دخول كـ Admin: `admin@aqar.com` / `password`
2. ستجد في Sidebar قسم جديد: **"إدارة الأنواع"**
3. يحتوي على:
   - أنواع العقارات
   - أنواع العروض

---

## 📝 الروابط

- أنواع العقارات: `/property-types`
- أنواع العروض: `/offer-types`

---

**راجع:** `docs/phase10-1-completed.md` للتفاصيل الكاملة
