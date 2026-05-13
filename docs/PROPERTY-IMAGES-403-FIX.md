# إصلاح مشكلة 403 Forbidden للصور في صفحة العقارات

## المشكلة
عند فتح صفحة جميع العقارات في لوحة التحكم، تظهر صفحة بيضاء مع أخطاء 403 للصور:
```
Failed to load resource: the server responded with a status of 403 (Forbidden)
property-26-image-0.jpg:1
property-27-image-0.jpg:1
...
```

## السبب
كان هناك مشكلتان:

### 1. مجلد الصور غير موجود
مجلد `storage/app/public/properties` لم يكن موجوداً.

### 2. عدم إرجاع URL كامل للصور
في `PropertyService.php`، كان يتم إرجاع `image_path` فقط بدون URL كامل:
```php
'image_path' => $image->image_path,
```

### 3. استخدام خاطئ في Vue
في `Index.vue`، كان يتم بناء URL يدوياً:
```vue
:src="`/storage/${property.primary_image}`"
```

## الحل

### 1. إنشاء مجلد الصور
```bash
New-Item -ItemType Directory -Path "storage/app/public/properties" -Force
```

### 2. تحديث PropertyService.php
إضافة `image_url` و `primary_image_url`:

```php
// إضافة الصور
if ($property->images) {
    $data['images'] = $property->images->map(function ($image) {
        return [
            'id' => $image->id,
            'image_path' => $image->image_path,
            'image_url' => $image->image_path ? asset('storage/' . $image->image_path) : null,
            'is_primary' => $image->is_primary,
            'order' => $image->order,
        ];
    })->toArray();
}

if ($property->primaryImage) {
    $data['primary_image'] = $property->primaryImage->image_path;
    $data['primary_image_url'] = $property->primaryImage->image_path ? asset('storage/' . $property->primaryImage->image_path) : null;
}
```

### 3. تحديث Index.vue
استخدام `primary_image_url` بدلاً من بناء URL يدوياً:

```vue
<img
  v-if="property.primary_image_url"
  :src="property.primary_image_url"
  :alt="property.title"
  class="h-16 w-16 rounded-lg object-cover"
  @error="handleImageError"
/>
```

### 4. إضافة معالج للأخطاء
إضافة دالة `handleImageError` لعرض أيقونة افتراضية عند فشل تحميل الصورة:

```typescript
const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement
  img.style.display = 'none'
  const parent = img.parentElement
  if (parent) {
    parent.innerHTML = '<div class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-800"><span class="text-2xl">🏠</span></div>'
  }
}
```

### 5. تحديث TypeScript Interface
إضافة `primary_image_url` إلى interface:

```typescript
interface Property {
  // ... الحقول الأخرى
  primary_image: string | null
  primary_image_url: string | null
}
```

## الملفات المعدلة

### Backend
1. `app/Services/PropertyService.php` - إضافة `image_url` و `primary_image_url`

### Frontend
1. `resources/js/Pages/Admin/Property/Index.vue` - استخدام `primary_image_url` وإضافة معالج الأخطاء

### Directories
1. `storage/app/public/properties` - إنشاء المجلد

## التحقق من الإصلاح

### 1. التحقق من وجود المجلد
```bash
Test-Path "storage/app/public/properties"
# يجب أن يرجع: True
```

### 2. التحقق من symbolic link
```bash
Test-Path "public/storage"
# يجب أن يرجع: True
```

إذا كان False، قم بتشغيل:
```bash
php artisan storage:link
```

### 3. اختبار الصفحة
1. افتح لوحة التحكم
2. اذهب إلى صفحة العقارات
3. يجب أن تظهر الصور بشكل صحيح
4. إذا لم تكن هناك صورة، يجب أن تظهر أيقونة 🏠

## الفوائد

### 1. URL كامل
الآن يتم إرجاع URL كامل للصور من Backend:
```
http://127.0.0.1:8000/storage/properties/property-1-image-0.jpg
```

### 2. معالجة الأخطاء
إذا فشل تحميل الصورة، يتم عرض أيقونة افتراضية تلقائياً.

### 3. سهولة الصيانة
لا حاجة لبناء URL يدوياً في Frontend، كل شيء يأتي جاهزاً من Backend.

### 4. الاتساق
نفس النهج يمكن استخدامه في جميع الصفحات الأخرى.

## التطبيق على صفحات أخرى

يمكن تطبيق نفس النهج على:
- صفحة تفاصيل العقار
- صفحة تعديل العقار
- API المكاتب (للموبايل)

## ملاحظات مهمة

### 1. Storage Link
تأكد دائماً من وجود symbolic link:
```bash
php artisan storage:link
```

### 2. الصلاحيات
تأكد من أن مجلد `storage` لديه صلاحيات الكتابة:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 3. الصور الموجودة
إذا كانت هناك صور موجودة في قاعدة البيانات، تأكد من أنها موجودة فعلياً في:
```
storage/app/public/properties/
```

### 4. رفع الصور
عند رفع صور جديدة، تأكد من حفظها في:
```php
$path = $request->file('image')->store('properties', 'public');
```

## التاريخ
- تاريخ المشكلة: 2026-05-13
- تاريخ الإصلاح: 2026-05-13
- المطور: Kiro AI Assistant
