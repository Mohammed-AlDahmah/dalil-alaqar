# 🎨 توحيد شكل عمود الإجراءات (Actions Column)

**التاريخ:** 2026-05-10  
**الهدف:** توحيد شكل الأيقونات والألوان في عمود الإجراءات لجميع صفحات Index

---

## 🎯 المشكلة

### **قبل التحسين:**
- صفحة المكاتب: أيقونات مفصلة (filled SVG)
- صفحة الاشتراكات: أيقونات بسيطة (stroke SVG)
- ألوان مختلفة
- أحجام مختلفة
- تجربة مستخدم غير متناسقة

---

## ✅ الحل

### **توحيد الأيقونات:**

#### **1. أيقونة العرض (View):**
```vue
<svg class="fill-current" width="21" height="20" viewBox="0 0 21 20">
  <!-- Eye icon - filled -->
</svg>
```
- **اللون:** `text-gray-500 hover:text-gray-800`
- **الحجم:** `21x20`
- **النوع:** filled

#### **2. أيقونة التفعيل (Activate):**
```vue
<svg class="fill-current" width="21" height="21" viewBox="0 0 21 21">
  <!-- Check circle icon - filled -->
</svg>
```
- **اللون:** `text-gray-500 hover:text-green-500`
- **الحجم:** `21x21`
- **النوع:** filled
- **متى تظهر:** عندما `status === 'pending'`

#### **3. أيقونة الإلغاء (Cancel):**
```vue
<svg class="fill-current" width="21" height="21" viewBox="0 0 21 21">
  <!-- X circle icon - filled -->
</svg>
```
- **اللون:** `text-gray-500 hover:text-yellow-500`
- **الحجم:** `21x21`
- **النوع:** filled
- **متى تظهر:** عندما `status === 'active'`

#### **4. أيقونة التعديل (Edit):**
```vue
<svg class="fill-current" width="21" height="21" viewBox="0 0 21 21">
  <!-- Pencil icon - filled -->
</svg>
```
- **اللون:** `text-gray-500 hover:text-blue-500`
- **الحجم:** `21x21`
- **النوع:** filled

#### **5. أيقونة الحذف (Delete):**
```vue
<svg class="fill-current" width="21" height="21" viewBox="0 0 21 21">
  <!-- Trash icon - filled -->
</svg>
```
- **اللون:** `text-gray-500 hover:text-error-500`
- **الحجم:** `21x21`
- **النوع:** filled

---

## 🎨 نظام الألوان الموحد

### **الحالة الافتراضية:**
```css
text-gray-500 dark:text-gray-400
```

### **عند Hover:**
- **View:** `hover:text-gray-800 dark:hover:text-white/90`
- **Edit:** `hover:text-blue-500 dark:hover:text-blue-300`
- **Activate:** `hover:text-green-500 dark:hover:text-green-500`
- **Cancel:** `hover:text-yellow-500 dark:hover:text-yellow-500`
- **Delete:** `hover:text-error-500 dark:hover:text-error-500`

### **عند Disabled:**
```css
disabled:text-gray-400 disabled:dark:text-gray-500
```

---

## 📋 Tooltip الموحد

### **مع صلاحيات:**
```vue
<Tooltip :text="t('messages.notAuthorized')" :show="!canView">
  <button :disabled="!canView" ...>
    <!-- Icon -->
  </button>
</Tooltip>
```

### **بدون صلاحيات (عرض فقط):**
```vue
<Tooltip :text="t('common.view')">
  <button ...>
    <!-- Icon -->
  </button>
</Tooltip>
```

---

## 📁 الملفات المحدثة

### **1. ShowSubscriptions.vue:**
- ✅ تحديث أيقونة View
- ✅ تحديث أيقونة Activate
- ✅ تحديث أيقونة Cancel
- ✅ تحديث أيقونة Delete
- ✅ توحيد الألوان
- ✅ توحيد Tooltips

### **2. الملفات الأخرى (للمراجعة):**
- ShowOffices.vue ✅ (مرجع)
- ShowPlans.vue ⏳
- ShowPayments.vue ⏳
- ShowProperties.vue ⏳
- ShowPropertyTypes.vue ⏳
- ShowOfferTypes.vue ⏳
- ShowGovernorates.vue ⏳
- ShowDistricts.vue ⏳
- ShowAreas.vue ⏳
- ShowUsers.vue ⏳

---

## 🎯 المعايير الموحدة

### **1. الترتيب:**
```
View → Edit/Activate/Cancel → Delete
```

### **2. المسافات:**
```vue
<div class="flex items-center gap-2">
  <!-- Icons -->
</div>
```

### **3. الأحجام:**
- جميع الأيقونات: `21x20` أو `21x21`
- متناسقة في جميع الصفحات

### **4. الأنماط:**
```vue
class="text-gray-500 hover:text-[color] dark:text-gray-400 dark:hover:text-[color] disabled:text-gray-400 disabled:dark:text-gray-500"
```

### **5. SVG:**
```vue
<svg class="fill-current" width="21" height="21" viewBox="0 0 21 21">
  <!-- Path -->
</svg>
```

---

## ✅ الفوائد

### **1. تجربة مستخدم أفضل:**
- ✅ شكل موحد في جميع الصفحات
- ✅ سهولة التعرف على الإجراءات
- ✅ ألوان واضحة ومتناسقة

### **2. صيانة أسهل:**
- ✅ كود موحد
- ✅ سهولة التعديل
- ✅ تقليل الأخطاء

### **3. احترافية:**
- ✅ مظهر احترافي
- ✅ تناسق في التصميم
- ✅ انطباع إيجابي

---

## 🧪 الاختبار

### **1. اختبار الألوان:**
```
1. افتح صفحة Index
2. مرر الماوس على كل أيقونة
3. تحقق من تغيير اللون
4. تحقق من Dark Mode
```

### **2. اختبار الصلاحيات:**
```
1. سجل دخول بمستخدم بدون صلاحيات
2. تحقق من ظهور Tooltip "غير مصرح"
3. تحقق من تعطيل الزر
4. تحقق من تغيير اللون للرمادي
```

### **3. اختبار الحالات:**
```
1. Pending → يظهر Activate
2. Active → يظهر Cancel
3. Expired → لا يظهر Activate/Cancel
```

---

## 📝 ملاحظات

### **الأيقونات المستخدمة:**
- **View:** Eye (عين)
- **Edit:** Pencil (قلم)
- **Activate:** Check Circle (دائرة صح)
- **Cancel:** X Circle (دائرة X)
- **Delete:** Trash (سلة مهملات)

### **الألوان:**
- **Gray:** الحالة الافتراضية
- **Blue:** التعديل
- **Green:** التفعيل/النجاح
- **Yellow:** الإلغاء/التحذير
- **Red:** الحذف/الخطر

---

## 🚀 الخطوات التالية

### **1. توحيد باقي الصفحات:**
- [ ] ShowPlans.vue
- [ ] ShowPayments.vue
- [ ] ShowProperties.vue
- [ ] ShowPropertyTypes.vue
- [ ] ShowOfferTypes.vue
- [ ] ShowGovernorates.vue
- [ ] ShowDistricts.vue
- [ ] ShowAreas.vue
- [ ] ShowUsers.vue

### **2. إنشاء Component مشترك:**
```vue
<!-- ActionsColumn.vue -->
<template>
  <div class="flex items-center gap-2">
    <ActionButton v-if="canView" icon="view" @click="onView" />
    <ActionButton v-if="canEdit" icon="edit" @click="onEdit" />
    <ActionButton v-if="canDelete" icon="delete" @click="onDelete" />
  </div>
</template>
```

### **3. توثيق في Style Guide:**
- إضافة في دليل التصميم
- أمثلة للاستخدام
- معايير الألوان

---

**✅ تم توحيد شكل عمود الإجراءات في صفحة الاشتراكات!**

