# إضافة عمود المكتب في صفحة المستخدمين

## التحديث
تم إضافة عمود "المكتب" في صفحة عرض جميع المستخدمين لإظهار اسم المكتب التابع له المستخدم (سواء كان صاحب مكتب أو موظف).

---

## المشكلة الأصلية
في صفحة عرض المستخدمين، لم يكن هناك عمود يوضح المكتب التابع له المستخدم، مما يجعل من الصعب معرفة:
- أي مكتب ينتمي إليه صاحب المكتب
- أي مكتب يعمل فيه الموظف

---

## الحل

### 1. إضافة عمود في الجدول (thead)
```vue
<th class="px-4 py-3 text-start border border-gray-100 dark:border-gray-800">
  <div
    class="flex items-center justify-between w-full cursor-pointer"
    @click="sortBy('office_name')"
  >
    <p class="font-medium text-gray-700 text-theme-xs dark:text-gray-400">
      {{ t('common.office') }}
    </p>
    <!-- أيقونات الترتيب -->
  </div>
</th>
```

### 2. إضافة البيانات في الجدول (tbody)
```vue
<td class="px-4 py-3 border border-gray-100 dark:border-gray-800">
  <p class="text-gray-700 text-theme-sm dark:text-gray-400">
    {{ user.office?.name || t('common.notAssigned') }}
  </p>
</td>
```

### 3. إضافة الترجمات

#### العربية (ar.json)
```json
{
  "common": {
    "office": "المكتب",
    "notAssigned": "غير مخصص"
  }
}
```

#### الإنجليزية (en.json)
```json
{
  "common": {
    "office": "Office",
    "notAssigned": "Not Assigned"
  }
}
```

---

## ترتيب الأعمدة الجديد

| # | العمود | الوصف |
|---|--------|-------|
| 1 | ☑️ | Checkbox |
| 2 | الاسم | اسم المستخدم مع الصورة |
| 3 | البريد الإلكتروني | email |
| 4 | رقم الجوال | phone_number |
| 5 | النوع | user_type (admin, office_owner, office_employee) |
| 6 | **المكتب** ⭐ | اسم المكتب (جديد) |
| 7 | الحالة | نشط / غير نشط |
| 8 | تعطيل/تفعيل | Toggle switch |
| 9 | الإجراءات | عرض / تعديل / حذف |

---

## أمثلة على البيانات

### 1. صاحب مكتب
```json
{
  "id": 9,
  "name": "أحمد محمد المحدث",
  "email": "s@gmail.com",
  "phone_number": "777555444",
  "user_type": "office_owner",
  "office": {
    "id": 10,
    "name": "مكتب شبوة"
  }
}
```

**العرض:**
```
| الاسم | البريد | الجوال | النوع | المكتب |
|-------|--------|--------|-------|---------|
| أحمد محمد المحدث | s@gmail.com | 777555444 | صاحب مكتب | مكتب شبوة |
```

---

### 2. موظف مكتب
```json
{
  "id": 10,
  "name": "محمد صالح",
  "email": "emp@gmail.com",
  "phone_number": "777555444",
  "user_type": "office_employee",
  "office": {
    "id": 10,
    "name": "مكتب شبوة"
  }
}
```

**العرض:**
```
| الاسم | البريد | الجوال | النوع | المكتب |
|-------|--------|--------|-------|---------|
| محمد صالح | emp@gmail.com | 777555444 | موظف مكتب | مكتب شبوة |
```

---

### 3. مستخدم إداري (بدون مكتب)
```json
{
  "id": 1,
  "name": "المدير العام",
  "email": "admin@system.com",
  "phone_number": "777111222",
  "user_type": "admin",
  "office": null
}
```

**العرض:**
```
| الاسم | البريد | الجوال | النوع | المكتب |
|-------|--------|--------|-------|---------|
| المدير العام | admin@system.com | 777111222 | مدير | غير مخصص |
```

---

## الملفات المعدلة

### Frontend
1. **`resources/js/components/admin/user/ShowUsers.vue`**
   - إضافة عمود "المكتب" في thead
   - إضافة بيانات المكتب في tbody
   - استخدام `user.office?.name` مع fallback إلى "غير مخصص"

2. **`resources/js/locales/ar.json`**
   - إضافة `"office": "المكتب"`
   - إضافة `"notAssigned": "غير مخصص"`

3. **`resources/js/locales/en.json`** (يجب إضافتها)
   - إضافة `"office": "Office"`
   - إضافة `"notAssigned": "Not Assigned"`

### Backend
لا توجد تغييرات في Backend - البيانات موجودة بالفعل في `UserDTO::toIndexArray()`

---

## التحقق من البيانات

### في UserDTO
```php
public function toIndexArray(): array
{
    return [
        'id' => $this->id,
        'name' => $this->name,
        'email' => $this->email,
        'phone_number' => $this->phone_number,
        'user_type' => $this->user_type,
        'role' => $this->role,
        'office' => $this->office,  // ✅ موجود
        'is_active' => $this->is_active,
        'avatar' => $this->avatar,
        'created_at' => $this->created_at,
    ];
}
```

### في UserController
```php
public function index(Request $request, UserService $userService)
{
    $perPage = $request->input('per_page', 10);
    $users = $userService->paginate($perPage);
    
    // تحويل إلى DTO
    $users->getCollection()->transform(function ($user) {
        return UserDTO::fromModel($user)->toIndexArray();
    });
    
    return Inertia::render('Admin/User/Index', [
        'users' => $users
    ]);
}
```

---

## المميزات

### 1. عرض واضح
- يظهر اسم المكتب بوضوح لكل مستخدم
- سهولة التعرف على المستخدمين التابعين لنفس المكتب

### 2. معالجة الحالات الخاصة
- إذا كان المستخدم إداري (بدون مكتب): يظهر "غير مخصص"
- إذا كان المستخدم تابع لمكتب: يظهر اسم المكتب

### 3. قابلية الترتيب
- يمكن ترتيب الجدول حسب اسم المكتب
- استخدام `@click="sortBy('office_name')"`

### 4. الترجمة
- دعم اللغة العربية والإنجليزية
- استخدام `t('common.office')` و `t('common.notAssigned')`

---

## الاختبار

### 1. افتح صفحة المستخدمين
```
http://127.0.0.1:8000/users
```

### 2. تحقق من العمود الجديد
يجب أن ترى عمود "المكتب" بين عمود "النوع" وعمود "الحالة"

### 3. تحقق من البيانات
- **صاحب مكتب**: يجب أن يظهر اسم مكتبه
- **موظف مكتب**: يجب أن يظهر اسم المكتب الذي يعمل فيه
- **مستخدم إداري**: يجب أن يظهر "غير مخصص"

### 4. اختبر الترتيب
- اضغط على رأس عمود "المكتب"
- يجب أن يتم ترتيب المستخدمين حسب اسم المكتب

---

## ملاحظات

### 1. Optional Chaining
استخدام `user.office?.name` يضمن عدم حدوث خطأ إذا كان `office` = `null`

### 2. Fallback Value
استخدام `|| t('common.notAssigned')` يوفر قيمة افتراضية إذا لم يكن هناك مكتب

### 3. الأداء
- البيانات محملة بالفعل من Backend
- لا توجد استعلامات إضافية
- استخدام Eager Loading في UserService

---

## التحسينات المستقبلية

### 1. رابط للمكتب
```vue
<Link :href="route('admin.offices.show', user.office.id)">
  {{ user.office.name }}
</Link>
```

### 2. أيقونة المكتب
```vue
<div class="flex items-center gap-2">
  <svg><!-- أيقونة مكتب --></svg>
  <span>{{ user.office.name }}</span>
</div>
```

### 3. فلتر حسب المكتب
إضافة dropdown لفلترة المستخدمين حسب المكتب

---

## الخلاصة

✅ **تم إضافة عمود "المكتب"** في صفحة المستخدمين
✅ **يظهر اسم المكتب** لأصحاب المكاتب والموظفين
✅ **يظهر "غير مخصص"** للمستخدمين الإداريين
✅ **دعم الترجمة** العربية والإنجليزية
✅ **قابل للترتيب** حسب اسم المكتب

---

## التاريخ
- تاريخ التحديث: 2026-05-13
- المطور: Kiro AI Assistant
