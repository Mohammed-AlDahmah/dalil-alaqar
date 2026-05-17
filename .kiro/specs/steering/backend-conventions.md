---
inclusion: auto
---

# Backend Conventions - Laravel API

## Architecture Pattern: Repository + Service + DTO

المشروع يتبع نمط Repository Pattern مع Service Layer و DTOs:

```
Controller → Service → Repository → Model
                ↕
               DTO
```

### طبقات المشروع:

1. **Controller** (`app/Http/Controllers/Admin/`) - يستقبل الطلبات ويرجع Inertia responses
2. **Service** (`app/Services/`) - يحتوي على Business Logic
3. **Repository** (`app/Repositories/`) - يتعامل مع قاعدة البيانات
4. **Interface** (`app/Repositories/Interfaces/`) - عقود الـ Repository
5. **DTO** (`app/DTOs/`) - Data Transfer Objects
6. **Model** (`app/Models/`) - Eloquent Models

## Naming Conventions - Backend

### PHP Files:

- **Models**: `PascalCase` مفرد → `Booking.php`, `UnitCategory.php`, `HotelService.php`
- **Controllers**: `PascalCase` + `Controller` → `BookingController.php`, `UnitCategoryController.php`
- **Services**: `PascalCase` + `Service` → `BookingService.php`, `UnitCategoryService.php`
- **Repositories**: `PascalCase` + `Repository` → `BookingRepository.php`
- **Interfaces**: `I` + `PascalCase` + `Repository` → `IBookingRepository.php`
- **DTOs**: `PascalCase` + `DTO` → `BookingDTO.php`, `UnitCategoryDTO.php`
- **Requests**: `Store`/`Update` + `PascalCase` + `Request` → `StoreBookingRequest.php`
- **Middleware**: `PascalCase` → `SetLocale.php`, `HandleInertiaRequests.php`

### Database:

- **Tables**: `snake_case` جمع → `bookings`, `unit_categories`, `hotel_services`
- **Columns**: `snake_case` → `check_in_date`, `is_available`, `unit_category_id`
- **Foreign Keys**: `snake_case` + `_id` → `customer_id`, `unit_id`
- **Migrations**: `YYYY_MM_DD_HHMMSS_description` → `2026_01_12_100002_create_room_categories_table.php`
- **Seeders**: `PascalCase` + `Seeder` → `BookingSeeder.php`, `UnitCategorySeeder.php`
- **Factories**: `PascalCase` + `Factory` → `BookingFactory.php`

### Routes:

- **Web Admin**: `/admin/{resource}` → `/admin/bookings`, `/admin/unit-categories`
- **Route Names**: `admin.{resource}.{action}` → `admin.bookings.index`, `admin.unit-categories.store`
- **API**: `/api/v1/n8n/whatsapp/{endpoint}`
- **Public Hotel**: `/{resource}` → `/units`, `/services`, `/events`

## DTO Pattern

كل DTO يحتوي على:

- Constructor مع nullable properties
- `fromArray(array $data): self` - static factory method
- `toArray(): array` - تحويل لمصفوفة مع `array_filter` لإزالة null values

```php
class ExampleDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
    ) {}

    public static function fromArray(array $data): self { ... }
    public function toArray(): array { ... }
}
```

## Repository Pattern

- كل Repository يطبق Interface خاص به
- الـ Interface يعرّف العقد (contract)
- الربط يتم في `RepositoryServiceProvider`

```php
// Interface
interface IBookingRepository {
    public function find(int $id): ?Booking;
    public function create(array $data): Booking;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function all(): Collection;
}

// Repository
class BookingRepository implements IBookingRepository { ... }

// Service Provider binding
$this->app->bind(IBookingRepository::class, BookingRepository::class);
```

## Service Layer

- يستقبل DTOs أو parameters
- يحتوي على validation و business logic
- يستخدم DB::transaction للعمليات المعقدة
- يرمي ValidationException عند الأخطاء
- رسائل الخطأ ثنائية اللغة (عربي / إنجليزي)

## Model Conventions

- يستخدم `SoftDeletes` و `HasFactory`
- `$fillable` لتحديد الحقول القابلة للتعبئة
- `$casts` لتحويل الأنواع
- `$appends` للـ accessors
- Relationships: `belongsTo`, `hasMany`, `hasOne`, `belongsToMany`, `morphMany`
- Scopes: `scopeAvailable`, `scopePending`, etc.
- Accessors: `getLocalizedNameAttribute()`, `getEffectivePriceAttribute()`
- دعم ثنائي اللغة: `name_ar`, `name_en` مع `getLocalizedNameAttribute()`

## Bilingual Support

- كل model يدعم `name_ar` و `name_en`
- `getLocalizedNameAttribute()` يرجع الاسم حسب `app()->getLocale()`
- رسائل الخطأ: `'عربي / English'`
- ملفات الترجمة: `lang/ar/`, `lang/en/`

## Dependency Injection

- كل الربط يتم في `RepositoryServiceProvider`
- Services تُحقن عبر constructor injection
- Repositories تُحقن عبر Interfaces

## Exception Handling

- `BusinessLogicException` - أخطاء منطق العمل
- `NotFoundException` - عنصر غير موجود
- `ValidationException` - أخطاء التحقق
- `ForbiddenException` - غير مصرح
- `UnauthorizedException` - غير مسجل دخول
