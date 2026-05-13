# ملاحظات حرجة - يجب قراءتها قبل التنفيذ ⚠️

**تاريخ الإنشاء:** 7 مايو 2026  
**الحالة:** نشط - يجب المراجعة دائماً

---

## 🚨 ملاحظة 1: أمان المصادقة (Authentication Security)

### المشكلة:
عندنا جدول `users` واحد يحتوي على:
- مستخدمي الإدارة (`user_type = 'admin'`)
- مستخدمي المكاتب (`user_type = 'office_owner'` أو `'office_employee'`)

### الخطر:
**⚠️ بدون حماية صحيحة:**
- مستخدم إدارة يمكنه الدخول من تطبيق المكاتب ❌
- مستخدم مكتب يمكنه الدخول من لوحة الإدارة ❌

**هذا خطأ أمني خطير!** 🚨

### الحل المطلوب:

#### 1. استخدام Guards مختلفة:
```php
// config/auth.php
'guards' => [
    'web' => [
        'driver' => 'session',      // للإدارة
        'provider' => 'users',
    ],
    'office' => [
        'driver' => 'sanctum',      // للمكاتب
        'provider' => 'users',
    ],
],
```

#### 2. إنشاء Middleware للتحقق:
- **CheckAdminUser** - يتحقق من `user_type = 'admin'`
- **CheckOfficeUser** - يتحقق من `user_type IN ('office_owner', 'office_employee')`

#### 3. تطبيق الحماية في Routes:
- **لوحة الإدارة:** `/admin/*` + Middleware `['auth', 'check.admin.user']`
- **API المكاتب:** `/api/office/*` + Middleware `['auth:sanctum', 'check.office.user']`

#### 4. التحقق في Controllers:
- **Admin\AuthController::login()** - يتحقق من `user_type = 'admin'`
- **Api\Office\AuthController::login()** - يتحقق من `user_type IN ('office_owner', 'office_employee')`

### الملف الكامل:
📄 **اقرأ:** `aqar-system/docs/AUTHENTICATION-SECURITY.md`

### متى يجب التنفيذ:
- ✅ **قبل المرحلة 9** (لوحة التحكم الإدارية)
- ✅ **قبل المرحلة 10** (API للمكاتب)

### Checklist:
- [ ] إنشاء `CheckAdminUser` Middleware
- [ ] إنشاء `CheckOfficeUser` Middleware
- [ ] تسجيل Middleware في `bootstrap/app.php`
- [ ] تطبيق Middleware في `routes/web.php`
- [ ] تطبيق Middleware في `routes/api.php`
- [ ] التحقق من `user_type` في `Admin\AuthController::login()`
- [ ] التحقق من `user_type` في `Api\Office\AuthController::login()`
- [ ] اختبار: مستخدم إدارة لا يستطيع الدخول من API
- [ ] اختبار: مستخدم مكتب لا يستطيع الدخول من Web

---

## 📊 ملخص الحماية المطلوبة:

| الطبقة | الإدارة (Web) | المكاتب (API) |
|--------|--------------|---------------|
| **المصادقة** | Session (`auth` guard) | Sanctum Token (`auth:sanctum`) |
| **التحقق من النوع** | `user_type = 'admin'` | `user_type IN ('office_owner', 'office_employee')` |
| **Middleware** | `check.admin.user` | `check.office.user` |
| **Routes** | `/admin/*` | `/api/office/*` |
| **Controller** | `Admin\AuthController` | `Api\Office\AuthController` |

---

## 🔗 ملفات ذات صلة:

- 📄 `docs/AUTHENTICATION-SECURITY.md` - **الدليل الكامل للأمان** (يحتوي على الكود الكامل)
- 📄 `docs/PROJECT-OVERVIEW.md` - نظرة عامة على المشروع
- 📄 `docs/tasks.md` - خطة التنفيذ
- 📄 `app/Models/User.php` - Model المستخدم
- 📄 `config/auth.php` - إعدادات المصادقة

---

## ⚠️ تحذيرات:

1. **لا تنسى** تطبيق Middleware في جميع Routes المحمية
2. **لا تعتمد** على Frontend فقط للحماية - يجب الحماية في Backend
3. **تأكد** من التحقق من `user_type` في كل من:
   - Login Controller
   - Middleware
   - Routes
4. **اختبر** جميع السيناريوهات قبل النشر

---

## 📝 إضافة ملاحظات جديدة:

عند إضافة ملاحظة حرجة جديدة، اتبع هذا التنسيق:

```markdown
## 🚨 ملاحظة X: [عنوان الملاحظة]

### المشكلة:
[وصف المشكلة]

### الخطر:
[ما الذي يمكن أن يحدث]

### الحل المطلوب:
[الخطوات المطلوبة]

### الملف الكامل:
[رابط للملف التفصيلي إن وجد]

### متى يجب التنفيذ:
[المرحلة المطلوبة]

### Checklist:
- [ ] خطوة 1
- [ ] خطوة 2
```

---

**✅ يجب مراجعة هذا الملف دائماً قبل بدء أي مرحلة جديدة!**

**آخر تحديث:** 7 مايو 2026
