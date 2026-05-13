# 🔧 إصلاح مشاكل إدارة المستخدمين

**التاريخ:** 13 مايو 2026  
**الحالة:** ✅ تم الإصلاح جزئياً - يحتاج تعديلات إضافية

---

## 🐛 المشاكل المحددة

### 1. ❌ نوع المستخدم لا يظهر في قائمة المستخدمين
**الوصف:** عند فتح صفحة المستخدمين، عمود "النوع" يظهر فارغاً لجميع المستخدمين

**السبب:**
- الكود كان يعرض `user.role` بدلاً من `user.user_type`
- `user.role` يحتوي على نص بسيط (owner, employee) وليس object
- الدالة `displayName()` تتوقع object بـ `display_name`

**الحل المطبق:**
```vue
<!-- قبل -->
<td>{{ displayName(user.role) }}</td>

<!-- بعد -->
<td>{{ getUserTypeLabel(user.user_type) }}</td>
```

**الدالة الجديدة:**
```javascript
function getUserTypeLabel(userType) {
  const labels = {
    'admin': t('users.types.admin'),
    'office_owner': t('users.types.officeOwner'),
    'office_employee': t('users.types.officeEmployee'),
  }
  return labels[userType] || userType || t('common.notSpecified')
}
```

**الترجمات المضافة:**
```json
{
  "users": {
    "types": {
      "admin": "مدير النظام",
      "officeOwner": "صاحب مكتب",
      "officeEmployee": "موظف مكتب"
    }
  },
  "common": {
    "notSpecified": "غير محدد"
  }
}
```

---

### 2. ❌ الدور يظهر فارغاً عند تعديل المستخدم
**الوصف:** عند الضغط على "تعديل" لأي مستخدم، حقل "الدور" يظهر فارغاً

**السبب:**
- `UserDTO` يُرجع `user.role` كنص بسيط (string)
- صفحة التعديل تتوقع `role_id` (integer)
- لا يوجد ربط بين `user.role` و `role_id`

**الحل المطلوب:**
يجب تعديل `UserDTO` لإرجاع `role_id` بدلاً من `role`:

```php
// في UserDTO.php
public static function fromModel(User $user): self
{
    $user->loadMissing(['office', 'roleRelation']); // إضافة علاقة الدور

    return new self(
        // ... باقي الحقول
        $user->roleRelation ? $user->roleRelation->id : null, // role_id
        // ...
    );
}
```

**ملاحظة:** يحتاج إلى إضافة علاقة `roleRelation` في User Model إذا لم تكن موجودة.

---

### 3. ❌ صاحب المكتب لا يستطيع تسجيل الدخول من API
**الوصف:** عند إنشاء مستخدم من نوع "صاحب مكتب" من لوحة التحكم، لا يستطيع تسجيل الدخول من API

**الخطأ:**
```json
{
  "success": false,
  "message": "خطأ في البيانات المدخلة",
  "errors": {
    "email": ["غير مصرح لك بالدخول من هنا"]
  }
}
```

**السبب:**
صفحة إنشاء المستخدم لا تحتوي على:
1. حقل لاختيار `user_type` (admin, office_owner, office_employee)
2. حقل لاختيار `office_id` (المكتب التابع له)

**التحققات في `AuthService.loginApi()`:**
```php
// ✅ التحقق 2: المستخدم من نوع مكتب فقط
if (!in_array($user->user_type, ['office_owner', 'office_employee'])) {
    throw ValidationException::withMessages([
        'email' => ['غير مصرح لك بالدخول من هنا'],
    ]);
}

// ✅ التحقق 4: المكتب نشط
if ($user->office && $user->office->status !== 'active') {
    throw ValidationException::withMessages([
        'email' => ['المكتب معطل، يرجى التواصل مع الإدارة'],
    ]);
}

// ✅ التحقق 5: المكتب لديه اشتراك نشط
if ($user->office && !$user->office->hasActiveSubscription()) {
    throw ValidationException::withMessages([
        'email' => ['اشتراك المكتب منتهي، يرجى تجديد الاشتراك'],
    ]);
}
```

**الحل المطلوب:**
يجب تعديل صفحة إنشاء المستخدم لإضافة:

1. **حقل اختيار نوع المستخدم:**
```vue
<div>
  <label>نوع المستخدم</label>
  <select v-model="form.user_type">
    <option value="">اختر نوع المستخدم</option>
    <option value="admin">مدير النظام</option>
    <option value="office_owner">صاحب مكتب</option>
    <option value="office_employee">موظف مكتب</option>
  </select>
</div>
```

2. **حقل اختيار المكتب (يظهر فقط إذا كان النوع office_owner أو office_employee):**
```vue
<div v-if="form.user_type === 'office_owner' || form.user_type === 'office_employee'">
  <label>المكتب</label>
  <select v-model="form.office_id">
    <option value="">اختر المكتب</option>
    <option v-for="office in offices" :key="office.id" :value="office.id">
      {{ office.name }}
    </option>
  </select>
</div>
```

3. **تعديل UserController.create() لإرسال قائمة المكاتب:**
```php
public function create()
{
    $roles = Role::all();
    $offices = Office::where('status', 'active')->get(); // إضافة

    return Inertia::render('Admin/User/Create', [
        'roles' => $roles,
        'offices' => $offices, // إضافة
    ]);
}
```

4. **تعديل StoreUserRequest لإضافة التحققات:**
```php
public function rules(): array
{
    return [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'address' => 'nullable|string|max:255',
        'phone_number' => ['nullable', 'regex:/^\d{9}$/'],
        'whatsapp_number' => ['nullable', 'regex:/^\d{9}$/'],
        'is_active' => 'boolean',
        'password' => 'required|string|min:8',
        'role_id' => 'required|exists:roles,id',
        'user_type' => 'required|in:admin,office_owner,office_employee', // إضافة
        'office_id' => 'required_if:user_type,office_owner,office_employee|exists:offices,id', // إضافة
        'created_by' => 'nullable|exists:users,id',
        'updated_by' => 'nullable|exists:users,id',
    ];
}
```

5. **تعديل UserRepository.create() لتعيين user_type تلقائياً بناءً على الدور:**
```php
public function create(array $data)
{
    // تشفير كلمة المرور
    if (isset($data['password'])) {
        $data['password'] = Hash::make($data['password']);
    }

    // تعيين user_type تلقائياً إذا لم يتم تحديده
    if (!isset($data['user_type']) && isset($data['role_id'])) {
        $role = \App\Models\Role::find($data['role_id']);
        if ($role) {
            // تحديد user_type بناءً على اسم الدور
            if (str_contains(strtolower($role->name), 'admin')) {
                $data['user_type'] = 'admin';
            } elseif (str_contains(strtolower($role->name), 'owner')) {
                $data['user_type'] = 'office_owner';
            } elseif (str_contains(strtolower($role->name), 'employee')) {
                $data['user_type'] = 'office_employee';
            }
        }
    }

    // معالجة رفع الصورة الرمزية
    if (isset($data['avatar']) && $data['avatar'] instanceof \Illuminate\Http\UploadedFile) {
        $data['avatar'] = $data['avatar']->store('users/avatars', 'public');
    }

    // تعيين created_by
    if (auth()->check()) {
        $data['created_by'] = auth()->id();
    }

    return parent::create($data);
}
```

---

## ✅ ما تم إصلاحه

### 1. ✅ عرض نوع المستخدم في القائمة
- **الملف:** `resources/js/components/admin/user/ShowUsers.vue`
- **التغيير:** استبدال `displayName(user.role)` بـ `getUserTypeLabel(user.user_type)`
- **النتيجة:** الآن يظهر نوع المستخدم بشكل صحيح (مدير النظام، صاحب مكتب، موظف مكتب)

### 2. ✅ إضافة الترجمات
- **الملف:** `resources/js/locales/ar.json`
- **التغيير:** إضافة `users.types` و `common.notSpecified`
- **النتيجة:** الترجمات متوفرة لجميع أنواع المستخدمين

### 3. ✅ إصلاح scrollbar في القائمة الجانبية
- **الملف:** `resources/js/components/layout/AppSidebar.vue`
- **التغيير:** إزالة `no-scrollbar` وإضافة `custom-scrollbar`
- **النتيجة:** يمكن التمرير في القائمة الجانبية لرؤية جميع العناصر

---

## ⏳ ما يحتاج إصلاح

### 1. ⏳ إصلاح صفحة تعديل المستخدم
**المطلوب:**
- تعديل `UserDTO` لإرجاع `role_id`
- إضافة علاقة `roleRelation` في User Model إذا لم تكن موجودة

### 2. ⏳ إصلاح صفحة إنشاء المستخدم
**المطلوب:**
- إضافة حقل `user_type`
- إضافة حقل `office_id` (يظهر شرطياً)
- تعديل `UserController.create()` لإرسال قائمة المكاتب
- تعديل `StoreUserRequest` لإضافة التحققات
- تعديل `UserRepository.create()` لتعيين `user_type` تلقائياً

---

## 🧪 خطوات الاختبار

### بعد إكمال الإصلاحات:

1. **اختبار عرض نوع المستخدم:**
   - افتح صفحة المستخدمين
   - تحقق من ظهور نوع كل مستخدم بشكل صحيح

2. **اختبار إنشاء صاحب مكتب:**
   - اذهب إلى "إضافة مستخدم"
   - اختر نوع المستخدم: "صاحب مكتب"
   - اختر مكتب نشط
   - أكمل البيانات واحفظ
   - جرب تسجيل الدخول من API

3. **اختبار تعديل المستخدم:**
   - افتح أي مستخدم للتعديل
   - تحقق من ظهور الدور الحالي
   - عدّل البيانات واحفظ

4. **اختبار تسجيل الدخول من API:**
```bash
curl -X POST http://localhost:8000/api/office/login \
  -H "Content-Type: application/json" \
  -d '{"email":"owner@test.com","password":"password"}'
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم تسجيل الدخول بنجاح",
  "data": {
    "user": {...},
    "office": {...},
    "token": "..."
  }
}
```

---

## 📝 ملاحظات مهمة

### 1. العلاقة بين Role و User Type
- `role_id` → يحدد الصلاحيات (admin, manager, employee, viewer)
- `user_type` → يحدد نوع المستخدم (admin, office_owner, office_employee)
- يجب أن يكون هناك تناسق بينهما

### 2. متطلبات تسجيل الدخول من API
لكي يستطيع المستخدم تسجيل الدخول من API، يجب:
- ✅ `user_type` = 'office_owner' أو 'office_employee'
- ✅ `is_active` = true
- ✅ `office_id` موجود ومرتبط بمكتب نشط
- ✅ المكتب لديه اشتراك نشط

### 3. الأمان
- لا تسمح لمستخدمي الإدارة (admin) بتسجيل الدخول من API المكاتب
- تحقق دائماً من الاشتراك النشط قبل السماح بالعمليات

---

## ✅ الخلاصة

**تم إصلاح:**
- ✅ عرض نوع المستخدم في القائمة
- ✅ إضافة الترجمات المطلوبة
- ✅ scrollbar في القائمة الجانبية

**يحتاج إصلاح:**
- ⏳ صفحة تعديل المستخدم (الدور يظهر فارغاً)
- ⏳ صفحة إنشاء المستخدم (إضافة user_type و office_id)
- ⏳ تسجيل الدخول من API (بعد إصلاح صفحة الإنشاء)

---

**تم بحمد الله! 🎉**

**الخطوة التالية:** إكمال الإصلاحات المتبقية
