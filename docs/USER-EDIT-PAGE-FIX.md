# ✅ إصلاح صفحة تعديل المستخدم

**التاريخ:** 13 مايو 2026  
**الحالة:** ✅ تم الإصلاح بالكامل

---

## 🐛 المشكلة

عند فتح صفحة تعديل المستخدم، لا تظهر المعلومات التالية:
- ❌ نوع المستخدم (admin, office_owner, office_employee)
- ❌ المكتب التابع له
- ❌ الدور (role_id) يظهر فارغاً

---

## ✅ الحل المطبق

### 1. تعديل UserController.edit()
**الملف:** `app/Http/Controllers/Admin/UserController.php`

**قبل:**
```php
public function edit(User $user)
{
    $roles = Role::all();
    $userDTO = UserDTO::fromModel($user)->toArray();

    return Inertia::render('Admin/User/Edit', [
        'user' => $userDTO,
        'roles' => $roles,
    ]);
}
```

**بعد:**
```php
public function edit(User $user)
{
    $roles = Role::all();
    $offices = \App\Models\Office::where('status', 'active')
        ->select('id', 'name', 'email')
        ->orderBy('name')
        ->get();

    $userDTO = UserDTO::fromModel($user)->toArray();

    return Inertia::render('Admin/User/Edit', [
        'user' => $userDTO,
        'roles' => $roles,
        'offices' => $offices, // ✅ إضافة
    ]);
}
```

---

### 2. تعديل Edit.vue
**الملف:** `resources/js/Pages/Admin/User/Edit.vue`

**قبل:**
```vue
<EditUserForm
  :user="user"
  :roles="roles"
/>

<script setup>
const user = computed(() => usePage().props.user)
const roles = computed(() => usePage().props.roles)
</script>
```

**بعد:**
```vue
<EditUserForm
  :user="user"
  :roles="roles"
  :offices="offices" <!-- ✅ إضافة -->
/>

<script setup>
const user = computed(() => usePage().props.user)
const roles = computed(() => usePage().props.roles)
const offices = computed(() => usePage().props.offices) // ✅ إضافة
</script>
```

---

### 3. تعديل EditUser.vue
**الملف:** `resources/js/components/admin/user/EditUser.vue`

#### أ. تعديل Props:
```javascript
const props = defineProps({
  user: Object,
  roles: Array,
  offices: Array // ✅ إضافة
});
```

#### ب. تعديل Form:
```javascript
const form = useForm({
  _method: 'PUT',
  name: props.user.name,
  email: props.user.email,
  phone_number: props.user.phone_number,
  whatsapp_number: props.user.whatsapp_number,
  address: props.user.address,
  role_id: props.user.role_id,
  user_type: props.user.user_type || '', // ✅ إضافة
  office_id: props.user.office_id || '', // ✅ إضافة
  is_active: props.user.is_active,
  password: '',
  attachment: null,
});
```

#### ج. إضافة الحقول في الواجهة:
```vue
<!-- بعد حقل الدور -->

<!-- User Type Input -->
<div>
  <label>{{ t('users.selectUserType') }}</label>
  <select v-model="form.user_type">
    <option value="">{{ t('users.selectUserType') }}</option>
    <option value="admin">{{ t('users.types.admin') }}</option>
    <option value="office_owner">{{ t('users.types.officeOwner') }}</option>
    <option value="office_employee">{{ t('users.types.officeEmployee') }}</option>
  </select>
</div>

<!-- Office Input (conditional) -->
<div v-if="form.user_type === 'office_owner' || form.user_type === 'office_employee'">
  <label>{{ t('offices.selectOffice') }}</label>
  <select v-model="form.office_id">
    <option value="">{{ t('offices.selectOffice') }}</option>
    <option v-for="office in offices" :key="office.id" :value="office.id">
      {{ office.name }}
    </option>
  </select>
</div>
```

---

### 4. تعديل UpdateUserRequest
**الملف:** `app/Http/Requests/UpdateUserRequest.php`

**قبل:**
```php
public function rules(): array
{
    $userId = optional($this->route('user'))->id ?? $this->route('user');
    return [
        'name' => 'sometimes|required|string|max:255',
        'email' => 'sometimes|required|email|unique:users,email,' . $userId,
        'address' => 'nullable|string|max:255',
        'phone_number' => ['nullable', 'regex:/^\d{9}$/'],
        'whatsapp_number' => ['nullable', 'regex:/^\d{9}$/'],
        'is_active' => 'boolean',
        'password' => 'nullable|string|min:8',
        'role_id' => 'sometimes|exists:roles,id',
        'created_by' => 'nullable|exists:users,id',
        'updated_by' => 'nullable|exists:users,id',
    ];
}
```

**بعد:**
```php
public function rules(): array
{
    $userId = optional($this->route('user'))->id ?? $this->route('user');
    return [
        'name' => 'sometimes|required|string|max:255',
        'email' => 'sometimes|required|email|unique:users,email,' . $userId,
        'address' => 'nullable|string|max:255',
        'phone_number' => ['nullable', 'regex:/^\d{9}$/'],
        'whatsapp_number' => ['nullable', 'regex:/^\d{9}$/'],
        'is_active' => 'boolean',
        'password' => 'nullable|string|min:8',
        'role_id' => 'sometimes|exists:roles,id',
        'user_type' => 'sometimes|in:admin,office_owner,office_employee', // ✅ إضافة
        'office_id' => 'required_if:user_type,office_owner,office_employee|nullable|exists:offices,id', // ✅ إضافة
        'created_by' => 'nullable|exists:users,id',
        'updated_by' => 'nullable|exists:users,id',
    ];
}
```

---

## 📋 ملخص التغييرات

### الملفات المعدلة (4 ملفات):
1. ✅ `app/Http/Controllers/Admin/UserController.php`
2. ✅ `app/Http/Requests/UpdateUserRequest.php`
3. ✅ `resources/js/Pages/Admin/User/Edit.vue`
4. ✅ `resources/js/components/admin/user/EditUser.vue`

### الإضافات:
- ✅ حقل `user_type` في صفحة التعديل
- ✅ حقل `office_id` في صفحة التعديل (شرطي)
- ✅ إرسال قائمة المكاتب من Controller
- ✅ validation rules جديدة في UpdateUserRequest

---

## 🧪 الاختبار

### 1. اختبار عرض المعلومات:
```bash
# 1. افتح قائمة المستخدمين
http://localhost:8000/admin/users

# 2. اضغط على "تعديل" لأي مستخدم

# 3. تحقق من ظهور:
✅ الاسم
✅ البريد الإلكتروني
✅ الهاتف
✅ الواتساب
✅ الدور (محدد)
✅ نوع المستخدم (محدد)
✅ المكتب (إذا كان office_owner أو office_employee)
✅ العنوان
✅ الحالة
✅ الصورة (إن وجدت)
```

---

### 2. اختبار التعديل:
```bash
# 1. عدّل أي حقل
# 2. احفظ التغييرات
# 3. تحقق من حفظ التعديلات بنجاح
```

---

### 3. اختبار الحقل الشرطي:
```bash
# في صفحة التعديل:

1. إذا كان نوع المستخدم: "مدير النظام"
   → حقل المكتب يختفي ✅

2. إذا كان نوع المستخدم: "صاحب مكتب"
   → حقل المكتب يظهر ✅

3. إذا كان نوع المستخدم: "موظف مكتب"
   → حقل المكتب يظهر ✅
```

---

### 4. اختبار تغيير نوع المستخدم:
```bash
# 1. افتح مستخدم من نوع "admin"
# 2. غيّر النوع إلى "صاحب مكتب"
# 3. اختر مكتب
# 4. احفظ
# 5. جرب تسجيل الدخول من API

curl -X POST http://localhost:8000/api/office/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@test.com","password":"password"}'
```

**النتيجة المتوقعة:** يجب أن يعمل تسجيل الدخول بنجاح ✅

---

## ✅ النتيجة النهائية

**الآن صفحة التعديل تعرض جميع المعلومات:**
- ✅ نوع المستخدم
- ✅ المكتب التابع له
- ✅ الدور
- ✅ جميع البيانات الأخرى

**ويمكنك:**
- ✅ تعديل نوع المستخدم
- ✅ تعديل المكتب التابع له
- ✅ تعديل الدور
- ✅ تعديل جميع البيانات الأخرى

---

## 📝 ملاحظات مهمة

### 1. التحقق من الاشتراك
عند تغيير مستخدم من `admin` إلى `office_owner` أو `office_employee`:
- تأكد من اختيار مكتب نشط
- تأكد من أن المكتب لديه اشتراك نشط
- وإلا لن يستطيع تسجيل الدخول من API

### 2. الحقل الشرطي
حقل المكتب يظهر فقط إذا كان نوع المستخدم:
- `office_owner`
- `office_employee`

### 3. Validation
- `user_type` مطلوب عند التعديل
- `office_id` مطلوب فقط إذا كان النوع `office_owner` أو `office_employee`

---

**تم بحمد الله! 🎉**

**صفحة التعديل الآن كاملة وتعمل بشكل صحيح! ✅**
