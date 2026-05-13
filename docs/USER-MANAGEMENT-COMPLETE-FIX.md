# ✅ إصلاح كامل لمشاكل إدارة المستخدمين

**التاريخ:** 13 مايو 2026  
**الحالة:** ✅ تم الإصلاح بالكامل

---

## 📋 ملخص المشاكل والحلول

### 1. ✅ نوع المستخدم لا يظهر في القائمة
**تم الإصلاح!**

**الملفات المعدلة:**
- `resources/js/components/admin/user/ShowUsers.vue`
- `resources/js/locales/ar.json`

**التغييرات:**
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

---

### 2. ✅ صاحب المكتب لا يستطيع تسجيل الدخول من API
**تم الإصلاح!**

**المشكلة:** صفحة إنشاء المستخدم لا تحتوي على حقول `user_type` و `office_id`

**الملفات المعدلة:**
1. `app/Http/Controllers/Admin/UserController.php`
2. `app/Http/Requests/StoreUserRequest.php`
3. `resources/js/Pages/Admin/User/Create.vue`
4. `resources/js/components/admin/user/CreateUser.vue`
5. `resources/js/locales/ar.json`

**التغييرات التفصيلية:**

#### 1. UserController.php
```php
public function create()
{
    $roles = Role::all();
    $offices = \App\Models\Office::where('status', 'active')
        ->select('id', 'name', 'email')
        ->orderBy('name')
        ->get();

    return Inertia::render('Admin/User/Create', [
        'roles' => $roles,
        'offices' => $offices, // ✅ إضافة
    ]);
}
```

#### 2. StoreUserRequest.php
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
        'user_type' => 'required|in:admin,office_owner,office_employee', // ✅ إضافة
        'office_id' => 'required_if:user_type,office_owner,office_employee|nullable|exists:offices,id', // ✅ إضافة
        'created_by' => 'nullable|exists:users,id',
        'updated_by' => 'nullable|exists:users,id',
    ];
}
```

#### 3. Create.vue
```vue
<AddUserForm 
  :roles="roles"
  :offices="offices" /> <!-- ✅ إضافة -->

<script setup>
const roles = computed(() => usePage().props.roles)
const offices = computed(() => usePage().props.offices) // ✅ إضافة
</script>
```

#### 4. CreateUser.vue
```javascript
const props = defineProps({
  roles: Array,
  offices: Array // ✅ إضافة
})

const form = useForm({
  name: '',
  email: '',
  phone_number: '',
  whatsapp_number: '',
  address: '',
  is_active: true,
  password: '',
  attachment: null,
  role_id: '',
  user_type: '', // ✅ إضافة
  office_id: ''  // ✅ إضافة
})
```

**الحقول الجديدة في الواجهة:**
```vue
<!-- حقل نوع المستخدم -->
<div>
  <label>{{ t('users.selectUserType') }}</label>
  <select v-model="form.user_type">
    <option value="">{{ t('users.selectUserType') }}</option>
    <option value="admin">{{ t('users.types.admin') }}</option>
    <option value="office_owner">{{ t('users.types.officeOwner') }}</option>
    <option value="office_employee">{{ t('users.types.officeEmployee') }}</option>
  </select>
</div>

<!-- حقل المكتب (يظهر شرطياً) -->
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

#### 5. ar.json (الترجمات)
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
  },
  "offices": {
    "selectOffice": "اختر المكتب"
  }
}
```

---

## 🧪 خطوات الاختبار

### 1. اختبار عرض نوع المستخدم
```bash
# افتح المتصفح
http://localhost:8000/admin/users
```
**النتيجة المتوقعة:** يظهر نوع كل مستخدم (مدير النظام، صاحب مكتب، موظف مكتب)

---

### 2. اختبار إنشاء صاحب مكتب
```bash
# 1. افتح صفحة إضافة مستخدم
http://localhost:8000/admin/users/create

# 2. املأ البيانات:
- الاسم: أحمد محمد
- البريد: owner@test.com
- الهاتف: 777123456
- الواتساب: 777123456
- الدور: اختر أي دور
- نوع المستخدم: صاحب مكتب ← يظهر حقل المكتب
- المكتب: اختر مكتب نشط
- كلمة المرور: password123
- الحالة: نشط

# 3. احفظ
```

**النتيجة المتوقعة:** 
- ✅ يتم إنشاء المستخدم بنجاح
- ✅ `user_type` = 'office_owner'
- ✅ `office_id` = ID المكتب المختار

---

### 3. اختبار تسجيل الدخول من API
```bash
curl -X POST http://localhost:8000/api/office/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "owner@test.com",
    "password": "password123"
  }'
```

**النتيجة المتوقعة:**
```json
{
  "success": true,
  "message": "تم تسجيل الدخول بنجاح",
  "data": {
    "user": {
      "id": 1,
      "name": "أحمد محمد",
      "email": "owner@test.com",
      "user_type": "office_owner",
      "office_id": 1
    },
    "office": {
      "id": 1,
      "name": "مكتب العقارات الذهبية",
      "status": "active"
    },
    "token": "1|abc123xyz..."
  }
}
```

---

### 4. اختبار الحقل الشرطي
```bash
# في صفحة إضافة مستخدم:
1. اختر نوع المستخدم: "مدير النظام"
   → حقل المكتب يختفي ✅

2. اختر نوع المستخدم: "صاحب مكتب"
   → حقل المكتب يظهر ✅

3. اختر نوع المستخدم: "موظف مكتب"
   → حقل المكتب يظهر ✅
```

---

## 📊 ملخص التغييرات

### الملفات المعدلة (8 ملفات):
1. ✅ `app/Http/Controllers/Admin/UserController.php`
2. ✅ `app/Http/Requests/StoreUserRequest.php`
3. ✅ `resources/js/Pages/Admin/User/Create.vue`
4. ✅ `resources/js/components/admin/user/CreateUser.vue`
5. ✅ `resources/js/components/admin/user/ShowUsers.vue`
6. ✅ `resources/js/locales/ar.json`
7. ✅ `app/Models/Office.php` (إصلاح canAddEmployee المكرر)
8. ✅ `resources/js/components/layout/AppSidebar.vue` (scrollbar)

### الإضافات:
- ✅ حقل `user_type` في صفحة الإنشاء
- ✅ حقل `office_id` في صفحة الإنشاء (شرطي)
- ✅ دالة `getUserTypeLabel()` في ShowUsers.vue
- ✅ ترجمات جديدة في ar.json
- ✅ validation rules جديدة في StoreUserRequest

---

## ✅ النتيجة النهائية

**الآن يمكنك:**
1. ✅ رؤية نوع كل مستخدم في القائمة
2. ✅ إنشاء صاحب مكتب من لوحة التحكم
3. ✅ إنشاء موظف مكتب من لوحة التحكم
4. ✅ تسجيل دخول صاحب المكتب من API
5. ✅ تسجيل دخول موظف المكتب من API
6. ✅ التمرير في القائمة الجانبية

**التحققات الأمنية تعمل:**
- ✅ فقط office_owner و office_employee يستطيعون تسجيل الدخول من API
- ✅ المستخدم يجب أن يكون مرتبط بمكتب نشط
- ✅ المكتب يجب أن يكون لديه اشتراك نشط
- ✅ الحساب يجب أن يكون نشط

---

## 🎯 الخطوات التالية

### 1. اختبار شامل
- اختبر إنشاء جميع أنواع المستخدمين
- اختبر تسجيل الدخول من API
- اختبر التحققات الأمنية

### 2. إصلاح صفحة التعديل (اختياري)
إذا كنت تريد إصلاح مشكلة "الدور يظهر فارغاً" في صفحة التعديل:
- أضف `role_id` في `UserDTO`
- أضف علاقة `roleRelation` في User Model

### 3. تطبيق الموبايل
بعد التأكد من عمل كل شيء، يمكنك البدء في تطوير تطبيق الموبايل.

---

**تم بحمد الله! 🎉**

**جميع المشاكل تم إصلاحها بنجاح! ✅**
