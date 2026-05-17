# Design Document: System Optimization

## Overview

This design addresses a comprehensive optimization of the Dalil Al-Aqar platform across three axes: security hardening, performance optimization, and code quality improvements. The refactoring maintains backward compatibility with existing API consumers (mobile app) while introducing cleaner architectural patterns.

The design follows a layered approach:

1. **Security Layer** — Rate limiting, token protection, IDOR fixes, error sanitization
2. **Performance Layer** — Query optimization, caching, eager loading
3. **Architecture Layer** — Repository interfaces, Action pattern, Observer pattern, unified responses

## Architecture

```mermaid
graph TB
    subgraph "API Layer"
        RC[Route + RateLimiter]
        FR[FormRequest Validation]
        CT[Controller + ApiResponse Trait]
    end

    subgraph "Business Logic Layer"
        AC[Action Classes]
        SV[Services]
    end

    subgraph "Data Access Layer"
        RI[Repository Interfaces]
        RP[Repository Implementations]
        OB[Observers]
        CL[Cache Layer]
    end

    subgraph "Infrastructure"
        DB[(Database)]
        CACHE[(Redis/File Cache)]
    end

    RC --> FR --> CT
    CT --> AC --> SV
    SV --> RI
    RI --> RP
    RP --> DB
    RP --> CL --> CACHE
    OB --> RP
```

### Key Architectural Decisions

1. **Interface-based DI**: Services depend on repository interfaces, not concrete classes. This enables testing with mocks and swapping implementations.
2. **Action Pattern for complex operations**: Multi-step business logic (subscription activation, property creation with side effects) moves to dedicated Action classes.
3. **Observer Pattern for side effects**: Counter updates, slug generation, and cache invalidation happen in Observers, decoupled from business logic.
4. **ApiResponse Trait**: A single trait provides `successResponse()`, `errorResponse()`, `paginatedResponse()` methods to all API controllers.
5. **Centralized office resolution**: A base controller method or middleware attribute provides the authenticated office, eliminating repeated null checks.

## Components and Interfaces

### 1. Repository Interfaces (DIP - Requirement 18)

```php
// app/Repositories/Contracts/PropertyRepositoryInterface.php
interface PropertyRepositoryInterface extends BaseRepositoryInterface
{
    public function getAllWithRelations(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findWithRelations(int $id): ?Property;
    public function countByStatus(): array;
    public function getMostViewed(int $limit = 10): Collection;
    public function updateStatus(int $id, string $status): bool;
    public function incrementViews(int $id): bool;
    public function getOfficeProperties(int $officeId, array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findOfficeProperty(int $id, int $officeId): ?Property;
    public function countOfficePropertiesByStatus(int $officeId): array;
}

// app/Repositories/Contracts/OfficeRepositoryInterface.php
interface OfficeRepositoryInterface extends BaseRepositoryInterface
{
    public function verify(int $id): Office;
    public function unverify(int $id): Office;
    public function changeStatus(int $id, string $status): Office;
    public function getStatsByStatus(): array;
    public function countNewThisMonth(): int;
}

// app/Repositories/Contracts/SubscriptionRepositoryInterface.php
interface SubscriptionRepositoryInterface extends BaseRepositoryInterface
{
    public function getActiveForOffice(int $officeId): ?Subscription;
    public function countByStatus(): array;
    public function getExpiringSoon(int $days = 7): Collection;
    public function expireOverdue(): int;
}

// app/Repositories/Contracts/PaymentRepositoryInterface.php
interface PaymentRepositoryInterface extends BaseRepositoryInterface
{
    public function getStatsByStatus(): array;
    public function getRevenueThisMonth(): float;
    public function getMonthlyRevenue(int $months = 6): array;
}
```

### 2. ApiResponse Trait (Requirement 21)

```php
// app/Http/Traits/ApiResponse.php
trait ApiResponse
{
    protected function successResponse(mixed $data = null, string $message = '', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function errorResponse(string $message, int $code = 400, array $errors = []): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];
        if (!empty($errors)) {
            $response['errors'] = $errors;
        }
        return response()->json($response, $code);
    }

    protected function paginatedResponse(LengthAwarePaginator $paginator, string $message = ''): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }
}
```

### 3. Action Classes (Requirement 19)

```php
// app/Actions/CreatePropertyAction.php
class CreatePropertyAction
{
    public function __construct(
        private PropertyRepositoryInterface $propertyRepository,
    ) {}

    public function execute(int $officeId, array $data): Property
    {
        $data['office_id'] = $officeId;
        $data['created_by'] = auth()->id();
        $data['published_at'] = now();

        return DB::transaction(function () use ($data) {
            return $this->propertyRepository->create($data);
        });
    }
}

// app/Actions/ActivateSubscriptionAction.php
class ActivateSubscriptionAction
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptionRepository,
        private OfficeRepositoryInterface $officeRepository,
    ) {}

    public function execute(Subscription $subscription, ?int $updatedBy = null): bool
    {
        return DB::transaction(function () use ($subscription, $updatedBy) {
            // Cancel other active subscriptions
            $this->subscriptionRepository->cancelActiveForOffice(
                $subscription->office_id,
                $subscription->id,
                $updatedBy
            );
            // Activate new subscription
            $this->subscriptionRepository->activate($subscription, $updatedBy);
            // Update office info
            $this->officeRepository->updateSubscriptionInfo($subscription);
            return true;
        });
    }
}
```

### 4. Observer Classes (Requirement 22)

```php
// app/Observers/PropertyObserver.php
class PropertyObserver
{
    public function created(Property $property): void
    {
        $property->office()->increment('total_properties');
    }

    public function deleted(Property $property): void
    {
        $property->office()->decrement('total_properties');
    }
}

// app/Observers/OfficeObserver.php
class OfficeObserver
{
    public function creating(Office $office): void
    {
        if (empty($office->slug) && !empty($office->name)) {
            $office->slug = Str::slug($office->name);
        }
    }
}
```

### 5. Base API Controller with Office Resolution (Requirement 14)

```php
// app/Http/Controllers/Api/BaseOfficeController.php
abstract class BaseOfficeController extends Controller
{
    use ApiResponse;

    protected function resolveOffice(): Office
    {
        $office = auth()->user()->office;
        if (!$office) {
            abort(403, 'المستخدم غير مرتبط بمكتب');
        }
        return $office;
    }

    protected function authorizeOfficeProperty(int $propertyId, Office $office): Property
    {
        $property = $this->propertyRepository->findOfficeProperty($propertyId, $office->id);
        if (!$property) {
            abort(404, 'العقار غير موجود أو غير مصرح لك بالوصول إليه');
        }
        return $property;
    }
}
```

### 6. DTO Refactoring (Requirement 12)

```php
// app/DTOs/BaseDTO.php (refactored)
abstract class BaseDTO
{
    public function __construct(array $data = [])
    {
        $this->fill($data);
    }

    abstract protected function fill(array $data): void;
    abstract public function toArray(): array;

    protected function fileUrl(?string $path): ?string
    {
        return $path ? asset('storage/' . $path) : null;
    }

    public static function fromModel($model): static
    {
        return new static($model->toArray());
    }

    public static function fromArray(array $data): static
    {
        return new static($data);
    }
}
```

### 7. Cache Layer (Requirement 10)

```php
// app/Services/CacheService.php
class CacheService
{
    private const TTL_HOURS = 24;

    public function getGovernorates(): Collection
    {
        return Cache::remember('governorates.active', now()->addHours(self::TTL_HOURS), function () {
            return Governorate::where('is_active', true)->get();
        });
    }

    public function getPropertyTypes(): Collection
    {
        return Cache::remember('property_types.active', now()->addHours(self::TTL_HOURS), function () {
            return PropertyType::where('is_active', true)->get();
        });
    }

    public function getOfferTypes(): Collection
    {
        return Cache::remember('offer_types.active', now()->addHours(self::TTL_HOURS), function () {
            return OfferType::where('is_active', true)->get();
        });
    }

    public function invalidateGovernorates(): void
    {
        Cache::forget('governorates.active');
    }

    public function invalidatePropertyTypes(): void
    {
        Cache::forget('property_types.active');
    }

    public function invalidateOfferTypes(): void
    {
        Cache::forget('offer_types.active');
    }
}
```

### 8. Optimized Dashboard Service (Requirement 7)

```php
// Optimized query approach using GROUP BY
class DashboardService
{
    public function __construct(
        private OfficeRepositoryInterface $officeRepository,
        private SubscriptionRepositoryInterface $subscriptionRepository,
        private PaymentRepositoryInterface $paymentRepository,
        private PropertyRepositoryInterface $propertyRepository,
    ) {}

    public function getOfficesStats(): array
    {
        // Single query with GROUP BY instead of 4 separate COUNT queries
        $stats = $this->officeRepository->getStatsByStatus();
        $newThisMonth = $this->officeRepository->countNewThisMonth();
        // ...
    }
}
```

### 9. Rate Limiting Configuration (Requirement 2)

```php
// bootstrap/app.php or App\Providers\AppServiceProvider
RateLimiter::for('office-login', function (Request $request) {
    return Limit::perMinute(5)->by($request->ip());
});

RateLimiter::for('forgot-password', function (Request $request) {
    return Limit::perMinute(3)->by($request->input('email', $request->ip()));
});
```

### 10. FormRequest Classes (Requirement 20)

```php
// app/Http/Requests/UpdatePropertyStatusRequest.php
class UpdatePropertyStatusRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:available,reserved,sold,rented'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'حالة العقار مطلوبة',
            'status.in' => 'حالة العقار غير صالحة',
        ];
    }
}

// app/Http/Requests/ChangePasswordRequest.php
class ChangePasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed',
                Password::min(8)->mixedCase()->numbers()],
        ];
    }
}
```

### 11. Repository Auto-Discovery (Requirement 13)

```php
// app/Providers/RepositoryServiceProvider.php (refactored)
class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Convention: Interface in Contracts/, Implementation in same namespace
     * e.g., PropertyRepositoryInterface → PropertyRepository
     */
    private array $repositories = [
        PropertyRepositoryInterface::class => PropertyRepository::class,
        OfficeRepositoryInterface::class => OfficeRepository::class,
        SubscriptionRepositoryInterface::class => SubscriptionRepository::class,
        PaymentRepositoryInterface::class => PaymentRepository::class,
        UserRepositoryInterface::class => UserRepository::class,
        GovernorateRepositoryInterface::class => GovernorateRepository::class,
        DistrictRepositoryInterface::class => DistrictRepository::class,
        AreaRepositoryInterface::class => AreaRepository::class,
        PropertyTypeRepositoryInterface::class => PropertyTypeRepository::class,
        OfferTypeRepositoryInterface::class => OfferTypeRepository::class,
    ];

    public function register(): void
    {
        foreach ($this->repositories as $interface => $implementation) {
            $this->app->bind($interface, $implementation);
        }
    }
}
```

## Data Models

No schema changes are required. The optimization focuses on how existing data is queried and accessed:

### Optimized Query Patterns

**Before (countByStatus — 4 queries):**

```php
'available' => $this->model->where('status', 'available')->count(),
'reserved' => $this->model->where('status', 'reserved')->count(),
// ...
```

**After (countByStatus — 1 query):**

```php
$counts = $this->model
    ->select('status', DB::raw('COUNT(*) as count'))
    ->groupBy('status')
    ->pluck('count', 'status')
    ->toArray();

return [
    'available' => $counts['available'] ?? 0,
    'reserved' => $counts['reserved'] ?? 0,
    'sold' => $counts['sold'] ?? 0,
    'rented' => $counts['rented'] ?? 0,
];
```

**Dashboard Monthly Charts (Before — 6 queries per chart):**

```php
for ($i = 5; $i >= 0; $i--) {
    $count = Subscription::whereMonth(...)->count(); // 1 query per iteration
}
```

**Dashboard Monthly Charts (After — 1 query per chart):**

```php
$data = Subscription::select(
    DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
    DB::raw('COUNT(*) as count')
)
->where('created_at', '>=', now()->subMonths(6))
->groupBy('month')
->pluck('count', 'month');
```

### Middleware Eager Loading

**Before (N+1 in CheckOfficeUser):**

```php
$user->office              // Query 1
$user->office->status      // Already loaded
$user->office->hasActiveSubscription()  // Query 2 (subscription check)
```

**After:**

```php
$user->load(['office.subscription' => fn($q) => $q->where('status', 'active')->latest()]);
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: Token Redaction

_For any_ string that matches a password reset token pattern (64-character random string), passing it through the log redaction mechanism SHALL produce output that does not contain the original token value.

**Validates: Requirements 1.3**

### Property 2: Password Validation Correctness

_For any_ string, the password validator SHALL reject it if and only if it fails at least one of: minimum 8 characters, contains at least one uppercase letter, contains at least one lowercase letter, or contains at least one digit. Strings meeting all criteria SHALL be accepted.

**Validates: Requirements 3.1, 3.2**

### Property 3: Error Message Sanitization

_For any_ exception message string thrown during API request processing, the JSON response body SHALL NOT contain the exception message text. The response SHALL contain only a generic user-friendly Arabic error message.

**Validates: Requirements 4.1, 4.2**

### Property 4: Office Property Ownership Isolation

_For any_ property ID and office ID pair where the property does not belong to the office, the show endpoint SHALL return HTTP 404. Only when property.office_id matches the authenticated office's ID SHALL the property data be returned.

**Validates: Requirements 5.1, 5.2**

### Property 5: Grouped Query Equivalence

_For any_ set of records with various status values, the result of a single GROUP BY query SHALL produce identical counts to the sum of individual per-status COUNT queries. This applies to offices by status, subscriptions by status, payments by status, and properties by status.

**Validates: Requirements 7.1, 7.2, 7.3, 7.4, 8.1, 8.2**

### Property 6: Cache Invalidation on Modification

_For any_ create or update operation on a Governorate, PropertyType, or OfferType entity, the corresponding cache key SHALL be invalidated (removed), ensuring the next read fetches fresh data from the database.

**Validates: Requirements 10.4**

### Property 7: DTO Factory Round-Trip Consistency

_For any_ valid Office model instance, `OfficeDTO::fromModel($model)->toArray()` SHALL produce an array where every non-null field matches the corresponding model attribute. Similarly, _for any_ valid array of office data, `OfficeDTO::fromArray($data)->toArray()` SHALL preserve all provided field values.

**Validates: Requirements 12.2, 12.3**

### Property 8: Unified API Response Structure

_For any_ successful API response, the JSON body SHALL contain exactly the keys `success` (true), `message` (string), and `data`. _For any_ error API response, the JSON body SHALL contain `success` (false) and `message` (string). _For any_ paginated response, the JSON body SHALL additionally contain `meta` with keys `current_page`, `last_page`, `per_page`, and `total`.

**Validates: Requirements 21.1, 21.2, 21.4**

### Property 9: Observer Counter Invariant

_For any_ sequence of property creation and deletion operations on an office, the office's `total_properties` counter SHALL equal the actual count of non-deleted properties belonging to that office.

**Validates: Requirements 22.1, 22.2**

### Property 10: Slug Generation from Name

_For any_ office name string, the generated slug SHALL be a non-empty, URL-safe string (containing only lowercase letters, digits, and hyphens) that is deterministically derived from the name.

**Validates: Requirements 22.3**

## Error Handling

### API Error Responses

All API errors follow the unified response structure:

```php
// Generic server error (500)
{
    "success": false,
    "message": "حدث خطأ في الخادم. يرجى المحاولة لاحقاً"
}

// Validation error (422)
{
    "success": false,
    "message": "بيانات غير صالحة",
    "errors": {
        "field_name": ["رسالة الخطأ"]
    }
}

// Authorization error (403)
{
    "success": false,
    "message": "غير مصرح لك بهذا الإجراء"
}

// Not found (404)
{
    "success": false,
    "message": "المورد غير موجود"
}

// Rate limited (429)
{
    "success": false,
    "message": "تم تجاوز الحد المسموح. يرجى المحاولة بعد X ثانية"
}
```

### Exception Handling Strategy

1. **Global Exception Handler** (`bootstrap/app.php`): Catches all unhandled exceptions, logs full details, returns sanitized response.
2. **Service Layer**: Throws domain-specific exceptions (e.g., `SubscriptionExpiredException`).
3. **Repository Layer**: Lets Eloquent exceptions bubble up (ModelNotFoundException → 404).
4. **Action Classes**: Wrap operations in DB transactions, rollback on failure.

### Log Redaction

A custom log processor strips sensitive patterns (tokens, passwords) before writing:

```php
// app/Logging/SensitiveDataProcessor.php
class SensitiveDataProcessor
{
    private array $patterns = [
        '/[a-zA-Z0-9]{60,}/',  // Long random tokens
        '/password["\s:=]+[^\s,}]+/i',  // Password values
    ];

    public function __invoke(array $record): array
    {
        $record['message'] = $this->redact($record['message']);
        return $record;
    }
}
```

## Testing Strategy

### Testing Approach

This feature involves refactoring existing code with clear input/output behavior, making it suitable for a combination of property-based tests and unit tests.

**Property-Based Testing Library**: [PHPUnit](https://phpunit.de/) with custom data providers generating random inputs (PHP does not have a mainstream PBT library like QuickCheck, so we use PHPUnit data providers with Faker to generate diverse inputs across 100+ iterations).

**Alternative**: Install `spatie/phpunit-snapshot-assertions` for structural tests, and use PHPUnit's `@dataProvider` with loops for property-style testing.

### Test Categories

| Category                                                            | Approach                                                     | Requirements            |
| ------------------------------------------------------------------- | ------------------------------------------------------------ | ----------------------- |
| Security (token redaction, password validation, error sanitization) | Property tests with random inputs                            | 1.3, 3.1, 3.2, 4.1, 4.2 |
| IDOR protection                                                     | Property tests with random office/property combinations      | 5.1, 5.2                |
| Query optimization                                                  | Property tests comparing grouped vs individual query results | 7.x, 8.x                |
| Cache invalidation                                                  | Integration tests with cache assertions                      | 10.4                    |
| DTO consistency                                                     | Property tests with random model data                        | 12.2, 12.3              |
| API response structure                                              | Property tests across all endpoints                          | 21.1, 21.2, 21.4        |
| Observer counters                                                   | Property tests with create/delete sequences                  | 22.1, 22.2              |
| Slug generation                                                     | Property tests with random name strings                      | 22.3                    |
| Rate limiting                                                       | Integration tests with request counting                      | 2.x                     |
| Code structure (SRP, DIP, patterns)                                 | Static analysis / smoke tests                                | 15-20                   |

### Property Test Configuration

- Minimum 100 iterations per property test
- Each test tagged with: `Feature: system-optimization, Property {N}: {title}`
- Use Laravel's `RefreshDatabase` trait for isolation
- Use Faker for generating random inputs

### Unit Test Focus

- Specific edge cases (empty strings, boundary values)
- Integration points between layers
- Error condition handling
- Rate limiter threshold verification
