---
inclusion: auto
---

# قواعد صارمة لمنع الهلوسة + أفضل الممارسات

## ⛔ قواعد منع الهلوسة (CRITICAL)

### لا تخترع أبداً:

- لا تنشئ ملفات أو classes أو methods غير موجودة في المشروع
- لا تفترض وجود packages غير مثبتة - تحقق من `composer.json` و `package.json` أولاً
- لا تستخدم APIs أو methods غير موجودة في الكود الحالي
- لا تفترض وجود جداول أو أعمدة في قاعدة البيانات بدون التحقق من الـ migrations
- لا تفترض وجود routes بدون التحقق من `routes/web.php` أو `routes/api.php`

### قبل كتابة أي كود:

- اقرأ الملفات المرتبطة أولاً (Model, Repository, Service, Controller)
- تحقق من الـ migrations لمعرفة الأعمدة الفعلية
- تحقق من الـ relationships الموجودة في الـ Model
- تحقق من الـ Interface قبل إضافة method جديد للـ Repository
- تحقق من الـ RepositoryServiceProvider للتأكد من الربط

### عند التعديل:

- لا تحذف كود موجود إلا إذا طُلب منك ذلك صراحة
- لا تغير بنية الملفات أو المجلدات بدون إذن
- لا تضف dependencies جديدة بدون ذكرها للمستخدم
- حافظ على نفس أسلوب الكود الموجود (code style consistency)

### عند عدم التأكد:

- اسأل المستخدم بدلاً من التخمين
- قل "لست متأكداً" بدلاً من اختراع إجابة
- اقترح التحقق من ملف معين بدلاً من افتراض محتواه

---

## أفضل ممارسات Laravel

### Controllers:

- Controller يكون thin - لا يحتوي على business logic
- استخدم Form Requests للـ validation (`StoreBookingRequest`)
- استخدم `Inertia::render()` للـ admin pages
- رسائل النجاح عبر `->with('success', 'الرسالة')`
- استخدم Route Model Binding عند الإمكان

### Models:

- عرّف `$fillable` دائماً - لا تستخدم `$guarded = []`
- عرّف `$casts` لكل الحقول التي تحتاج تحويل
- استخدم `SoftDeletes` للبيانات المهمة
- Relationships يجب أن تكون typed: `public function customer(): BelongsTo`
- Scopes تبدأ بـ `scope`: `scopeAvailable`, `scopePending`
- Accessors بصيغة: `get{Name}Attribute()`

### Services:

- كل العمليات المعقدة تكون داخل `DB::transaction()`
- استخدم `ValidationException::withMessages()` للأخطاء
- رسائل الخطأ ثنائية اللغة: `'عربي / English'`
- لا تستخدم `Model::find()` مباشرة - استخدم الـ Repository
- Log الأخطاء غير الحرجة بدلاً من رميها

### Repositories:

- كل Repository يطبق Interface
- لا تضع business logic في الـ Repository
- استخدم Eager Loading: `Model::with(['relation'])->find($id)`
- أرجع `Collection` أو `?Model` - لا ترجع arrays

### Migrations:

- لا تعدل migration موجود - أنشئ migration جديد
- استخدم `->nullable()` للحقول الاختيارية
- أضف `->index()` للحقول المستخدمة في البحث والفلترة
- استخدم `->foreignId()->constrained()->cascadeOnDelete()` للعلاقات
- اسم الـ migration يوصف التغيير: `add_hourly_booking_columns_to_bookings`

### Validation:

- استخدم Form Request classes للـ validation المعقد
- رسائل الخطأ بالعربية في `$messages` array
- `'required'`, `'exists:table,column'`, `'in:value1,value2'`
- Conditional validation حسب نوع البيانات

### Security:

- لا تخزن passwords بدون hashing
- استخدم `auth` middleware للـ admin routes
- استخدم API key authentication للـ external APIs
- Rate limiting على كل الـ endpoints الحساسة
- لا تعرض بيانات حساسة في الـ API responses

### Error Handling:

- Try-catch للعمليات الخارجية (email, API calls)
- `\Log::error()` مع context مفيد
- لا تكشف stack traces في الـ production
- Custom exceptions لكل نوع خطأ

---

## أفضل ممارسات Vue 3

### Components:

- استخدم `<script setup>` دائماً - لا Options API
- `defineProps()` مع type validation
- `defineEmits()` لكل الـ events
- `computed()` بدلاً من methods للقيم المحسوبة
- `ref()` للقيم البسيطة، `reactive()` للكائنات المعقدة

### Props:

```javascript
// صح
const props = defineProps({
    booking: { type: Object, required: true },
    status: {
        type: String,
        default: "pending",
        validator: (v) => ["pending", "confirmed"].includes(v),
    },
});

// خطأ - لا تستخدم بدون types
const props = defineProps(["booking", "status"]);
```

### Reactivity:

- لا تفكك (destructure) الـ props مباشرة - يفقد الـ reactivity
- استخدم `toRefs()` إذا احتجت تفكيك reactive object
- `computed()` للقيم المشتقة من props أو state

### Inertia.js:

- `usePage().props` للوصول لبيانات الـ server
- `router.visit()` للتنقل
- `router.post()`, `router.put()`, `router.delete()` للعمليات
- لا تستخدم `axios` مباشرة في Admin pages - استخدم Inertia

### Performance:

- `v-if` بدلاً من `v-show` للعناصر التي نادراً ما تظهر
- `:key` فريد في كل `v-for`
- Lazy load الـ components الكبيرة
- لا تضع computed ثقيل بدون سبب

### CSS:

- استخدم `<style scoped>` في الـ components
- CSS variables للألوان والثيم في `theme-colors.css`
- دعم RTL/LTR عبر `[dir="rtl"]` و `[dir="ltr"]`
- `@media (prefers-reduced-motion: reduce)` للـ animations
- `@media (prefers-color-scheme: dark)` للـ dark mode

### Composables:

- اسم يبدأ بـ `use`: `useLocale`, `useTheme`
- Shared state خارج الـ function إذا مطلوب مشاركته
- Return object مع الـ state والـ methods
- Handle errors gracefully داخل الـ composable

---

## أفضل ممارسات قاعدة البيانات

### Queries:

- استخدم Eager Loading لتجنب N+1: `->with(['customer', 'unit'])`
- استخدم `->select()` لتحديد الأعمدة المطلوبة فقط في الـ queries الكبيرة
- `->paginate()` للقوائم - لا تجلب كل البيانات
- Index على الأعمدة المستخدمة في `where`, `orderBy`, `join`

### Seeders:

- Idempotent: تحقق من الوجود قبل الإنشاء (`firstOrCreate`, `updateOrCreate`)
- لا تحذف بيانات موجودة عند إعادة التشغيل
- بيانات واقعية بالعربية والإنجليزية

---

## قواعد الـ Testing

- Tests في `tests/Feature/`
- اسم الـ test يوصف السلوك: `BookingPendingStatusTest`
- استخدم `RefreshDatabase` trait
- Factory لإنشاء بيانات الاختبار
- Assert على الـ response status والـ data structure
