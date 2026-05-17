---
inclusion: auto
---

# Design Patterns & Project Architecture

## Core Design Patterns

### 1. Repository Pattern

- كل Model له Repository خاص يطبق Interface
- الـ Repository هو الطبقة الوحيدة التي تتعامل مع Eloquent مباشرة
- الربط: `$this->app->bind(IBookingRepository::class, BookingRepository::class);`
- الملفات: `app/Repositories/`, `app/Repositories/Interfaces/`

### 2. Service Layer Pattern

- كل Service يستقبل Repositories عبر Constructor Injection
- Business logic, validation, و transactions تكون في الـ Service
- الـ Controller لا يحتوي على business logic

### 3. DTO Pattern (Data Transfer Object)

- DTOs تنقل البيانات بين الطبقات
- كل DTO يحتوي: constructor, `fromArray()`, `toArray()`
- تُستخدم بين Controller ↔ Service

### 4. Dependency Injection via Service Provider

- `RepositoryServiceProvider` يربط كل الـ Interfaces بالـ Implementations
- Services تُربط مع dependencies عبر closures
- بعض Services تُسجل كـ `singleton` (مثل `CacheService`, `PolicyService`)

### 5. Inertia.js SSR Pattern

- Controller يرجع `Inertia::render('Page', $data)`
- لا يوجد API endpoints منفصلة للـ Admin panel
- البيانات تمر كـ props للـ Vue components

## API Design Pattern (N8N WhatsApp)

- RESTful API تحت `/api/v1/n8n/whatsapp/`
- Authentication عبر `X-API-Key` header (`N8nApiAuth` middleware)
- Rate limiting عبر `throttle` middleware
- Response format موحد:

```json
{
    "success": true|false,
    "data": { ... },
    "error": "message"  // فقط عند الخطأ
}
```

## Caching Strategy

- `WhatsAppCacheService` للـ API caching
- Cache invalidation عبر Model events في `AppServiceProvider`
- `CacheService` للـ general caching

## Middleware Stack

- `auth` - Laravel authentication
- `n8n.auth` - API key authentication للـ N8N
- `webhook.auth` - Webhook authentication
- `api.logger` - API request/response logging
- `SetLocale` - تحديد اللغة من Session
- `HandleInertiaRequests` - Inertia shared data

## Error Handling Pattern

- Custom exceptions في `app/Exceptions/`
- `ValidationException::withMessages()` للـ validation errors
- رسائل ثنائية اللغة: `'عربي / English'`
- Try-catch مع logging للعمليات غير الحرجة (مثل إرسال الإيميل)

## Bilingual Data Pattern

- كل entity يحتوي: `name_ar`, `name_en`, `description_ar`, `description_en`
- `getLocalizedNameAttribute()` accessor يرجع حسب `app()->getLocale()`
- ملفات الترجمة: `lang/ar/hotel.php`, `lang/en/hotel.php`
- Frontend: `useLocale()` composable مع `t(key)` function

## Image Management Pattern

- Polymorphic relationship عبر `EntityImage` model
- `morphMany(EntityImage::class, 'imageable')`
- `EntityImageService` و `EntityImageRepository` لإدارة الصور
- Primary image عبر `is_primary` flag مع fallback للـ category image

## Soft Delete Pattern

- Models تستخدم `SoftDeletes` trait
- Admin يدعم: trash, restore, force-delete
- Seeders تتحقق من الوجود قبل الإنشاء (idempotent)

## Event/Observer Pattern

- Model events (`saved`, `deleted`) في `AppServiceProvider`
- تُستخدم لـ cache invalidation
- لا يوجد dedicated Observer classes

## عند إنشاء feature جديد:

1. أنشئ **Model** مع `$fillable`, `$casts`, relationships, scopes, accessors
2. أنشئ **Migration** مع الجدول
3. أنشئ **Interface** في `Repositories/Interfaces/`
4. أنشئ **Repository** يطبق الـ Interface
5. أنشئ **DTO** مع `fromArray()` و `toArray()`
6. أنشئ **Service** مع business logic
7. أنشئ **Controller** يستخدم الـ Service
8. سجّل الربط في **RepositoryServiceProvider**
9. أضف **Routes** في `routes/web.php`
10. أنشئ **Vue Pages** في `resources/js/Pages/Admin/{Resource}/`
11. أنشئ **Vue Components** في `resources/js/components/admin/{resource}/`
12. أضف **Seeder** إذا لزم الأمر
