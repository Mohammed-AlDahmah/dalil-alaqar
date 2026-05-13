# 📚 الدروس المستفادة - Lessons Learned

## Phase 9.3 - إدارة المكاتب العقارية

### 🐛 الأخطاء التي واجهناها وحلولها:

---

## ❌ خطأ 1: APP_URL غير صحيح في .env

### المشكلة:
```env
APP_URL=http://localhost  ❌
```

### الأعراض:
- زر "إضافة مكتب" لا يعمل
- Ziggy يولد روابط خاطئة: `http://localhost/offices/create`
- AxiosError: Network Error

### الحل:
```env
APP_URL=http://127.0.0.1:8000  ✅
```

### الخطوات:
```bash
# 1. تحديث .env
APP_URL=http://127.0.0.1:8000

# 2. مسح cache
php artisan config:clear

# 3. إعادة توليد Ziggy
php artisan ziggy:generate
```

### الدرس:
✅ **دائماً تأكد من APP_URL يطابق عنوان الخادم بالضبط (مع البورت)**

---

## ❌ خطأ 2: Event name غير متطابق في DangerAlert

### المشكلة:
```vue
<!-- في ShowOffices.vue -->
<DangerAlert @cancel="closeDeleteModal" />  ❌

<!-- لكن DangerAlert يصدر -->
@close  ✅
```

### الأعراض:
- زر "إلغاء" في modal الحذف لا يعمل
- Modal لا يُغلق عند الضغط على "إلغاء"

### الحل:
```vue
<DangerAlert @close="closeDeleteModal" />  ✅
```

### الدرس:
✅ **تحقق دائماً من الـ events التي يصدرها المكون قبل استخدامه**
✅ **اقرأ defineEmits في المكون**

---

## ❌ خطأ 3: مسارات Imports خاطئة

### المشكلة:
```javascript
import Tooltip from '@/components/common/Tooltip.vue'  ❌
import DangerAlert from '@/components/common/DangerAlert.vue'  ❌
```

### الأعراض:
```
Failed to resolve import "@/components/common/Tooltip.vue"
```

### الحل:
```javascript
import Tooltip from '@/components/ui/Tooltip.vue'  ✅
import DangerAlert from '@/components/modals/DangerAlert.vue'  ✅
```

### الدرس:
✅ **تحقق من البنية الفعلية للمجلدات قبل الاستيراد**
✅ **استخدم fileSearch للعثور على الملفات**

---

## ❌ خطأ 4: Symbolic Link مفقود لـ Storage

### المشكلة:
```
public/storage → غير موجود  ❌
```

### الأعراض:
- صور الشعارات لا تظهر
- 404 Not Found للصور

### الحل:
```bash
php artisan storage:link  ✅
```

### الدرس:
✅ **دائماً قم بإنشاء symbolic link بعد setup المشروع**
✅ **أضفه في documentation للمطورين الجدد**

---

## ❌ خطأ 5: معالجة رفع الملفات مفقودة

### المشكلة:
```php
// في OfficeRepository
public function create(array $data)
{
    return parent::create($data);  ❌
    // لا يعالج الملفات!
}
```

### الأعراض:
- الشعار لا يُحفظ
- عمود logo في DB يبقى null

### الحل:
```php
public function create(array $data)
{
    // معالجة رفع الشعار
    if (isset($data['logo']) && $data['logo'] instanceof \Illuminate\Http\UploadedFile) {
        $data['logo'] = $data['logo']->store('offices/logos', 'public');
    }
    
    return parent::create($data);  ✅
}
```

### الدرس:
✅ **Repository يجب أن يعالج رفع الملفات قبل الحفظ**
✅ **تحقق من نوع البيانات (UploadedFile)**
✅ **احذف الملف القديم عند التحديث**

---

## ❌ خطأ 6: مشكلة في تحديث الملفات (PUT method)

### المشكلة:
```javascript
// في OfficeForm.vue
form.post(route('admin.offices.update', id))  ❌
// PUT لا يدعم multipart/form-data بشكل جيد
```

### الأعراض:
- التحديث لا يعمل مع الملفات
- الشعار لا يتحدث

### الحل:
```javascript
form.transform((data) => ({
  ...data,
  _method: 'PUT'  ✅
})).post(route('admin.offices.update', id), {
  forceFormData: true  ✅
})
```

### الدرس:
✅ **استخدم POST مع _method: 'PUT' للملفات**
✅ **أضف forceFormData: true في Inertia**

---

## ❌ خطأ 7: نصوص الترجمة مفقودة

### المشكلة:
```vue
{{ t('offices.addOffice') }}  ❌
// غير موجود في ar.json
```

### الأعراض:
- النصوص تظهر كـ keys بدلاً من الترجمة
- `offices.addOffice` بدلاً من "إضافة مكتب"

### الحل:
```json
// في ar.json
"offices": {
  "addOffice": "إضافة مكتب",
  "editOffice": "تعديل مكتب",
  ...
}
```

### الدرس:
✅ **أضف جميع النصوص في ملفات الترجمة أولاً**
✅ **تحقق من الترجمات قبل الاختبار**

---

## ❌ خطأ 8: رابط القائمة الجانبية مفقود

### المشكلة:
```vue
<!-- في AppSidebar.vue -->
<!-- لا يوجد رابط للمكاتب العقارية -->
```

### الأعراض:
- لا يمكن الوصول للصفحة من القائمة
- يجب كتابة الرابط يدوياً

### الحل:
```vue
{
  icon: BuildingIcon,
  name: t('menu.offices'),
  subItems: [
    {
      name: t('menu.officesList'),
      path: route('admin.offices.index'),
      permission: 'offices.view',
    },
  ],
}
```

### الدرس:
✅ **أضف الروابط في Sidebar فوراً بعد إنشاء الصفحات**
✅ **تحقق من الصلاحيات (permissions)**

---

## ❌ خطأ 9: المستخدمين الافتراضيين مفقودين

### المشكلة:
```php
// في UserSeeder
User::factory(31)->create();  ❌
// مستخدمين عشوائيين بدون صلاحيات
```

### الأعراض:
- لا يوجد حساب للدخول
- لا توجد صلاحيات

### الحل:
```php
$superAdmin = User::create([
    'email' => 'admin@aqar.com',
    'password' => Hash::make('password'),
    ...
]);
$superAdmin->assignRole('super-admin');
```

### الدرس:
✅ **أنشئ مستخدمين افتراضيين بصلاحيات معروفة**
✅ **وثّق بيانات الدخول في README**

---

## ❌ خطأ 10: صور الإشعارات غير موجودة

### المشكلة:
```javascript
userImage: '/images/user/user-02.jpg'  ❌
// الملف غير موجود
```

### الأعراض:
- صور مكسورة في الإشعارات
- 404 errors في Console

### الحل:
```vue
<!-- Avatar بالحرف الأول -->
<div v-if="!userImage" class="avatar">
  {{ userName.charAt(0) }}
</div>
```

### الدرس:
✅ **استخدم fallback للصور (Avatar بالحرف الأول)**
✅ **لا تعتمد على ملفات قد لا تكون موجودة**

---

## ❌ خطأ 11: العلاقات creator و updater مفقودة في Models

### المشكلة:
```php
// في DTO أو Controller
$plan->creator  ❌
// Call to undefined relationship [creator] on model
```

### الأعراض:
- خطأ عند محاولة الوصول لـ creator أو updater
- `Call to undefined relationship [creator]`
- `Call to undefined relationship [updater]`

### الحل الأول (غير موصى به):
```php
// في كل Model
public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}

public function updater()
{
    return $this->belongsTo(User::class, 'updated_by');
}
```

### الحل الأفضل ✅:
```php
// في BaseModel (مرة واحدة فقط)
abstract class BaseModel extends Model
{
    protected $fillable = [
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
```

### الدرس:
✅ **أضف العلاقات المشتركة في BaseModel**
✅ **جميع Models التي ترث من BaseModel ستحصل عليها تلقائياً**
✅ **لا حاجة لتكرار الكود في كل Model**

### Models المتأثرة:
- ✅ Plan (تم الإصلاح)
- ✅ Subscription (تم الإصلاح)
- ✅ Office (تم الإصلاح)
- ✅ Payment (يرث من BaseModel - جاهز)
- ✅ جميع Models الأخرى (تلقائياً)

---

## ❌ خطأ 12: عمود deleted_at مفقود في جدول payments

### المشكلة:
```
SQLSTATE[42S22]: Column not found: 1054 Unknown column 'payments.deleted_at' in 'where clause'
```

### السبب:
- Payment Model يرث من BaseModel
- BaseModel يستخدم SoftDeletes trait
- لكن جدول payments لا يحتوي على عمود deleted_at

### الحل:
```bash
# 1. إنشاء Migration
php artisan make:migration add_deleted_at_to_payments_table

# 2. إضافة softDeletes في Migration
Schema::table('payments', function (Blueprint $table) {
    $table->softDeletes();
});

# 3. تشغيل Migration
php artisan migrate
```

### الدرس:
✅ **عند استخدام BaseModel (الذي يحتوي على SoftDeletes)، تأكد من أن الجدول يحتوي على عمود deleted_at**
✅ **أضف softDeletes() في Migration عند إنشاء الجدول**
✅ **أو أنشئ Migration منفصل لإضافته لاحقاً**

### الحل البديل (إذا لم تكن تريد SoftDeletes):
```php
// في Payment Model
// لا ترث من BaseModel، أو
// أزل SoftDeletes trait
```

---

## ❌ خطأ 13: DangerAlert يحتاج isOpen prop

### المشكلة:
```
[Vue warn]: Missing required prop: "isOpen" at <DangerAlert>
```

### السبب:
```vue
<!-- خطأ ❌ -->
<DangerAlert
  v-if="showConfirmModal"
  :title="..."
  @close="..."
/>
```

DangerAlert يحتوي على `v-if="isOpen"` داخلياً، لذا يحتاج prop اسمه `isOpen`.

### الحل:
```vue
<!-- صحيح ✅ -->
<DangerAlert
  :isOpen="showConfirmModal"
  :title="..."
  @close="..."
/>
```

### الدرس:
✅ **اقرأ defineProps في المكون قبل استخدامه**
✅ **لا تستخدم v-if مع مكون يحتوي على v-if داخلياً**
✅ **استخدم :isOpen بدلاً من v-if**

---

## 📋 Checklist للمراحل القادمة:

### ✅ قبل البدء:
- [ ] تحقق من APP_URL في .env
- [ ] تأكد من storage:link
- [ ] تحقق من Seeders (مستخدمين + صلاحيات)
- [ ] تأكد من BaseModel يحتوي على creator و updater
- [ ] تأكد من أن جميع الجداول تحتوي على deleted_at (إذا كانت ترث من BaseModel)

### ✅ أثناء التطوير:
- [ ] اتبع البنية المعمارية: DTO → Repository → Service → Controller
- [ ] أضف معالجة الملفات في Repository
- [ ] استخدم POST + _method للتحديث مع الملفات
- [ ] تحقق من مسارات Imports
- [ ] أضف جميع النصوص في الترجمة
- [ ] لا تضيف creator و updater في Models (موجودة في BaseModel)
- [ ] أضف softDeletes() في Migration إذا كان Model يرث من BaseModel

### ✅ بعد الانتهاء:
- [ ] أضف الرابط في Sidebar
- [ ] اختبر جميع الوظائف (CRUD)
- [ ] تحقق من الصلاحيات
- [ ] اختبر رفع الملفات
- [ ] تحقق من Console (لا أخطاء)
- [ ] شغل php artisan ziggy:generate
- [ ] اختبر SoftDeletes (الحذف والاستعادة)

---

## 🎯 النقاط المهمة للمراحل القادمة:

### 1. البنية المعمارية:
```
Request → Controller → Service → Repository → Model → DB
                ↓
            Response (DTO) → Inertia → Vue
```

### 2. معالجة الملفات:
```php
// في Repository
if ($data['file'] instanceof UploadedFile) {
    $data['file'] = $data['file']->store('path', 'public');
}
```

### 3. التحديث مع الملفات:
```javascript
// في Vue
form.transform((data) => ({
  ...data,
  _method: 'PUT'
})).post(route('...'), { forceFormData: true })
```

### 4. Fallback للصور:
```vue
<img v-if="image" :src="image" />
<div v-else>{{ name.charAt(0) }}</div>
```

### 5. Events في المكونات:
```vue
<!-- تحقق من defineEmits -->
<Component @close="..." />  <!-- ليس @cancel -->
```

---

## 🚀 الخلاصة:

**الأخطاء الرئيسية:**
1. ⚙️ إعدادات (.env, storage:link)
2. 🔗 Imports و Routes
3. 📁 معالجة الملفات
4. 🎨 UI (صور، ترجمات، sidebar)
5. 🔐 Seeders و Permissions

**الحل:**
✅ **اتبع Checklist أعلاه لكل مرحلة جديدة**
✅ **اختبر كل feature فوراً بعد تطويره**
✅ **لا تنتقل للمرحلة التالية قبل إكمال الحالية**

---

**📅 تاريخ التوثيق:** 9 مايو 2026
**✍️ المرحلة:** Phase 9.3 - إدارة المكاتب العقارية


---

## ❌ خطأ 14: استخدام kebab-case بدلاً من camelCase في Vue Props

### المشكلة:
```vue
<!-- في ShowPendingPayments.vue -->
<DangerAlert
  :confirm-text="t('payments.confirm')"  ❌
/>
```

### الأعراض:
- Vue warning في Console
- Prop لا يتم تمريره بشكل صحيح
- القيمة الافتراضية تُستخدم بدلاً من القيمة المخصصة

### الحل:
```vue
<!-- استخدام camelCase -->
<DangerAlert
  :confirmText="t('payments.confirm')"  ✅
/>
```

### السبب:
- في HTML attributes، Vue يقبل kebab-case: `confirm-text`
- لكن في JavaScript props، يجب استخدام camelCase: `confirmText`
- عند استخدام `:` (v-bind)، نحن في سياق JavaScript، لذا يجب استخدام camelCase

### الدرس:
✅ **في Vue 3 مع `<script setup>`، استخدم دائماً camelCase للـ props عند استخدام v-bind (`:propName`)**

### القاعدة:
```vue
<!-- ✅ صحيح -->
<Component :propName="value" />
<Component :confirmText="text" />
<Component :isOpen="show" />

<!-- ❌ خطأ -->
<Component :prop-name="value" />
<Component :confirm-text="text" />
<Component :is-open="show" />
```

### ملاحظة:
- kebab-case يعمل في HTML attributes العادية فقط
- camelCase إلزامي عند استخدام v-bind (`:`)
- هذا ينطبق على جميع props المخصصة

---

## 📊 ملخص الأخطاء الشائعة

### Backend (Laravel):
1. ✅ APP_URL يجب أن يطابق عنوان الخادم بالضبط
2. ✅ استخدام `all()` بدون معاملات في Repository
3. ✅ إضافة `softDeletes()` في Migration للـ Models التي ترث من BaseModel
4. ✅ العلاقات `creator()` و `updater()` موروثة من BaseModel

### Frontend (Vue):
5. ✅ استخدام `AdminLayout` (ليس AppLayout)
6. ✅ استخدام `{ route }` من '@/route' (ليس default import)
7. ✅ استخدام `usePermissions()` composable
8. ✅ عدم تكرار `defineProps`
9. ✅ استخدام `:isOpen` بدلاً من `v-if` مع Modals
10. ✅ استخدام camelCase للـ props مع v-bind (`:propName`)

### Components:
11. ✅ إضافة PageBreadcrumb و ComponentCard في كل صفحة
12. ✅ Event names يجب أن تتطابق بين emit و @event
13. ✅ Props المطلوبة يجب تمريرها دائماً

---

## 🎯 Best Practices

### 1. قبل إنشاء صفحة جديدة:
- ✅ تحقق من المسارات الصحيحة للـ components
- ✅ استخدم AdminLayout
- ✅ أضف PageBreadcrumb و ComponentCard
- ✅ استخدم usePermissions() للصلاحيات

### 2. قبل إنشاء Modal:
- ✅ استخدم `:isOpen` prop
- ✅ تأكد من Event names متطابقة
- ✅ استخدم camelCase للـ props المخصصة

### 3. قبل إنشاء Model جديد:
- ✅ ورث من BaseModel
- ✅ أضف `softDeletes()` في Migration
- ✅ لا تكرر علاقات creator/updater

### 4. بعد تغيير Routes:
```bash
php artisan ziggy:generate
php artisan route:clear
```

### 5. بعد تغيير Config:
```bash
php artisan config:clear
php artisan cache:clear
```

---

## 📝 ملاحظات مهمة

### Vue 3 Props Naming:
```vue
<!-- في Component Definition -->
<script setup>
defineProps({
  confirmText: String,  // camelCase
  isOpen: Boolean,      // camelCase
})
</script>

<!-- في Component Usage -->
<template>
  <!-- ✅ مع v-bind - استخدم camelCase -->
  <MyComponent :confirmText="text" :isOpen="show" />
  
  <!-- ✅ بدون v-bind - استخدم kebab-case -->
  <MyComponent confirm-text="static text" />
</template>
```

### الفرق بين v-if و :isOpen:
```vue
<!-- ❌ خطأ - Modal لن يعمل بشكل صحيح -->
<Modal v-if="showModal">
  <!-- المحتوى يُحذف من DOM تماماً -->
</Modal>

<!-- ✅ صحيح - Modal يتحكم في ظهوره داخلياً -->
<Modal :isOpen="showModal">
  <!-- المحتوى موجود في DOM، Modal يتحكم في العرض -->
</Modal>
```

---

## 🔄 التحديثات الأخيرة

### 2026-05-09:
- ✅ إضافة خطأ 14: kebab-case vs camelCase في Vue Props
- ✅ تحديث Best Practices
- ✅ إضافة ملاحظات عن Vue 3 Props Naming


---

## ❌ خطأ 15: استخدام نصوص الترجمة بدون placeholders

### المشكلة:
```vue
<!-- ❌ خطأ - النصوص تظهر كـ keys -->
<p>
  {{ t('datatable.showing') }} {{ from }} 
  {{ t('datatable.to') }} {{ to }} 
  {{ t('datatable.of') }} {{ total }} 
  {{ t('datatable.entries') }}
</p>

<!-- النتيجة في المتصفح -->
عرض إلى من مدخلات 1 datatable.to 4 datatable.of 4 مدخلات
```

### الأعراض:
- النصوص تظهر مختلطة بين العربية والـ keys
- `datatable.to` و `datatable.of` تظهر كما هي بدلاً من الترجمة
- الأرقام في أماكن خاطئة

### الحل:
```vue
<!-- ✅ صحيح - استخدام placeholders -->
<p>
  {{ t('datatable.showing', { start: from, end: to, total: total }) }}
</p>

<!-- النتيجة في المتصفح -->
عرض 1 إلى 4 من 4 مدخلات
```

### في ملف الترجمة (ar.json):
```json
{
  "datatable": {
    "showing": "عرض {start} إلى {end} من {total} مدخلات"
  }
}
```

### السبب:
- Vue i18n يستخدم placeholders `{key}` في النصوص
- عند استخدام `t('key')` بدون parameters، لا يتم استبدال الـ placeholders
- يجب تمرير object مع القيم: `t('key', { placeholder: value })`

### الدرس:
✅ **عند استخدام نصوص ترجمة تحتوي على placeholders، يجب تمرير القيم كـ object في المعامل الثاني**

### القاعدة:
```vue
<!-- ملف الترجمة -->
{
  "message": "مرحباً {name}، لديك {count} رسالة"
}

<!-- ✅ صحيح -->
{{ t('message', { name: userName, count: messageCount }) }}

<!-- ❌ خطأ -->
{{ t('message') }} {{ userName }} {{ messageCount }}
```

### الملفات التي تم إصلاحها:
- ✅ `ShowSubscriptions.vue`
- ✅ `ShowPendingPayments.vue`
- ✅ `ShowPayments.vue`
- ✅ `ShowPlans.vue`

### ملاحظة:
- الملفات القديمة (ShowUsers, ShowOffices, ShowRoles, إلخ) كانت تستخدم الطريقة الصحيحة بالفعل
- الملفات الجديدة (Phase 9.4-9.7) كانت تستخدم الطريقة الخاطئة
- يجب دائماً مراجعة الملفات القديمة كمرجع للـ patterns الصحيحة

---

## 🔄 التحديثات الأخيرة

### 2026-05-09 (تحديث 2):
- ✅ إضافة خطأ 15: استخدام نصوص الترجمة بدون placeholders
- ✅ إصلاح 4 ملفات في Phase 9.4-9.7
- ✅ توحيد طريقة عرض pagination في جميع الصفحات
