# Implementation Plan: System Optimization

## Overview

This plan implements the system optimization in phases: security fixes first (highest priority), then performance improvements, then code quality refactoring. Each phase builds on the previous, with testing integrated alongside implementation.

## Tasks

- [x]   1. Security: Token protection and error sanitization
    - [x] 1.1 Create SensitiveDataProcessor log channel processor
        - Create `app/Logging/SensitiveDataProcessor.php` that redacts token patterns from log messages
        - Register the processor in `config/logging.php` for all channels
        - Remove the `Log::info('Password reset token for ...')` line from `AuthService::sendPasswordResetLink()`
        - _Requirements: 1.1, 1.2, 1.3_
    - [x] 1.2 Create ApiResponse trait with unified response methods
        - Create `app/Http/Traits/ApiResponse.php` with `successResponse()`, `errorResponse()`, `paginatedResponse()` methods
        - Ensure error responses never expose exception messages — use generic Arabic messages
        - _Requirements: 4.1, 4.2, 21.1, 21.2, 21.4_
    - [x] 1.3 Update global exception handler to sanitize error responses
        - Modify `bootstrap/app.php` exception rendering to use ApiResponse format for API routes
        - Log full exception details internally, return only generic message to client
        - Ensure consistent error message for auth failures (email not found vs wrong password)
        - _Requirements: 4.1, 4.2, 4.3_
    - [ ]\* 1.4 Write property tests for token redaction and error sanitization
        - **Property 1: Token Redaction** — Generate 100 random 64-char strings, verify redaction masks them
        - **Property 3: Error Message Sanitization** — Generate 100 random exception messages, verify none appear in API response
        - **Validates: Requirements 1.3, 4.1, 4.2**

- [x]   2. Security: Rate limiting and password strength
    - [x] 2.1 Configure rate limiters for auth endpoints
        - Add `RateLimiter::for('office-login', ...)` in `AppServiceProvider::boot()` — 5/min per IP
        - Add `RateLimiter::for('forgot-password', ...)` — 3/min per email
        - Apply `throttle:office-login` middleware to `/office/login` route
        - Apply `throttle:forgot-password` middleware to `/office/forgot-password` route
        - Ensure successful login resets the rate limiter via `RateLimiter::clear()`
        - _Requirements: 2.1, 2.2, 2.3, 2.4_
    - [x] 2.2 Create ChangePasswordRequest FormRequest with strong password rules
        - Create `app/Http/Requests/ChangePasswordRequest.php`
        - Rules: `current_password` required, `new_password` min:8, mixedCase, numbers, confirmed
        - Include Arabic error messages
        - Update `AuthController::changePassword()` to use this FormRequest
        - _Requirements: 3.1, 3.2, 3.3, 3.4, 20.3_
    - [ ]\* 2.3 Write property tests for password validation
        - **Property 2: Password Validation Correctness** — Generate 100 random strings with controlled character composition, verify accept/reject logic
        - **Validates: Requirements 3.1, 3.2**

- [x]   3. Security: IDOR fix and office authorization centralization
    - [x] 3.1 Create BaseOfficeController with centralized office resolution
        - Create `app/Http/Controllers/Api/BaseOfficeController.php` extending Controller
        - Add `use ApiResponse` trait
        - Add `resolveOffice()` method that returns office or aborts with 403
        - Add `authorizeOfficeProperty($propertyId, $office)` helper method
        - _Requirements: 5.1, 5.2, 5.3, 14.1, 14.2, 14.3_
    - [x] 3.2 Refactor OfficePropertyController to extend BaseOfficeController
        - Replace all inline `auth()->user()->office` + null checks with `$this->resolveOffice()`
        - Fix IDOR in `show()` method — use `findOfficeProperty($id, $office->id)` instead of `getPropertyById($id)` + manual check
        - Use `$this->successResponse()`, `$this->errorResponse()`, `$this->paginatedResponse()` for all responses
        - _Requirements: 5.1, 5.2, 5.3, 14.1, 21.1, 21.2_
    - [x] 3.3 Refactor PropertyImageController to extend BaseOfficeController
        - Replace all repeated office/property authorization blocks with `$this->resolveOffice()` and `$this->authorizeOfficeProperty()`
        - Use ApiResponse trait methods for all responses
        - _Requirements: 11.1, 11.2, 11.3, 14.3_
    - [ ]\* 3.4 Write property tests for IDOR protection
        - **Property 4: Office Property Ownership Isolation** — Generate 100 random office/property pairs, verify non-owned properties return 404
        - **Validates: Requirements 5.1, 5.2**

- [x]   4. Checkpoint - Security fixes complete
    - Ensure all tests pass, ask the user if questions arise.

- [x]   5. Performance: Repository query optimization
    - [x] 5.1 Create repository interfaces extending BaseRepositoryInterface
        - Create `app/Repositories/Contracts/PropertyRepositoryInterface.php`
        - Create `app/Repositories/Contracts/OfficeRepositoryInterface.php`
        - Create `app/Repositories/Contracts/SubscriptionRepositoryInterface.php`
        - Create `app/Repositories/Contracts/PaymentRepositoryInterface.php`
        - Create interfaces for remaining repositories (User, Governorate, District, Area, PropertyType, OfferType)
        - Each interface extends BaseRepositoryInterface and declares domain-specific methods
        - _Requirements: 18.1, 18.4_
    - [x] 5.2 Optimize PropertyRepository countByStatus methods
        - Refactor `countByStatus()` to use single `GROUP BY status` query
        - Refactor `countOfficePropertiesByStatus()` to use single `GROUP BY` with `WHERE office_id`
        - _Requirements: 8.1, 8.2, 8.3_
    - [x] 5.3 Create SubscriptionRepository
        - Create `app/Repositories/SubscriptionRepository.php` extending BaseRepository
        - Implement `countByStatus()` with GROUP BY query
        - Implement `getExpiringSoon()`, `expireOverdue()`, `getActiveForOffice()`
        - _Requirements: 16.3_
    - [x] 5.4 Create missing repository methods for dashboard stats
        - Add `getStatsByStatus()` to OfficeRepository using GROUP BY
        - Add `countNewThisMonth()` to OfficeRepository
        - Add `getStatsByStatus()` to PaymentRepository using GROUP BY with conditional SUM
        - Add `getRevenueThisMonth()` and `getMonthlyRevenue()` to PaymentRepository
        - _Requirements: 7.1, 7.2, 7.3, 7.4_
    - [ ]\* 5.5 Write property tests for grouped query equivalence
        - **Property 5: Grouped Query Equivalence** — Seed random records, verify GROUP BY results match individual COUNT results
        - **Validates: Requirements 7.1, 7.2, 7.3, 7.4, 8.1, 8.2**

- [x]   6. Performance: Dashboard optimization and caching
    - [x] 6.1 Refactor DashboardService to use repositories
        - Inject repository interfaces instead of using Model classes directly
        - Replace all `Model::where()->count()` calls with repository methods
        - Optimize chart queries to use single grouped queries with date aggregation instead of loops
        - _Requirements: 7.5, 7.6, 16.2_
    - [x] 6.2 Optimize CheckOfficeUser middleware with eager loading
        - Load `office.subscription` relationship eagerly: `$user->load(['office.subscription' => ...])`
        - Use pre-loaded relationships for all checks instead of triggering new queries
        - _Requirements: 9.1, 9.2, 9.3_
    - [x] 6.3 Implement CacheService for static lookup data
        - Create `app/Services/CacheService.php` with methods for governorates, property types, offer types
        - Set 24-hour TTL for all cached data
        - Add invalidation methods called from Observers
        - Update `PublicDataController` to use CacheService
        - _Requirements: 10.1, 10.2, 10.3, 10.4, 10.5_
    - [ ]\* 6.4 Write property tests for cache invalidation
        - **Property 6: Cache Invalidation on Modification** — Create/update entities, verify cache is cleared
        - **Validates: Requirements 10.4**

- [x]   7. Checkpoint - Performance improvements complete
    - Ensure all tests pass, ask the user if questions arise.

- [x]   8. Code Quality: DTO refactoring and Observer pattern
    - [x] 8.1 Refactor BaseDTO and OfficeDTO to use array-based construction
        - Update `app/DTOs/BaseDTO.php` with abstract `fill()` method and static factory methods (`fromModel`, `fromArray`)
        - Refactor `OfficeDTO` to accept single array parameter instead of 34 positional params
        - Keep `fromModel()` as static factory, add `fromArray()` factory
        - Ensure `toArray()` and `toIndexArray()` still work correctly
        - _Requirements: 12.1, 12.2, 12.3, 12.4_
    - [x] 8.2 Create PropertyObserver and OfficeObserver
        - Create `app/Observers/PropertyObserver.php` — handle `created` (increment counter) and `deleted` (decrement counter)
        - Create `app/Observers/OfficeObserver.php` — handle `creating` (generate slug)
        - Register observers in `AppServiceProvider::boot()` or via model `$observers` property
        - Remove counter logic from `PropertyService::createOfficeProperty()` and `deleteOfficeProperty()`
        - Remove slug logic from `OfficeRepository::create()`
        - _Requirements: 22.1, 22.2, 22.3, 22.4, 17.2_
    - [ ]\* 8.3 Write property tests for Observer counter invariant and slug generation
        - **Property 9: Observer Counter Invariant** — Create/delete random properties, verify counter matches actual count
        - **Property 10: Slug Generation from Name** — Generate 100 random name strings, verify slug is URL-safe and non-empty
        - **Validates: Requirements 22.1, 22.2, 22.3**

- [x]   9. Code Quality: Repository pattern strict adherence and DIP
    - [x] 9.1 Refactor RepositoryServiceProvider to use interface-based binding array
        - Replace manual bindings with a `$repositories` array mapping interfaces to implementations
        - Bind all repository interfaces to their concrete classes
        - _Requirements: 13.1, 13.2, 13.3, 18.2_
    - [x] 9.2 Update all services to depend on repository interfaces
        - Update `PropertyService` constructor to type-hint `PropertyRepositoryInterface`
        - Update `DashboardService` constructor to type-hint repository interfaces
        - Update `SubscriptionService` to use `SubscriptionRepositoryInterface` instead of direct model access
        - Remove direct Eloquent model usage from all service classes
        - _Requirements: 16.1, 16.3, 16.5, 18.1, 18.3_
    - [x] 9.3 Remove file upload logic from OfficeRepository
        - Move file upload handling to rely solely on `BaseRepository::handleFileUploads()`
        - Remove duplicate file handling code from `OfficeRepository::create()` and `update()`
        - _Requirements: 17.1_

- [x]   10. Code Quality: Action pattern and FormRequest classes
    - [x] 10.1 Create Action classes for complex operations
        - Create `app/Actions/CreatePropertyAction.php` — encapsulates property creation with office context
        - Create `app/Actions/ActivateSubscriptionAction.php` — encapsulates subscription activation with side effects
        - Create `app/Actions/RenewSubscriptionAction.php` — encapsulates renewal logic
        - Update controllers to use Action classes instead of inline business logic
        - _Requirements: 19.1, 19.2, 19.3, 19.4_
    - [x] 10.2 Create missing FormRequest classes and remove inline validation
        - Create `app/Http/Requests/UpdatePropertyStatusRequest.php` with Arabic messages
        - Create `app/Http/Requests/ReorderImagesRequest.php`
        - Create `app/Http/Requests/UploadImageRequest.php`
        - Create `app/Http/Requests/UploadMultipleImagesRequest.php`
        - Replace all `$request->validate()` calls in API controllers with FormRequest type-hints
        - _Requirements: 20.1, 20.2, 20.4_
    - [ ]\* 10.3 Write property tests for DTO factory methods
        - **Property 7: DTO Factory Round-Trip Consistency** — Generate 100 random Office data arrays, verify fromArray()->toArray() preserves values
        - **Validates: Requirements 12.2, 12.3**

- [x]   11. Code Quality: Return types and admin route permissions
    - [x] 11.1 Add explicit return types to all service methods
        - Add return types to all public methods in `AuthService`
        - Add return types to all public methods in `DashboardService`
        - Add return types to all public methods in `PropertyService`, `SubscriptionService`
        - Use nullable syntax (`?Type`) where methods can return null
        - _Requirements: 15.1, 15.2, 15.3_
    - [x] 11.2 Ensure consistent permission middleware on admin routes
        - Audit all admin resource routes for permission middleware
        - Apply `RoutePermissions::can('{resource}.{action}')` consistently to all route groups
        - Verify naming convention follows `{resource}.{action}` pattern
        - _Requirements: 6.1, 6.2, 6.3_

- [x]   12. Integration: Wire everything together and verify unified API responses
    - [x] 12.1 Apply ApiResponse trait to all remaining API controllers
        - Update `OfficeDashboardController`, `OfficeEmployeeController`, `OfficeSubscriptionController`, `OfficeProfileController`, `OfficePlanController`, `OfficePaymentController`, `PublicDataController` to use ApiResponse trait
        - Ensure all responses follow the unified structure
        - _Requirements: 21.1, 21.2, 21.3, 21.4_
    - [ ]\* 12.2 Write property tests for unified API response structure
        - **Property 8: Unified API Response Structure** — Hit multiple endpoints, verify all responses match the defined structure
        - **Validates: Requirements 21.1, 21.2, 21.4**

- [x]   13. Final checkpoint - All optimizations complete
    - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties (100+ iterations each)
- Unit tests validate specific examples and edge cases
- Security tasks (1-4) should be completed first as they address active vulnerabilities
- The refactoring maintains backward compatibility with the mobile app API contract
