# Requirements Document

## Introduction

تحسين شامل لمنصة "دليل العقار" (Dalil Al-Aqar) يشمل ثلاثة محاور رئيسية: إصلاح الثغرات الأمنية الحرجة، تحسين أداء الاستعلامات وتقليل الحمل على قاعدة البيانات، وتحسين جودة الكود من خلال إزالة التكرار وتوحيد الأنماط المعمارية. المنصة مبنية على Laravel 12 + Inertia.js + Vue 3 وتخدم لوحة تحكم إدارية وتطبيق موبايل للمكاتب العقارية عبر API.

## Glossary

- **Auth_Service**: خدمة المصادقة المسؤولة عن تسجيل الدخول وإعادة تعيين كلمات المرور
- **Dashboard_Service**: خدمة لوحة المعلومات التي تجمع الإحصائيات من قاعدة البيانات
- **Property_Repository**: طبقة الوصول لبيانات العقارات
- **CheckOfficeUser_Middleware**: وسيط التحقق من صلاحيات مستخدمي المكاتب
- **OfficeProperty_Controller**: متحكم إدارة عقارات المكتب في API
- **PropertyImage_Controller**: متحكم إدارة صور العقارات في API
- **Office_DTO**: كائن نقل بيانات المكتب
- **Property_DTO**: كائن نقل بيانات العقار
- **Repository_Service_Provider**: مزود خدمة ربط المستودعات
- **Rate_Limiter**: آلية تحديد عدد الطلبات المسموح بها خلال فترة زمنية
- **Cache_Layer**: طبقة التخزين المؤقت للبيانات شبه الثابتة
- **IDOR**: Insecure Direct Object Reference - ثغرة الوصول المباشر غير الآمن للكائنات
- **SRP**: Single Responsibility Principle - مبدأ المسؤولية الواحدة
- **DIP**: Dependency Inversion Principle - مبدأ عكس التبعية
- **Action_Class**: فئة تغلف عملية تجارية واحدة معقدة بطريقة قابلة لإعادة الاستخدام
- **Observer_Pattern**: نمط المراقب لمعالجة أحداث دورة حياة النماذج
- **ApiResponse_Trait**: سمة مشتركة لتوحيد بنية استجابات API
- **FormRequest_Class**: فئة Laravel للتحقق من صحة المدخلات بشكل منفصل عن المتحكم

## Requirements

### Requirement 1: حماية البيانات الحساسة في السجلات

**User Story:** As a security engineer, I want to prevent sensitive tokens from being logged in plain text, so that password reset tokens cannot be extracted from log files.

#### Acceptance Criteria

1. WHEN the Auth_Service generates a password reset token, THE Auth_Service SHALL NOT log the token value in any log level
2. WHEN an error occurs during password reset, THE Auth_Service SHALL log only the error type and user email without exposing internal token values
3. IF a sensitive value is accidentally passed to the logger, THEN THE Auth_Service SHALL redact the value before writing to logs

### Requirement 2: تحديد معدل الطلبات على نقاط المصادقة

**User Story:** As a security engineer, I want to rate-limit authentication endpoints, so that brute-force attacks are mitigated.

#### Acceptance Criteria

1. THE Rate_Limiter SHALL restrict the `/office/login` endpoint to a maximum of 5 attempts per minute per IP address
2. THE Rate_Limiter SHALL restrict the `/office/forgot-password` endpoint to a maximum of 3 attempts per minute per email address
3. WHEN the rate limit is exceeded, THE Rate_Limiter SHALL return HTTP 429 with a `Retry-After` header indicating seconds until the next allowed attempt
4. WHEN a successful login occurs, THE Rate_Limiter SHALL reset the attempt counter for that IP address

### Requirement 3: تعزيز متطلبات كلمة المرور

**User Story:** As a security engineer, I want to enforce strong password policies, so that user accounts are protected against dictionary and brute-force attacks.

#### Acceptance Criteria

1. THE Auth_Service SHALL require passwords with a minimum length of 8 characters
2. THE Auth_Service SHALL require passwords to contain at least one uppercase letter, one lowercase letter, and one digit
3. WHEN a user submits a password that does not meet the requirements, THE Auth_Service SHALL return a validation error specifying which criteria are not met
4. WHEN a password change or reset is performed, THE Auth_Service SHALL apply the same password strength rules

### Requirement 4: إخفاء التفاصيل الداخلية من رسائل الخطأ

**User Story:** As a security engineer, I want to prevent internal error details from being exposed to API consumers, so that attackers cannot gain information about the system internals.

#### Acceptance Criteria

1. WHEN an unhandled exception occurs in any API controller, THE OfficeProperty_Controller SHALL return a generic error message without exposing the exception message
2. WHEN an unhandled exception occurs, THE PropertyImage_Controller SHALL log the full exception details internally and return only a user-friendly Arabic error message
3. THE Auth_Service SHALL return consistent error messages for authentication failures regardless of whether the email exists or the password is wrong

### Requirement 5: إصلاح ثغرة IDOR في عرض العقارات

**User Story:** As a security engineer, I want to ensure office users can only access their own properties, so that data isolation between offices is maintained.

#### Acceptance Criteria

1. WHEN an office user requests a property via the show endpoint, THE OfficeProperty_Controller SHALL verify ownership before returning property data
2. WHEN an office user requests a property belonging to another office, THE OfficeProperty_Controller SHALL return HTTP 404 without revealing the property exists
3. THE OfficeProperty_Controller SHALL use a single query that filters by both property ID and office ID to prevent timing-based information leakage

### Requirement 6: توحيد صلاحيات المسارات الإدارية

**User Story:** As a security engineer, I want all admin routes to have consistent permission middleware, so that no administrative action can be performed without proper authorization.

#### Acceptance Criteria

1. THE Admin routes SHALL apply permission middleware to every resource route group
2. WHEN a user without the required permission accesses an admin route, THE Admin routes SHALL return HTTP 403
3. THE Admin routes SHALL use a consistent permission naming convention following the pattern `{resource}.{action}`

### Requirement 7: تحسين أداء لوحة المعلومات

**User Story:** As a developer, I want to optimize dashboard queries, so that the admin dashboard loads within acceptable response times.

#### Acceptance Criteria

1. THE Dashboard_Service SHALL retrieve office statistics using a single grouped query instead of individual COUNT queries per status
2. THE Dashboard_Service SHALL retrieve subscription statistics using a single grouped query with conditional aggregation
3. THE Dashboard_Service SHALL retrieve payment statistics using a single query with conditional SUM and COUNT aggregation
4. THE Dashboard_Service SHALL retrieve property statistics using a single grouped query instead of individual COUNT queries per status
5. WHEN chart data is requested, THE Dashboard_Service SHALL use grouped queries with date-based aggregation instead of iterating with individual queries per month
6. THE Dashboard_Service SHALL reduce total database queries from approximately 30-40 to fewer than 10 per page load

### Requirement 8: تحسين أداء استعلامات المستودع

**User Story:** As a developer, I want to optimize repository query patterns, so that repeated database calls are consolidated.

#### Acceptance Criteria

1. THE Property_Repository SHALL implement `countByStatus` using a single `GROUP BY` query instead of multiple individual COUNT queries
2. THE Property_Repository SHALL implement `countOfficePropertiesByStatus` using a single `GROUP BY` query with a WHERE clause for office_id
3. WHEN counting properties by status, THE Property_Repository SHALL return all status counts from one database round-trip

### Requirement 9: تحسين أداء وسيط التحقق من المكتب

**User Story:** As a developer, I want to eliminate N+1 queries in the office middleware, so that every API request does not trigger redundant database calls.

#### Acceptance Criteria

1. THE CheckOfficeUser_Middleware SHALL load the office relationship with the user in a single eager-loaded query
2. THE CheckOfficeUser_Middleware SHALL load the active subscription relationship alongside the office in the same query
3. WHEN the middleware checks subscription status, THE CheckOfficeUser_Middleware SHALL use the pre-loaded relationship instead of issuing a new query

### Requirement 10: تخزين مؤقت للبيانات شبه الثابتة

**User Story:** As a developer, I want to cache static lookup data, so that repeated requests for governorates, property types, and offer types do not hit the database.

#### Acceptance Criteria

1. THE Cache_Layer SHALL cache governorate data for 24 hours
2. THE Cache_Layer SHALL cache property type data for 24 hours
3. THE Cache_Layer SHALL cache offer type data for 24 hours
4. WHEN a governorate, property type, or offer type is created or updated, THE Cache_Layer SHALL invalidate the corresponding cache entry
5. WHEN cached data is available, THE Cache_Layer SHALL return it without executing a database query

### Requirement 11: إزالة تكرار الكود في متحكم الصور

**User Story:** As a developer, I want to eliminate duplicated authorization logic in the PropertyImage controller, so that the code is maintainable and consistent.

#### Acceptance Criteria

1. THE PropertyImage_Controller SHALL extract the repeated office verification and property ownership check into a reusable method or middleware
2. WHEN the authorization check fails, THE PropertyImage_Controller SHALL return the same error response format regardless of which endpoint was called
3. THE PropertyImage_Controller SHALL reduce the authorization boilerplate from approximately 15 lines per method to a single method call or middleware application

### Requirement 12: توحيد نمط DTO

**User Story:** As a developer, I want a consistent DTO pattern across the application, so that data transfer objects are easy to create, maintain, and extend.

#### Acceptance Criteria

1. THE Office_DTO SHALL accept a single array or model parameter in its constructor instead of 34 individual parameters
2. THE Office_DTO SHALL provide a static `fromModel` factory method that extracts data from an Eloquent model
3. THE Office_DTO SHALL provide a static `fromArray` factory method for creating instances from validated request data
4. WHEN a new field is added to the Office model, THE Office_DTO SHALL require modification in only the property declaration and the mapping logic, not the constructor signature

### Requirement 13: تحسين مزود خدمة المستودعات

**User Story:** As a developer, I want the repository service provider to use automatic binding discovery, so that adding new repositories does not require manual registration.

#### Acceptance Criteria

1. THE Repository_Service_Provider SHALL use a configuration array or convention-based auto-discovery to bind repositories
2. WHEN a new repository class is created following the naming convention, THE Repository_Service_Provider SHALL bind it automatically without code modification
3. THE Repository_Service_Provider SHALL maintain the ability to override specific bindings when custom configuration is needed

### Requirement 14: إزالة تكرار فحص المكتب في متحكمات API

**User Story:** As a developer, I want to eliminate the repeated office null-check pattern in API controllers, so that the code is DRY and consistent.

#### Acceptance Criteria

1. THE OfficeProperty_Controller SHALL access the authenticated office through a shared base method or middleware-injected attribute
2. WHEN the authenticated user has no associated office, THE OfficeProperty_Controller SHALL return HTTP 403 from a single centralized check
3. THE PropertyImage_Controller SHALL use the same centralized office resolution mechanism as the OfficeProperty_Controller

### Requirement 15: إضافة أنواع الإرجاع للخدمات

**User Story:** As a developer, I want all service methods to have explicit return type declarations, so that the codebase is self-documenting and IDE-friendly.

#### Acceptance Criteria

1. THE Auth_Service SHALL declare return types on all public methods
2. THE Dashboard_Service SHALL declare return types on all public methods
3. WHEN a service method can return null, THE Auth_Service SHALL use nullable return type syntax (`?Type` or `Type|null`)

### Requirement 16: الالتزام بنمط Repository Pattern بشكل صارم

**User Story:** As a developer, I want all data access to go through the repository layer exclusively, so that business logic is decoupled from the persistence layer.

#### Acceptance Criteria

1. THE Service layer SHALL NOT use Eloquent models directly for queries — all database operations SHALL go through the corresponding Repository
2. THE Dashboard_Service SHALL use repositories instead of calling Model::count() and Model::where() directly
3. THE SubscriptionService SHALL use a SubscriptionRepository instead of calling Subscription::create() and Subscription::where() directly
4. WHEN a new entity requires data access, a corresponding Repository class SHALL be created following the BaseRepository pattern
5. THE Repository layer SHALL be the ONLY layer that imports and uses Eloquent Model classes for query operations

### Requirement 17: الالتزام بنمط Single Responsibility Principle (SRP)

**User Story:** As a developer, I want each class to have a single well-defined responsibility, so that the codebase is modular and easy to maintain.

#### Acceptance Criteria

1. THE OfficeRepository SHALL NOT handle file upload logic — file operations SHALL be delegated to a dedicated FileService or handled by the BaseRepository's generic file handler
2. THE PropertyService SHALL NOT directly access the Office model for incrementing counters — it SHALL delegate to the OfficeRepository
3. THE AuthService SHALL separate token generation logic from email sending logic into distinct methods or services
4. WHEN a service method exceeds 30 lines, it SHALL be refactored into smaller private methods with descriptive names

### Requirement 18: الالتزام بنمط Dependency Inversion Principle (DIP)

**User Story:** As a developer, I want all dependencies to be injected through interfaces, so that components are loosely coupled and testable.

#### Acceptance Criteria

1. THE Service layer SHALL depend on Repository interfaces (contracts) rather than concrete Repository implementations
2. THE Repository_Service_Provider SHALL bind interfaces to concrete implementations
3. WHEN a service requires a repository, it SHALL type-hint the interface in its constructor, not the concrete class
4. THE BaseRepositoryInterface SHALL be extended by specific repository interfaces (e.g., PropertyRepositoryInterface, OfficeRepositoryInterface)

### Requirement 19: الالتزام بنمط Action Pattern للعمليات المعقدة

**User Story:** As a developer, I want complex business operations to be encapsulated in dedicated Action classes, so that controllers remain thin and business logic is reusable.

#### Acceptance Criteria

1. WHEN a controller method contains business logic beyond simple CRUD delegation, THE logic SHALL be extracted into a dedicated Action class
2. THE Action classes SHALL follow the naming convention `{Verb}{Noun}Action` (e.g., `CreateSubscriptionAction`, `ActivateOfficeAction`)
3. EACH Action class SHALL have a single public `execute` method that performs the operation
4. THE Action classes SHALL be injectable and SHALL receive their dependencies through constructor injection

### Requirement 20: الالتزام بنمط Form Request للتحقق من المدخلات

**User Story:** As a developer, I want all input validation to be handled exclusively through Form Request classes, so that controllers are free of validation logic.

#### Acceptance Criteria

1. THE API controllers SHALL NOT contain inline `$request->validate()` calls — all validation SHALL use dedicated FormRequest classes
2. WHEN the `updateStatus` endpoint validates status values, it SHALL use a dedicated `UpdatePropertyStatusRequest` FormRequest class
3. WHEN the `changePassword` endpoint validates password inputs, it SHALL use a dedicated `ChangePasswordRequest` FormRequest class
4. EACH FormRequest class SHALL include Arabic error messages and attribute names

### Requirement 21: الالتزام بنمط Response Pattern موحد لـ API

**User Story:** As a developer, I want all API responses to follow a consistent structure, so that the mobile app can parse responses predictably.

#### Acceptance Criteria

1. ALL API success responses SHALL follow the structure: `{ "success": true, "message": "...", "data": {...} }`
2. ALL API error responses SHALL follow the structure: `{ "success": false, "message": "...", "errors": {...} }`
3. THE API controllers SHALL use a shared ApiResponse trait or helper class to generate responses
4. WHEN pagination is included, THE response SHALL include `meta` with `current_page`, `last_page`, `per_page`, and `total` fields

### Requirement 22: الالتزام بنمط Observer Pattern لأحداث النظام

**User Story:** As a developer, I want model lifecycle events to be handled through Observers, so that side effects are decoupled from the main business logic.

#### Acceptance Criteria

1. WHEN a Property is created, THE PropertyObserver SHALL handle incrementing the office's total_properties counter instead of the service doing it inline
2. WHEN a Property is deleted, THE PropertyObserver SHALL handle decrementing the office's total_properties counter
3. WHEN an Office is created, THE OfficeObserver SHALL handle generating the slug automatically
4. THE Observers SHALL be registered in the AppServiceProvider or via model $observers property
