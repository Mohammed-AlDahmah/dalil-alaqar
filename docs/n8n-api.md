# n8n Webhook API Documentation

## Overview

This document describes all available webhook endpoints for the Dalil Al-Aqar (دليل العقار) real estate platform's n8n integration. These endpoints allow n8n workflows to interact with the platform's chatbot system, property listings, and office data.

**Base URL:** `/api/webhooks/n8n`

**Rate Limiting:** All endpoints are rate-limited via the `throttle:n8n-webhook` middleware.

---

## Authentication

All endpoints require the `X-N8N-API-Key` header for authentication.

### Header Format

```
X-N8N-API-Key: <your-api-key>
```

The API key is configured in the platform's admin panel under n8n Settings. The key is stored encrypted and validated using a timing-safe comparison (`hash_equals`).

### Authentication Failure Response

If the API key is missing or invalid, the endpoint returns:

```http
HTTP/1.1 401 Unauthorized
Content-Type: application/json
```

```json
{
    "success": false,
    "message": "فشل المصادقة: مفتاح API غير صالح"
}
```

---

## Response Format

All endpoints return a consistent JSON response structure.

### Success Response

```json
{
    "success": true,
    "message": "وصف العملية",
    "data": { ... }
}
```

### Error Response

```json
{
    "success": false,
    "message": "وصف الخطأ",
    "errors": { ... }
}
```

### Paginated Response

```json
{
    "success": true,
    "message": "وصف العملية",
    "data": [ ... ],
    "meta": {
        "current_page": 1,
        "last_page": 5,
        "per_page": 20,
        "total": 100
    }
}
```

---

## Endpoints

### 1. POST /whatsapp/incoming

Receives an incoming WhatsApp message from n8n and creates or continues a conversation.

**Full URL:** `POST /api/webhooks/n8n/whatsapp/incoming`

#### Request Parameters

| Parameter     | Type    | Required | Description                                         |
| ------------- | ------- | -------- | --------------------------------------------------- |
| `from`        | string  | Yes      | Sender phone number (format: `+?[0-9]{7,15}`)       |
| `sender_name` | string  | Yes      | Sender display name (1–255 characters)              |
| `body`        | string  | Yes      | Message text content (1–4096 characters)            |
| `office_id`   | integer | Yes      | ID of the office receiving the message (must exist) |

#### Example Request

```http
POST /api/webhooks/n8n/whatsapp/incoming HTTP/1.1
Content-Type: application/json
X-N8N-API-Key: your-api-key-here

{
    "from": "+9647701234567",
    "sender_name": "أحمد محمد",
    "body": "مرحباً، أبحث عن شقة للإيجار في بغداد",
    "office_id": 1
}
```

#### Example Response (New Conversation)

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
    "success": true,
    "message": "تم استقبال الرسالة بنجاح",
    "data": {
        "conversation_id": 42,
        "message_id": 156,
        "is_new_conversation": true,
        "welcome_message": "مرحباً بك! كيف يمكنني مساعدتك اليوم؟"
    }
}
```

#### Example Response (Existing Conversation)

```json
{
    "success": true,
    "message": "تم استقبال الرسالة بنجاح",
    "data": {
        "conversation_id": 42,
        "message_id": 157,
        "is_new_conversation": false,
        "welcome_message": null
    }
}
```

#### Response Fields

| Field                 | Type         | Description                                                     |
| --------------------- | ------------ | --------------------------------------------------------------- |
| `conversation_id`     | integer      | ID of the conversation (new or existing)                        |
| `message_id`          | integer      | ID of the stored message                                        |
| `is_new_conversation` | boolean      | `true` if this is the first message in a new conversation       |
| `welcome_message`     | string\|null | Welcome message text when conversation is new, `null` otherwise |

#### Validation Errors (422)

```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "from": ["رقم المرسل مطلوب"],
        "sender_name": ["اسم المرسل مطلوب"],
        "body": ["نص الرسالة مطلوب"],
        "office_id": ["المكتب المحدد غير موجود"]
    }
}
```

---

### 2. POST /reply

Sends a bot reply to an existing conversation. Supports both plain text and interactive WhatsApp message formats.

**Full URL:** `POST /api/webhooks/n8n/reply`

#### Request Parameters

| Parameter         | Type           | Required | Description                                               |
| ----------------- | -------------- | -------- | --------------------------------------------------------- |
| `conversation_id` | integer        | Yes      | ID of the target conversation                             |
| `message_type`    | string         | No       | Message format: `"text"` (default) or `"interactive"`     |
| `body`            | string\|object | Yes      | Message content (string for text, object for interactive) |

#### Text Message Example

```http
POST /api/webhooks/n8n/reply HTTP/1.1
Content-Type: application/json
X-N8N-API-Key: your-api-key-here

{
    "conversation_id": 42,
    "body": "مرحباً! نعم لدينا شقق متاحة للإيجار في بغداد. هل تريد أن أعرض لك الخيارات المتاحة؟"
}
```

#### Text Message Response

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
    "success": true,
    "message": "تم تخزين الرد بنجاح",
    "data": {
        "message_id": 158
    }
}
```

#### Interactive Message — Button Type

Displays up to 3 clickable buttons to the user.

```http
POST /api/webhooks/n8n/reply HTTP/1.1
Content-Type: application/json
X-N8N-API-Key: your-api-key-here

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

**Button Schema:**

| Field                  | Type   | Required | Description                          |
| ---------------------- | ------ | -------- | ------------------------------------ |
| `body.type`            | string | Yes      | Must be `"button"`                   |
| `body.text`            | string | Yes      | Message text displayed above buttons |
| `body.buttons`         | array  | Yes      | Array of 1–3 button objects          |
| `body.buttons[].id`    | string | Yes      | Unique button identifier             |
| `body.buttons[].title` | string | Yes      | Button display text                  |

#### Interactive Message — List Type

Displays a list menu with sections and selectable rows.

```http
POST /api/webhooks/n8n/reply HTTP/1.1
Content-Type: application/json
X-N8N-API-Key: your-api-key-here

{
    "conversation_id": 42,
    "message_type": "interactive",
    "body": {
        "type": "list",
        "text": "اختر المنطقة التي تبحث فيها:",
        "button_text": "عرض المناطق",
        "sections": [
            {
                "title": "بغداد",
                "rows": [
                    { "id": "karkh", "title": "الكرخ", "description": "غرب بغداد" },
                    { "id": "rusafa", "title": "الرصافة", "description": "شرق بغداد" }
                ]
            },
            {
                "title": "البصرة",
                "rows": [
                    { "id": "basra_center", "title": "مركز البصرة" },
                    { "id": "zubair", "title": "الزبير" }
                ]
            }
        ]
    }
}
```

**List Schema:**

| Field                                | Type   | Required | Description                            |
| ------------------------------------ | ------ | -------- | -------------------------------------- |
| `body.type`                          | string | Yes      | Must be `"list"`                       |
| `body.text`                          | string | Yes      | Message text displayed above the list  |
| `body.button_text`                   | string | Yes      | Text on the button that opens the list |
| `body.sections`                      | array  | Yes      | Array of section objects (min: 1)      |
| `body.sections[].title`              | string | Yes      | Section header text                    |
| `body.sections[].rows`               | array  | Yes      | Array of row objects (min: 1)          |
| `body.sections[].rows[].id`          | string | No       | Row identifier                         |
| `body.sections[].rows[].title`       | string | No       | Row display text                       |
| `body.sections[].rows[].description` | string | No       | Optional row description               |

#### Interactive Message — Quick Reply Type

Displays quick reply options (up to 10) for the user to select.

```http
POST /api/webhooks/n8n/reply HTTP/1.1
Content-Type: application/json
X-N8N-API-Key: your-api-key-here

{
    "conversation_id": 42,
    "message_type": "interactive",
    "body": {
        "type": "quick_reply",
        "text": "هل تريد البحث عن عقارات أخرى؟",
        "options": [
            { "id": "yes", "title": "نعم، أريد البحث" },
            { "id": "no", "title": "لا، شكراً" },
            { "id": "contact", "title": "تواصل مع المكتب" }
        ]
    }
}
```

**Quick Reply Schema:**

| Field                  | Type   | Required | Description                          |
| ---------------------- | ------ | -------- | ------------------------------------ |
| `body.type`            | string | Yes      | Must be `"quick_reply"`              |
| `body.text`            | string | Yes      | Message text displayed above options |
| `body.options`         | array  | Yes      | Array of 1–10 option objects         |
| `body.options[].id`    | string | Yes      | Unique option identifier             |
| `body.options[].title` | string | Yes      | Option display text                  |

#### Reply Error Responses

**Conversation not found (404):**

```json
{
    "success": false,
    "message": "المحادثة غير موجودة"
}
```

**Conversation closed (422):**

```json
{
    "success": false,
    "message": "المحادثة مغلقة ولا يمكن إضافة رد"
}
```

**Validation error (422):**

```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "body.type": ["نوع الرسالة التفاعلية مطلوب"],
        "body.buttons": ["الأزرار مطلوبة لرسائل الأزرار التفاعلية"]
    }
}
```

---

### 3. POST /in-app/incoming

Receives an incoming in-app chat message from n8n and stores it as a bot reply in an existing conversation.

**Full URL:** `POST /api/webhooks/n8n/in-app/incoming`

#### Request Parameters

| Parameter         | Type    | Required | Description                                     |
| ----------------- | ------- | -------- | ----------------------------------------------- |
| `conversation_id` | integer | Yes      | ID of the conversation (must exist in database) |
| `body`            | string  | Yes      | Message text content (1–5000 characters)        |

#### Example Request

```http
POST /api/webhooks/n8n/in-app/incoming HTTP/1.1
Content-Type: application/json
X-N8N-API-Key: your-api-key-here

{
    "conversation_id": 15,
    "body": "شكراً لتواصلك معنا! سيتم الرد عليك قريباً."
}
```

#### Example Response

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
    "success": true,
    "message": "تم تخزين الرد بنجاح",
    "data": {
        "message_id": 203
    }
}
```

#### Validation Errors (422)

```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "conversation_id": ["المحادثة المحددة غير موجودة"],
        "body": ["نص الرسالة مطلوب"]
    }
}
```

---

### 4. GET /properties

Retrieves a paginated list of available and published properties with optional filtering.

**Full URL:** `GET /api/webhooks/n8n/properties`

#### Filter Parameters

All filter parameters are optional query string parameters.

| Parameter          | Type    | Description                                      |
| ------------------ | ------- | ------------------------------------------------ |
| `property_type_id` | integer | Filter by property type (e.g., apartment, house) |
| `offer_type_id`    | integer | Filter by offer type (e.g., sale, rent)          |
| `governorate_id`   | integer | Filter by governorate (محافظة)                   |
| `district_id`      | integer | Filter by district (قضاء)                        |
| `area_id`          | integer | Filter by area (منطقة)                           |
| `min_price`        | numeric | Minimum price filter                             |
| `max_price`        | numeric | Maximum price filter                             |

#### Example Request

```http
GET /api/webhooks/n8n/properties?governorate_id=1&offer_type_id=2&min_price=50000000&max_price=150000000 HTTP/1.1
X-N8N-API-Key: your-api-key-here
```

#### Example Response

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
    "success": true,
    "message": "تم جلب العقارات بنجاح",
    "data": [
        {
            "id": 101,
            "title": "شقة للإيجار في الكرخ",
            "description": "شقة مفروشة 2 غرف نوم، صالة، مطبخ",
            "price": 75000000,
            "area_size": 120,
            "rooms": 2,
            "bathrooms": 1,
            "floor": 3,
            "property_type": {
                "id": 1,
                "name": "شقة"
            },
            "offer_type": {
                "id": 2,
                "name": "إيجار"
            },
            "area": {
                "id": 5,
                "name": "حي الجامعة",
                "district": {
                    "id": 2,
                    "name": "الكرخ",
                    "governorate": {
                        "id": 1,
                        "name": "بغداد"
                    }
                }
            },
            "currency": {
                "id": 1,
                "name": "دينار عراقي",
                "symbol": "د.ع"
            },
            "primary_image": {
                "id": 45,
                "url": "https://example.com/storage/properties/101/main.jpg"
            },
            "office": {
                "id": 1,
                "name": "مكتب النور العقاري"
            }
        }
    ],
    "meta": {
        "current_page": 1,
        "last_page": 3,
        "per_page": 20,
        "total": 45
    }
}
```

---

### 5. GET /properties/{id}

Retrieves detailed information about a specific property including all images.

**Full URL:** `GET /api/webhooks/n8n/properties/{id}`

#### URL Parameters

| Parameter | Type    | Required | Description |
| --------- | ------- | -------- | ----------- |
| `id`      | integer | Yes      | Property ID |

#### Example Request

```http
GET /api/webhooks/n8n/properties/101 HTTP/1.1
X-N8N-API-Key: your-api-key-here
```

#### Example Response

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
    "success": true,
    "message": "تم جلب تفاصيل العقار بنجاح",
    "data": {
        "id": 101,
        "title": "شقة للإيجار في الكرخ",
        "description": "شقة مفروشة 2 غرف نوم، صالة، مطبخ، حمام. موقع ممتاز قرب الجامعة.",
        "price": 75000000,
        "area_size": 120,
        "rooms": 2,
        "bathrooms": 1,
        "floor": 3,
        "property_type": {
            "id": 1,
            "name": "شقة"
        },
        "offer_type": {
            "id": 2,
            "name": "إيجار"
        },
        "area": {
            "id": 5,
            "name": "حي الجامعة",
            "district": {
                "id": 2,
                "name": "الكرخ",
                "governorate": {
                    "id": 1,
                    "name": "بغداد"
                }
            }
        },
        "currency": {
            "id": 1,
            "name": "دينار عراقي",
            "symbol": "د.ع"
        },
        "images": [
            {
                "id": 45,
                "url": "https://example.com/storage/properties/101/main.jpg",
                "is_primary": true,
                "order": 1
            },
            {
                "id": 46,
                "url": "https://example.com/storage/properties/101/room1.jpg",
                "is_primary": false,
                "order": 2
            }
        ],
        "office": {
            "id": 1,
            "name": "مكتب النور العقاري"
        }
    }
}
```

#### Error Response (404)

```json
{
    "success": false,
    "message": "العقار غير موجود"
}
```

---

### 6. GET /offices/{id}

Retrieves information about a specific real estate office.

**Full URL:** `GET /api/webhooks/n8n/offices/{id}`

#### URL Parameters

| Parameter | Type    | Required | Description |
| --------- | ------- | -------- | ----------- |
| `id`      | integer | Yes      | Office ID   |

#### Example Request

```http
GET /api/webhooks/n8n/offices/1 HTTP/1.1
X-N8N-API-Key: your-api-key-here
```

#### Example Response

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
    "success": true,
    "message": "تم جلب معلومات المكتب بنجاح",
    "data": {
        "id": 1,
        "name": "مكتب النور العقاري",
        "phone": "+9647701234567",
        "whatsapp": "+9647701234567",
        "address": "بغداد، الكرخ، شارع الأميرات",
        "location": {
            "latitude": 33.3152,
            "longitude": 44.3661
        },
        "rating": 4.5
    }
}
```

#### Error Response (404)

```json
{
    "success": false,
    "message": "المكتب غير موجود"
}
```

---

### 7. PATCH /conversations/{id}/name

Updates the guest name on an existing conversation. Used in the name collection flow after the chatbot asks for and receives the user's name.

**Full URL:** `PATCH /api/webhooks/n8n/conversations/{id}/name`

#### URL Parameters

| Parameter | Type    | Required | Description     |
| --------- | ------- | -------- | --------------- |
| `id`      | integer | Yes      | Conversation ID |

#### Request Parameters

| Parameter | Type   | Required | Description                              |
| --------- | ------ | -------- | ---------------------------------------- |
| `name`    | string | Yes      | Guest name (1–100 characters, non-empty) |

#### Example Request

```http
PATCH /api/webhooks/n8n/conversations/42/name HTTP/1.1
Content-Type: application/json
X-N8N-API-Key: your-api-key-here

{
    "name": "أحمد محمد علي"
}
```

#### Example Response (200)

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
    "success": true,
    "message": "تم تحديث اسم الضيف بنجاح",
    "data": {
        "id": 42,
        "guest_name": "أحمد محمد علي",
        "guest_phone": "+9647701234567"
    }
}
```

#### Error Response — Conversation Not Found (404)

```json
{
    "success": false,
    "message": "المحادثة غير موجودة"
}
```

#### Validation Error (422)

```json
{
    "success": false,
    "message": "The given data was invalid.",
    "errors": {
        "name": ["اسم الضيف مطلوب"]
    }
}
```

---

## Error Codes Summary

| HTTP Code | Meaning           | Common Causes                                         |
| --------- | ----------------- | ----------------------------------------------------- |
| 200       | Success           | Request processed successfully                        |
| 401       | Unauthorized      | Missing or invalid `X-N8N-API-Key` header             |
| 404       | Not Found         | Resource (conversation, property, office) not found   |
| 422       | Validation Error  | Invalid request parameters or business rule violation |
| 429       | Too Many Requests | Rate limit exceeded                                   |
| 500       | Server Error      | Internal server error                                 |

---

## n8n Workflow Tips

### Handling New Conversations

When `is_new_conversation` is `true` in the `/whatsapp/incoming` response, the workflow should:

1. Send the `welcome_message` text back to the user via WhatsApp
2. Optionally start the name collection flow by asking for the user's name
3. Store the collected name using `PATCH /conversations/{id}/name`

### Using Interactive Messages

Interactive messages provide a richer user experience. Use them for:

- **Buttons** — Best for 2–3 clear choices (e.g., property type selection)
- **Lists** — Best for longer menus with categories (e.g., area selection)
- **Quick Replies** — Best for yes/no or simple option selections

### Property Search Flow

A typical property search workflow:

1. Receive user message via `/whatsapp/incoming`
2. Parse intent (search, details, etc.)
3. Query `/properties` with appropriate filters
4. Format results and send back via `/reply` (use interactive messages for selections)
5. If user selects a property, fetch details via `/properties/{id}`
6. Send property details back via `/reply`
