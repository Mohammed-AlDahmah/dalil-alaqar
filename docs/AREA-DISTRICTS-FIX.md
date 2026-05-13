# إصلاح مشكلة عدم ظهور المديريات في Select عند إضافة/تعديل منطقة

## المشكلة
عند فتح صفحة إضافة منطقة أو تعديل منطقة، لا تظهر المديريات في القائمة المنسدلة (Select).

## السبب
- Controller (`AreaController`) كان يمرر `districts` بشكل صحيح إلى Inertia
- Component الفرعي (`CreateArea.vue` و `EditArea.vue`) كان يستقبل `districts` prop بشكل صحيح
- **المشكلة**: الصفحات الرئيسية (`Pages/Admin/Area/Create.vue` و `Edit.vue`) لم تكن تمرر `districts` prop من Inertia إلى الـ Component الفرعي

## الحل المنفذ

### 1. تحديث `resources/js/Pages/Admin/Area/Create.vue`
```vue
<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="currentPageTitle" />
    <CreateArea :districts="districts" />  <!-- ✅ تمرير districts -->
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import CreateArea from '@/components/admin/area/CreateArea.vue'
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

const props = defineProps({
  districts: { type: Array, required: true },  // ✅ استقبال من Inertia
})

const { t } = useI18n()
const currentPageTitle = computed(() => t('areas.addArea'))
</script>
```

### 2. تحديث `resources/js/Pages/Admin/Area/Edit.vue`
```vue
<template>
  <AdminLayout>
    <PageBreadcrumb :pageTitle="currentPageTitle" />
    <EditArea :area="area" :districts="districts" />  <!-- ✅ تمرير districts -->
  </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/components/layout/AdminLayout.vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import EditArea from '@/components/admin/area/EditArea.vue'
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import { usePage } from '@inertiajs/vue3'

const { t } = useI18n()
const currentPageTitle = computed(() => t('areas.editArea'))

const area = computed(() => usePage().props.area)
const districts = computed(() => usePage().props.districts)  // ✅ استقبال من Inertia
</script>
```

## تدفق البيانات الصحيح

```
Controller (AreaController)
    ↓ يمرر districts عبر Inertia::render()
Page Component (Create.vue / Edit.vue)
    ↓ يستقبل districts من Inertia props
    ↓ يمرر districts كـ prop
Child Component (CreateArea.vue / EditArea.vue)
    ↓ يستقبل districts prop
    ↓ يعرضها في Select
```

## الملفات المعدلة
- ✅ `resources/js/Pages/Admin/Area/Create.vue`
- ✅ `resources/js/Pages/Admin/Area/Edit.vue`

## الملفات التي كانت صحيحة (لم تحتاج تعديل)
- ✅ `app/Http/Controllers/Admin/AreaController.php` - يمرر districts بشكل صحيح
- ✅ `resources/js/components/admin/area/CreateArea.vue` - يستقبل districts prop بشكل صحيح
- ✅ `resources/js/components/admin/area/EditArea.vue` - يستقبل districts prop بشكل صحيح

## الترجمات المضافة
تم إضافة الترجمات التالية في `resources/js/locales/ar.json`:
```json
{
  "areas": {
    "district": "المديرية",
    "selectDistrict": "اختر المديرية"
  }
}
```

## الاختبار
1. افتح صفحة إضافة منطقة: `/admin/areas/create`
2. تحقق من ظهور المديريات في القائمة المنسدلة
3. افتح صفحة تعديل منطقة: `/admin/areas/{id}/edit`
4. تحقق من ظهور المديريات في القائمة المنسدلة

## ملاحظات
- تأكد من وجود مديريات في قاعدة البيانات (جدول `districts`)
- إذا لم تظهر المديريات، تحقق من أن Seeder تم تشغيله بشكل صحيح
- Controller يجلب فقط الحقول المطلوبة: `id`, `name_ar`, `name_en`

---
**التاريخ**: 2026-05-13  
**الحالة**: ✅ تم الإصلاح
