# Technical Design: n8n WhatsApp Enhancements

## Overview

This design covers enhancements to the existing n8n-WhatsApp integration for the Dalil Al-Aqar real estate platform. The enhancements include:

1. **API Documentation** — A comprehensive Markdown reference for all n8n webhook endpoints
2. **Welcome Message** — Automatic detection of new conversations with a configurable welcome message flag
3. **Name Collection Flow** — A PATCH endpoint to update `guest_name` on conversations
4. **Interactive Message Formats** — Support for WhatsApp interactive messages (buttons, lists, quick replies) in the reply endpoint
5. **Documentation Updates** — Keeping the API docs in sync with new endpoints

The system is built on Laravel (PHP) with an existing `N8nWebhookController`, `ChatbotService`, and `VerifyN8nApiKey` middleware. All new endpoints follow the same authentication and rate-limiting patterns.

## Architecture

```mermaid
flowchart TD
    N8N[n8n Workflow Engine] -->|HTTP + X-N8N-API-Key| MW[VerifyN8nApiKey Middleware]
    MW --> CTRL[N8nWebhookController]
    CTRL --> SVC[ChatbotService]
    SVC --> CONV[(Conversation Model)]
    SVC --> MSG[(Message Model)]
    CTRL --> SETTINGS[N8nSettingsService]
    SETTINGS --> N8NSET[(N8nSetting Model)]

    subgraph New Endpoints
        CTRL -->|PATCH /conversations/{id}/name| NAME[updateName action]
        CTRL -->|POST /reply with message_type| INTERACTIVE[Interactive message handling]
    end

    subgraph Enhanced Response
        CTRL -->|whatsappIncoming response| WELCOME[welcome_message + is_new_conversation flags]
    end
```

All new endpoints live within the existing `webhooks/n8n` route group, inheriting:

- `throttle:n8n-webhook` rate limiting
- `verify.n8n.api.key` middleware (checks `X-N8N-API-Key` header)

No new middleware or service classes are needed. The changes extend the existing controller and service.

## Components and Interfaces

### 1. N8nWebhookController (Extended)

**New method: `updateConversationName`**

```php
public function updateConversationName(UpdateConversationNameRequest $request, int $id): JsonResponse
```

- Route: `PATCH /api/webhooks/n8n/conversations/{id}/name`
- Validates name (required, string, max:100)
- Returns updated conversation data (id, guest_name, guest_phone)

**Modified method: `whatsappIncoming`**

- Response now includes `is_new_conversation` (bool) and `welcome_message` (string|null)
- The `ChatbotService::handleIncomingWhatsapp` return array is extended with these fields

**Modified method: `reply`**

- Accepts optional `message_type` field ("text" | "interactive", defaults to "text")
- When "interactive", validates the `body` structure based on `type` sub-field
- Stores interactive messages as JSON-encoded strings in the Message `body` field

### 2. ChatbotService (Extended)

**Modified method: `handleIncomingWhatsapp`**

- Detects whether the conversation is newly created
- Returns `is_new_conversation` flag and `welcome_message` text from N8nSetting

**Modified method: `storeReply`**

- Accepts an optional `message_type` parameter
- When "interactive", JSON-encodes the body before storing

**New method: `getWelcomeMessage`**

```php
public function getWelcomeMessage(): string
```

- Retrieves welcome message from N8nSetting or returns default

### 3. N8nSettingsService (Extended)

**New method: `getWelcomeMessage`**

```php
public function getWelcomeMessage(): string
```

- Returns the configured welcome message or default: "مرحباً بك! كيف يمكنني مساعدتك اليوم؟"

### 4. New Form Request: UpdateConversationNameRequest

```php
class UpdateConversationNameRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:1', 'max:100'],
        ];
    }
}
```

### 5. Modified Form Request: N8nReplyRequest

Extended validation rules:

```php
public function rules(): array
{
    return [
        'conversation_id' => ['required', 'integer'],
        'body' => ['required'],
        'message_type' => ['sometimes', 'string', 'in:text,interactive'],
        // Conditional rules for interactive messages
        'body.type' => ['required_if:message_type,interactive', 'in:button,list,quick_reply'],
        'body.text' => ['required_if:message_type,interactive', 'string'],
        'body.buttons' => ['required_if:body.type,button', 'array', 'min:1', 'max:3'],
        'body.buttons.*.id' => ['required_with:body.buttons', 'string'],
        'body.buttons.*.title' => ['required_with:body.buttons', 'string'],
        'body.sections' => ['required_if:body.type,list', 'array', 'min:1'],
        'body.sections.*.title' => ['required_with:body.sections', 'string'],
        'body.sections.*.rows' => ['required_with:body.sections', 'array', 'min:1'],
        'body.button_text' => ['required_if:body.type,list', 'string'],
        'body.options' => ['required_if:body.type,quick_reply', 'array', 'min:1', 'max:10'],
        'body.options.*.id' => ['required_with:body.options', 'string'],
        'body.options.*.title' => ['required_with:body.options', 'string'],
    ];
}
```

When `message_type` is "text" (or absent), `body` remains a plain string validated as before.

### 6. API Documentation File

- Location: `docs/n8n-api.md`
- Format: Markdown with endpoint sections, request/response examples, authentication details
- Maintained manually alongside code changes

## Data Models

### Conversation Model (Existing — No Schema Changes)

```
conversations
├── id (bigint, PK)
├── type (string: 'whatsapp' | 'in_app_chat')
├── subject (string, nullable)
├── office_id (bigint, FK → offices)
├── guest_name (string, nullable)  ← updated by name endpoint
├── guest_phone (string)
├── guest_email (string, nullable)
├── session_id (string, nullable)
├── status (string: 'open' | 'closed')
├── last_message_at (datetime)
├── created_at (datetime)
└── updated_at (datetime)
```

No migration needed. The `guest_name` field already exists and is fillable.

### Message Model (Existing — No Schema Changes)

```
messages
├── id (bigint, PK)
├── conversation_id (bigint, FK → conversations)
├── sender_type (string: 'guest' | 'bot' | 'agent')
├── sender_id (bigint, nullable, FK → users)
├── sender_name (string)
├── body (text)  ← stores plain text OR JSON string for interactive messages
├── is_read (boolean)
├── read_at (datetime, nullable)
├── created_at (datetime)
└── updated_at (datetime)
```

No migration needed. The `body` field (text type) can store JSON strings for interactive messages.

### N8nSetting Model (Extended — Migration Required)

```
n8n_settings
├── ... existing fields ...
├── welcome_message (text, nullable)  ← NEW: configurable welcome message
```

A migration adds the `welcome_message` column. Default value is handled in code: "مرحباً بك! كيف يمكنني مساعدتك اليوم؟"

### Request/Response Schemas

**PATCH /api/webhooks/n8n/conversations/{id}/name**

Request:

```json
{
    "name": "أحمد محمد"
}
```

Response (200):

```json
{
    "success": true,
    "data": {
        "id": 42,
        "guest_name": "أحمد محمد",
        "guest_phone": "+964770XXXXXXX"
    },
    "message": "تم تحديث اسم الضيف بنجاح"
}
```

**POST /api/webhooks/n8n/whatsapp/incoming** (Enhanced Response)

Response:

```json
{
    "success": true,
    "data": {
        "conversation_id": 42,
        "message_id": 156,
        "is_new_conversation": true,
        "welcome_message": "مرحباً بك! كيف يمكنني مساعدتك اليوم؟"
    },
    "message": "تم استقبال الرسالة بنجاح"
}
```

**POST /api/webhooks/n8n/reply** (Interactive Message Example)

Request (button type):

```json
{
    "conversation_id": 42,
    "message_type": "interactive",
    "body": {
        "type": "button",
        "text": "اختر نوع العقار المطلوب:",
        "buttons": [
            { "id": "apt", "title": "شقة" },
            { "id": "house", "title": "منزل" },
            { "id": "land", "title": "أرض" }
        ]
    }
}
```

Request (list type):

```json
{
    "conversation_id": 42,
    "message_type": "interactive",
    "body": {
        "type": "list",
        "text": "اختر المنطقة:",
        "button_text": "عرض المناطق",
        "sections": [
            {
                "title": "بغداد",
                "rows": [
                    { "id": "karkh", "title": "الكرخ" },
                    { "id": "rusafa", "title": "الرصافة" }
                ]
            }
        ]
    }
}
```

Request (quick_reply type):

```json
{
    "conversation_id": 42,
    "message_type": "interactive",
    "body": {
        "type": "quick_reply",
        "text": "هل تريد البحث عن عقارات أخرى؟",
        "options": [
            { "id": "yes", "title": "نعم" },
            { "id": "no", "title": "لا، شكراً" }
        ]
    }
}
```

## Correctness Properties

_A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees._

### Property 1: New conversation detection

_For any_ phone number and office ID combination, calling `handleIncomingWhatsapp` SHALL return `is_new_conversation = true` if and only if no prior open conversation exists for that phone/office pair. If a conversation already exists, it SHALL return `is_new_conversation = false`.

**Validates: Requirements 2.1, 2.4**

### Property 2: Name update round-trip

_For any_ valid name string (non-empty, ≤100 characters), sending a PATCH request to update a conversation's guest_name SHALL result in the conversation's `guest_name` field in the database matching the provided name exactly.

**Validates: Requirements 3.1**

### Property 3: Invalid name rejection

_For any_ string that is empty or exceeds 100 characters, the name update endpoint SHALL reject the request with a 422 status code and the conversation's guest_name SHALL remain unchanged.

**Validates: Requirements 3.3**

### Property 4: Text message storage preserves content

_For any_ valid text string sent to the reply endpoint with `message_type = "text"` (or no message_type), the stored Message `body` field SHALL equal the original input string exactly.

**Validates: Requirements 4.1**

### Property 5: Interactive message JSON round-trip

_For any_ valid interactive message structure (button, list, or quick_reply), storing it via the reply endpoint and then JSON-decoding the stored Message `body` field SHALL produce a structure equivalent to the original input.

**Validates: Requirements 4.2, 4.9**

### Property 6: Invalid message_type rejection

_For any_ string value that is not "text" or "interactive", sending it as the `message_type` field to the reply endpoint SHALL result in a 422 validation error.

**Validates: Requirements 4.3**

### Property 7: Button structure validation

_For any_ interactive message with `type = "button"`, the reply endpoint SHALL accept the request if and only if the body contains a non-empty `text` field and a `buttons` array with 1 to 3 objects each having non-empty `id` and `title` fields.

**Validates: Requirements 4.4**

### Property 8: List structure validation

_For any_ interactive message with `type = "list"`, the reply endpoint SHALL accept the request if and only if the body contains a non-empty `text` field, a non-empty `button_text` field, and a `sections` array with at least one section object containing a `title` and a non-empty `rows` array.

**Validates: Requirements 4.5**

### Property 9: Quick reply structure validation

_For any_ interactive message with `type = "quick_reply"`, the reply endpoint SHALL accept the request if and only if the body contains a non-empty `text` field and an `options` array with 1 to 10 objects each having non-empty `id` and `title` fields.

**Validates: Requirements 4.6**

## Error Handling

### Authentication Errors (401)

- Missing or invalid `X-N8N-API-Key` header → 401 with message "فشل المصادقة: مفتاح API غير صالح"
- Handled by existing `VerifyN8nApiKey` middleware (no changes needed)

### Not Found Errors (404)

- `PATCH /conversations/{id}/name` with non-existent ID → 404 with "المحادثة غير موجودة"
- Consistent with existing `reply` endpoint pattern

### Validation Errors (422)

- Invalid `name` field (empty or >100 chars) → 422 with field-level errors
- Invalid `message_type` value → 422 with allowed values listed
- Invalid interactive message structure → 422 with specific field-level errors indicating which required fields are missing
- Conversation is closed when attempting reply → 422 with "المحادثة مغلقة ولا يمكن إضافة رد"

### Rate Limiting (429)

- All endpoints inherit `throttle:n8n-webhook` → 429 when rate limit exceeded
- No changes to existing rate limiting configuration

### Server Errors (500)

- Database failures during name update or message storage → 500 with generic error
- Wrapped in try/catch with logging (consistent with existing ChatbotService pattern)

## Testing Strategy

### Property-Based Tests (PHPUnit + custom generators)

The project uses PHPUnit. Property-based tests will use a lightweight approach with randomized data generators within PHPUnit test methods, running each property test with 100+ iterations using data providers or loops.

**Library**: PHPUnit with `Faker` for random data generation and custom loop-based property testing (100 iterations minimum per property).

**Configuration**:

- Each property test runs minimum 100 iterations
- Each test is tagged with a comment referencing the design property
- Tag format: `Feature: n8n-whatsapp-enhancements, Property {number}: {property_text}`

**Properties to implement**:

1. New conversation detection (Property 1)
2. Name update round-trip (Property 2)
3. Invalid name rejection (Property 3)
4. Text message storage preserves content (Property 4)
5. Interactive message JSON round-trip (Property 5)
6. Invalid message_type rejection (Property 6)
7. Button structure validation (Property 7)
8. List structure validation (Property 8)
9. Quick reply structure validation (Property 9)

### Unit Tests (Example-Based)

- Welcome message default value when N8nSetting has no custom message
- Welcome message uses configured value from N8nSetting
- Response includes `is_new_conversation` field (structure check)
- Backward compatibility: request without `message_type` treated as "text"
- 404 response for non-existent conversation in name update
- Middleware protection on new endpoint (401 without API key)

### Integration Tests

- Full request lifecycle: whatsappIncoming → verify response includes welcome flags
- Full request lifecycle: PATCH name → verify database updated
- Full request lifecycle: reply with interactive message → verify stored correctly
- Rate limiting behavior on new endpoints

### Documentation Verification

- `docs/n8n-api.md` file exists at expected path
- File contains sections for all endpoints (can be a simple grep-based test)
