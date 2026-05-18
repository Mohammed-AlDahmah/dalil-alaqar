# وثيقة التصميم التقني - تكامل n8n مع نظام الشات بوت

## Overview

يصف هذا المستند التصميم التقني لتكامل منصة n8n مع تطبيق دليل العقار لتشغيل نظام شات بوت ذكي. يعمل n8n كمحرك خارجي لمنطق الشات بوت، بينما يوفر Laravel واجهات Webhook لاستقبال وتخزين الرسائل، وواجهات API لتزويد n8n ببيانات العقارات.

### المكونات الرئيسية

- **Webhook Controller**: استقبال الرسائل من n8n (واتساب + شات داخلي)
- **ChatbotService**: معالجة وتخزين الرسائل وإدارة المحادثات
- **N8nSettingsService**: إدارة إعدادات الاتصال والتشفير
- **VerifyN8nApiKey Middleware**: التحقق من مصادقة طلبات n8n
- **Chat Widget (Vue.js)**: واجهة المحادثة الداخلية للزوار
- **Admin Settings Page**: صفحة إعدادات n8n في لوحة الإدارة

### قرارات التصميم الرئيسية

| القرار              | الخيار المختار             | المبرر                                                               |
| ------------------- | -------------------------- | -------------------------------------------------------------------- |
| آلية التوصيل الفوري | Short Polling (كل 3 ثوانٍ) | بساطة التنفيذ، لا يحتاج بنية WebSocket، مناسب لحجم الاستخدام المتوقع |
| تخزين الإعدادات     | جدول `n8n_settings` مخصص   | فصل واضح عن الإعدادات العامة، سهولة التشفير                          |
| مصادقة Webhook      | API Key في ترويسة مخصصة    | متوافق مع n8n، بسيط وآمن                                             |
| نوع المحادثة        | توسيع enum الحالي          | الحفاظ على التوافق مع النظام الحالي                                  |

---

## Architecture

### مخطط المكونات العام

```
┌─────────────────────────────────────────────────────────────────┐
│                        n8n Platform (External)                    │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────────────┐   │
│  │ WhatsApp Bot │  │ In-App Bot   │  │ Property Lookup Flow │   │
│  └──────┬───────┘  └──────┬───────┘  └──────────┬───────────┘   │
└─────────┼─────────────────┼──────────────────────┼───────────────┘
          │ HTTP POST       │ HTTP POST            │ HTTP GET
          │ (replies)       │ (replies)            │ (data)
          ▼                 ▼                      ▼
┌─────────────────────────────────────────────────────────────────┐
│                    Laravel Application                            │
│                                                                   │
│  ┌─────────────────────────────────────────────────────────┐     │
│  │              VerifyN8nApiKey Middleware                   │     │
│  │              + throttle:n8n-webhook (60/min)              │     │
│  └─────────────────────────┬───────────────────────────────┘     │
│                             │                                     │
│  ┌──────────────────────────▼──────────────────────────────┐     │
│  │              N8nWebhookController                         │     │
│  │  POST /api/webhooks/n8n/whatsapp/incoming                │     │
│  │  POST /api/webhooks/n8n/reply                            │     │
│  │  POST /api/webhooks/n8n/in-app/incoming                  │     │
│  │  GET  /api/webhooks/n8n/properties                       │     │
│  │  GET  /api/webhooks/n8n/properties/{id}                  │     │
│  │  GET  /api/webhooks/n8n/offices/{id}                     │     │
│  └──────────────┬───────────────────────────────────────────┘     │
│                 │                                                  │
│  ┌──────────────▼───────────┐  ┌────────────────────────────┐    │
│  │     ChatbotService       │  │    N8nSettingsService       │    │
│  │  - createConversation()  │  │  - getSettings()           │    │
│  │  - addMessage()          │  │  - saveSettings()          │    │
│  │  - forwardToN8n()        │  │  - testConnection()        │    │
│  │  - storeReply()          │  │  - getDecryptedApiKey()    │    │
│  └──────────────┬───────────┘  └────────────────────────────┘    │
│                 │                                                  │
│  ┌──────────────▼───────────────────────────────────────────┐    │
│  │                    Database (MySQL)                        │    │
│  │  conversations (extended enum) | messages | n8n_settings  │    │
│  └───────────────────────────────────────────────────────────┘    │
└───────────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────────┐
│                    Frontend (Vue.js + Inertia)                    │
│                                                                   │
│  ┌─────────────────────┐  ┌──────────────────────────────────┐  │
│  │  Admin Settings Page │  │  ChatWidget.vue (Public Pages)   │  │
│  │  (N8nSettings.vue)   │  │  - FloatingIcon                 │  │
│  │  - Webhook URLs      │  │  - ChatWindow                   │  │
│  │  - API Key           │  │  - MessageList                  │  │
│  │  - Test Connection   │  │  - InputForm                    │  │
│  └─────────────────────┘  └──────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

### تدفق البيانات - رسالة واتساب واردة

```
WhatsApp User ──► n8n (WhatsApp Trigger)
                       │
                       ▼
              n8n processes message
                       │
                       ▼
              n8n calls POST /api/webhooks/n8n/whatsapp/incoming
                       │
                       ▼
              VerifyN8nApiKey Middleware ──► 401 if invalid
                       │
                       ▼
              N8nWebhookController::whatsappIncoming()
                       │
                       ▼
              ChatbotService::handleIncomingWhatsapp()
                       │
                  ┌────┴────┐
                  │         │
            No open conv  Has open conv
                  │         │
                  ▼         ▼
            Create new   Add message
            conversation  to existing
                  │         │
                  └────┬────┘
                       │
                       ▼
              Return {conversation_id, message_id}
                       │
                       ▼
              n8n continues workflow (generates reply)
                       │
                       ▼
              n8n calls POST /api/webhooks/n8n/reply
                       │
                       ▼
              ChatbotService::storeReply()
                       │
                       ▼
              n8n sends reply to WhatsApp user
```

### تدفق البيانات - شات داخلي

```
Visitor opens Chat Widget
         │
         ▼
  Enter name + phone ──► Validate
         │
         ▼
  POST /api/chatbot/send-message
         │
         ▼
  ChatbotService::handleInAppMessage()
         │
    ┌────┴────┐
    │         │
  New session  Existing session
    │         │
    ▼         ▼
  Create      Add message
  conversation to existing
    │         │
    └────┬────┘
         │
         ▼
  Forward to n8n (HTTP POST to in-app webhook URL)
         │
         ▼
  n8n processes and calls POST /api/webhooks/n8n/in-app/incoming
         │
         ▼
  ChatbotService::storeInAppReply()
         │
         ▼
  Chat Widget polls GET /api/chatbot/messages/{conversation_id}
         │
         ▼
  Display new messages to visitor
```

---

## Components and Interfaces

### 1. N8nWebhookController

**المسار**: `app/Http/Controllers/Api/N8nWebhookController.php`

```php
class N8nWebhookController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ChatbotService $chatbotService,
        protected N8nSettingsService $settingsService
    ) {}

    // POST /api/webhooks/n8n/whatsapp/incoming
    public function whatsappIncoming(WhatsappIncomingRequest $request): JsonResponse

    // POST /api/webhooks/n8n/reply
    public function reply(N8nReplyRequest $request): JsonResponse

    // POST /api/webhooks/n8n/in-app/incoming
    public function inAppIncoming(InAppIncomingRequest $request): JsonResponse

    // GET /api/webhooks/n8n/properties
    public function properties(Request $request): JsonResponse

    // GET /api/webhooks/n8n/properties/{id}
    public function showProperty(int $id): JsonResponse

    // GET /api/webhooks/n8n/offices/{id}
    public function showOffice(int $id): JsonResponse
}
```

### 2. ChatbotController (للشات الداخلي - واجهة الزائر)

**المسار**: `app/Http/Controllers/Api/ChatbotController.php`

```php
class ChatbotController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ChatbotService $chatbotService
    ) {}

    // POST /api/chatbot/send-message
    public function sendMessage(SendChatMessageRequest $request): JsonResponse

    // GET /api/chatbot/messages/{conversationId}
    public function getMessages(int $conversationId, Request $request): JsonResponse

    // GET /api/chatbot/status
    public function status(): JsonResponse
}
```

### 3. ChatbotService

**المسار**: `app/Services/ChatbotService.php`

```php
class ChatbotService
{
    public function __construct(
        protected ConversationRepositoryInterface $conversationRepository,
        protected N8nSettingsService $settingsService
    ) {}

    public function handleIncomingWhatsapp(array $data): array
    public function handleInAppMessage(array $data): array
    public function storeReply(int $conversationId, string $body): Message
    public function storeInAppReply(int $conversationId, string $body): Message
    public function forwardToN8n(int $conversationId, array $messageData, string $webhookType): bool
    public function findOpenConversation(string $phone, int $officeId, string $type): ?Conversation
    public function createConversation(array $data): Conversation
}
```

### 4. N8nSettingsService

**المسار**: `app/Services/N8nSettingsService.php`

```php
class N8nSettingsService
{
    public function getSettings(): ?N8nSetting
    public function saveSettings(array $data): N8nSetting
    public function testConnection(string $webhookUrl): array
    public function getDecryptedApiKey(): ?string
    public function isEnabled(): bool
    public function getWhatsappWebhookUrl(): ?string
    public function getInAppWebhookUrl(): ?string
}
```

### 5. VerifyN8nApiKey Middleware

**المسار**: `app/Http/Middleware/VerifyN8nApiKey.php`

```php
class VerifyN8nApiKey
{
    public function __construct(protected N8nSettingsService $settingsService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-N8N-API-Key');

        if (!$apiKey || !hash_equals($this->settingsService->getDecryptedApiKey() ?? '', $apiKey)) {
            Log::warning('Unauthorized n8n webhook access attempt', [
                'ip' => $request->ip(),
                'path' => $request->path(),
                'timestamp' => now()->toISOString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'فشل المصادقة: مفتاح API غير صالح',
            ], 401);
        }

        Log::info('n8n webhook request processed', [
            'ip' => $request->ip(),
            'path' => $request->path(),
        ]);

        return $next($request);
    }
}
```

### 6. Form Requests

```php
// WhatsappIncomingRequest
class WhatsappIncomingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'from' => 'required|string|regex:/^\+?[0-9]{7,15}$/',
            'sender_name' => 'required|string|min:1|max:255',
            'body' => 'required|string|min:1|max:4096',
            'office_id' => 'required|integer|exists:offices,id',
        ];
    }
}

// N8nReplyRequest
class N8nReplyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'conversation_id' => 'required|integer',
            'body' => 'required|string|min:1|max:5000',
        ];
    }
}

// InAppIncomingRequest
class InAppIncomingRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'conversation_id' => 'required|integer|exists:conversations,id',
            'body' => 'required|string|min:1|max:5000',
        ];
    }
}

// SendChatMessageRequest
class SendChatMessageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'session_id' => 'required|string|max:64',
            'guest_name' => 'required|string|min:2|max:50',
            'guest_phone' => 'required|string|regex:/^\+?[0-9]{7,15}$/',
            'body' => 'required|string|min:1|max:2000',
            'office_id' => 'nullable|integer|exists:offices,id',
        ];
    }
}
```

### 7. مسارات API (Routes)

```php
// routes/api.php - إضافة مسارات n8n Webhook
Route::prefix('webhooks/n8n')->middleware(['throttle:n8n-webhook', 'verify.n8n.api.key'])->group(function () {
    Route::post('/whatsapp/incoming', [N8nWebhookController::class, 'whatsappIncoming']);
    Route::post('/reply', [N8nWebhookController::class, 'reply']);
    Route::post('/in-app/incoming', [N8nWebhookController::class, 'inAppIncoming']);
    Route::get('/properties', [N8nWebhookController::class, 'properties']);
    Route::get('/properties/{id}', [N8nWebhookController::class, 'showProperty']);
    Route::get('/offices/{id}', [N8nWebhookController::class, 'showOffice']);
});

// مسارات الشات الداخلي (بدون مصادقة - للزوار)
Route::prefix('chatbot')->middleware('throttle:chatbot')->group(function () {
    Route::post('/send-message', [ChatbotController::class, 'sendMessage']);
    Route::get('/messages/{conversationId}', [ChatbotController::class, 'getMessages']);
    Route::get('/status', [ChatbotController::class, 'status']);
});
```

---

## Data Models

### 1. جدول `n8n_settings`

```sql
CREATE TABLE n8n_settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    whatsapp_webhook_url VARCHAR(2048) NULL,
    in_app_webhook_url VARCHAR(2048) NULL,
    api_key TEXT NULL COMMENT 'Encrypted using Laravel encrypt()',
    is_enabled BOOLEAN DEFAULT FALSE,
    last_tested_at TIMESTAMP NULL,
    last_test_status ENUM('success', 'failed') NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);
```

### 2. تعديل جدول `conversations`

```sql
-- Migration: تعديل حقل type لإضافة الأنواع الجديدة
ALTER TABLE conversations
    MODIFY COLUMN type ENUM('guest_office', 'office_admin', 'whatsapp', 'in_app_chat')
    DEFAULT 'guest_office';

-- إضافة حقل session_id للشات الداخلي
ALTER TABLE conversations
    ADD COLUMN session_id VARCHAR(64) NULL AFTER guest_email;

-- إضافة فهرس للبحث بالهاتف والمكتب والنوع
ALTER TABLE conversations
    ADD INDEX idx_guest_phone_office_type (guest_phone, office_id, type, status);

-- إضافة فهرس للبحث بمعرف الجلسة
ALTER TABLE conversations
    ADD INDEX idx_session_id (session_id);
```

### 3. نموذج N8nSetting

**المسار**: `app/Models/N8nSetting.php`

```php
class N8nSetting extends Model
{
    protected $fillable = [
        'whatsapp_webhook_url',
        'in_app_webhook_url',
        'api_key',
        'is_enabled',
        'last_tested_at',
        'last_test_status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'api_key' => 'encrypted',
            'last_tested_at' => 'datetime',
        ];
    }
}
```

### 4. تعديل نموذج Conversation

```php
// إضافة إلى $fillable
'session_id',

// إضافة scope جديد
public function scopeWhatsapp($q) { return $q->where('type', 'whatsapp'); }
public function scopeInAppChat($q) { return $q->where('type', 'in_app_chat'); }
public function scopeChatbot($q) { return $q->whereIn('type', ['whatsapp', 'in_app_chat']); }
public function scopeByPhone($q, $phone, $officeId) {
    return $q->where('guest_phone', $phone)->where('office_id', $officeId);
}
```

### 5. مخطط العلاقات (ERD)

```
┌──────────────────┐       ┌──────────────────┐       ┌──────────────┐
│   n8n_settings   │       │  conversations   │       │   messages   │
├──────────────────┤       ├──────────────────┤       ├──────────────┤
│ id               │       │ id               │◄──────│ conversation_id│
│ whatsapp_webhook │       │ type (enum+)     │       │ sender_type  │
│ in_app_webhook   │       │ subject          │       │ sender_id    │
│ api_key (enc)    │       │ office_id ───────┼──┐    │ sender_name  │
│ is_enabled       │       │ guest_name       │  │    │ body         │
│ last_tested_at   │       │ guest_phone      │  │    │ is_read      │
│ last_test_status │       │ guest_email      │  │    │ read_at      │
│ created_by       │       │ session_id (new) │  │    │ created_at   │
│ updated_by       │       │ status           │  │    │ updated_at   │
│ created_at       │       │ last_message_at  │  │    └──────────────┘
│ updated_at       │       │ created_by       │  │
└──────────────────┘       │ updated_by       │  │    ┌──────────────┐
                           │ created_at       │  └───►│   offices    │
                           │ updated_at       │       ├──────────────┤
                           │ deleted_at       │       │ id           │
                           └──────────────────┘       │ name         │
                                                      │ phone        │
                                                      │ whatsapp_num │
                                                      │ ...          │
                                                      └──────────────┘
```

---

## Correctness Properties

_الخاصية (Property) هي سلوك أو صفة يجب أن تكون صحيحة عبر جميع عمليات التنفيذ الصالحة للنظام — بمعنى آخر، هي تصريح رسمي حول ما يجب أن يفعله النظام. تعمل الخصائص كجسر بين المواصفات المقروءة بشرياً وضمانات الصحة القابلة للتحقق آلياً._

### Property 1: التحقق من صحة إعدادات n8n

_For any_ عنوان URL وأي مفتاح API، يجب أن يقبل Settings_Service فقط العناوين التي تبدأ بـ `https://` وتتبع تنسيق URL صالح، ويجب أن يرفض أي مفتاح API بطول أقل من 20 حرفاً.

**Validates: Requirements 1.2**

### Property 2: تشفير مفتاح API ذهاباً وإياباً (Round-Trip)

_For any_ مفتاح API صالح (بطول 20-128 حرفاً)، عند حفظه عبر Settings_Service ثم استرجاعه، يجب أن تكون القيمة المسترجعة مطابقة للقيمة الأصلية، بينما القيمة المخزنة في قاعدة البيانات يجب أن تكون مختلفة عن النص الأصلي (مشفرة).

**Validates: Requirements 1.3**

### Property 3: مصادقة مفتاح API عبر Middleware

_For any_ طلب HTTP وارد إلى مسارات `/api/webhooks/n8n/*`، يجب أن يُقبل الطلب فقط إذا احتوت ترويسة `X-N8N-API-Key` على قيمة مطابقة تماماً للمفتاح المخزن، وإلا يُرفض برمز 401.

**Validates: Requirements 2.4, 2.5, 3.2, 5.4, 5.6, 7.1, 7.2**

### Property 4: إنشاء محادثة جديدة بالنوع والبيانات الصحيحة

_For any_ رسالة واردة من مرسل ليس لديه محادثة مفتوحة، يجب أن يُنشئ النظام محادثة جديدة بالنوع الصحيح ('whatsapp' أو 'in_app_chat') مع تخزين اسم المرسل في `guest_name` ورقم هاتفه في `guest_phone` وربطها بالمكتب المحدد.

**Validates: Requirements 2.2, 4.6, 6.2, 6.3**

### Property 5: إضافة الرسائل إلى المحادثات المفتوحة الموجودة

_For any_ رسالة واردة من مرسل لديه محادثة مفتوحة لنفس المكتب ونفس النوع، يجب أن تُضاف الرسالة إلى المحادثة الموجودة (وليس إنشاء محادثة جديدة) ويُحدَّث حقل `last_message_at`.

**Validates: Requirements 2.3**

### Property 6: تخزين ردود البوت بالقيم الصحيحة

_For any_ رد صالح من n8n لمحادثة مفتوحة، يجب أن يُخزَّن كرسالة بقيمة `sender_type = 'bot'` و `sender_name = 'Chatbot'` ويُحدَّث حقل `last_message_at` في المحادثة.

**Validates: Requirements 3.3, 3.4**

### Property 7: فلترة العقارات - إرجاع المتاح والمنشور فقط

_For any_ طلب لقائمة العقارات مع أي مجموعة من الفلاتر الصالحة، يجب أن تحتوي النتائج فقط على عقارات بحالة `available` وقيمة `published_at` غير فارغة، ويجب أن تطابق جميع الفلاتر المطبقة.

**Validates: Requirements 5.1, 5.5**

### Property 8: هيكل الاستجابة الموحد

_For any_ طلب ناجح إلى واجهات n8n API، يجب أن تتبع الاستجابة الهيكل `{success: true, message, data}` مع إضافة حقل `meta` للنتائج المرقّمة يحتوي على `current_page` و `last_page` و `per_page` و `total`.

**Validates: Requirements 2.6, 5.8**

### Property 9: تمرير الرسائل إلى n8n بالحمولة الكاملة

_For any_ رسالة صالحة من الشات الداخلي، يجب أن يُخزنها النظام في قاعدة البيانات ثم يُرسل طلب HTTP POST إلى عنوان Webhook المحفوظ يحتوي على: `conversation_id` و `guest_name` و `guest_phone` و `body`.

**Validates: Requirements 8.1, 8.2**

### Property 10: رفض المدخلات غير الصالحة مع تفاصيل الأخطاء

_For any_ طلب وارد يحتوي على حقول إلزامية مفقودة أو قيم تتجاوز الحدود المسموحة، يجب أن يرد النظام برمز 422 مع قائمة بأسماء الحقول التي فشل التحقق منها وسبب الفشل لكل حقل.

**Validates: Requirements 2.7, 2.8, 3.7, 6.5**

### Property 11: منع إرسال الرسائل التي تتجاوز الحد الأقصى

_For any_ نص رسالة بطول يتجاوز 2000 حرف في الشات الداخلي، يجب أن يمنع Chat_Widget الإرسال ويعرض رسالة خطأ دون إرسال الطلب إلى الخادم.

**Validates: Requirements 8.7**

---

## Error Handling

### استراتيجية معالجة الأخطاء

| السيناريو                     | رمز HTTP | الإجراء                                  |
| ----------------------------- | -------- | ---------------------------------------- |
| مفتاح API مفقود أو غير صالح   | 401      | رفض + تسجيل warning                      |
| حقول إلزامية مفقودة           | 422      | إرجاع تفاصيل الأخطاء لكل حقل             |
| مكتب غير موجود (office_id)    | 422      | رسالة خطأ محددة                          |
| محادثة غير موجودة             | 404      | رسالة خطأ محددة                          |
| محادثة مغلقة (رد على مغلقة)   | 422      | رسالة خطأ محددة                          |
| تجاوز حد الطلبات (Rate Limit) | 429      | ترويسة Retry-After                       |
| فشل الاتصال بـ n8n            | -        | تسجيل خطأ + حفظ الرسالة + إبلاغ المستخدم |
| انتهاء مهلة n8n (30 ثانية)    | -        | تسجيل خطأ + رسالة "قيد المعالجة"         |
| خطأ داخلي في الخادم           | 500      | تسجيل خطأ + رسالة عامة                   |

### تسجيل الأحداث (Logging)

```php
// مستويات التسجيل
Log::info('n8n webhook request', [...]);      // طلبات ناجحة
Log::warning('Unauthorized access attempt', [...]); // محاولات غير مصرح بها
Log::error('Failed to forward to n8n', [...]);      // فشل الإرسال
Log::warning('n8n webhook URL not configured', [...]); // إعدادات مفقودة
```

### معالجة فشل الاتصال بـ n8n

```php
// في ChatbotService::forwardToN8n()
try {
    $response = Http::timeout(30)->post($webhookUrl, $payload);

    if ($response->failed()) {
        Log::error('n8n returned error', [
            'conversation_id' => $conversationId,
            'status' => $response->status(),
        ]);
        return false;
    }

    return true;
} catch (ConnectionException $e) {
    Log::error('Failed to connect to n8n', [
        'conversation_id' => $conversationId,
        'error' => $e->getMessage(),
    ]);
    return false;
} catch (RequestException $e) {
    Log::error('n8n request timeout', [
        'conversation_id' => $conversationId,
    ]);
    return false;
}
```

---

## Testing Strategy

### نهج الاختبار المزدوج

يعتمد هذا المشروع على نهج مزدوج للاختبار:

1. **اختبارات الوحدة (Unit Tests)**: للأمثلة المحددة وحالات الحدود والأخطاء
2. **اختبارات الخصائص (Property-Based Tests)**: للخصائص العامة التي تنطبق على جميع المدخلات

### مكتبة اختبار الخصائص

- **المكتبة**: [PhpQuickCheck](https://github.com/steos/php-quickcheck) أو بديل مخصص باستخدام Faker مع PHPUnit
- **الحد الأدنى للتكرارات**: 100 تكرار لكل اختبار خاصية
- **تنسيق العلامات**: `Feature: n8n-chatbot-integration, Property {number}: {property_text}`

### هيكل الاختبارات

```
tests/
├── Unit/
│   ├── Services/
│   │   ├── ChatbotServiceTest.php
│   │   └── N8nSettingsServiceTest.php
│   ├── Middleware/
│   │   └── VerifyN8nApiKeyTest.php
│   └── Requests/
│       ├── WhatsappIncomingRequestTest.php
│       └── N8nReplyRequestTest.php
├── Feature/
│   ├── N8nWebhookControllerTest.php
│   ├── ChatbotControllerTest.php
│   └── Admin/N8nSettingsControllerTest.php
└── Property/
    ├── SettingsValidationPropertyTest.php
    ├── ApiKeyEncryptionPropertyTest.php
    ├── ApiKeyAuthPropertyTest.php
    ├── ConversationCreationPropertyTest.php
    ├── MessageAppendPropertyTest.php
    ├── BotReplyStoragePropertyTest.php
    ├── PropertyFilterPropertyTest.php
    ├── ResponseFormatPropertyTest.php
    ├── MessageForwardPropertyTest.php
    ├── InputValidationPropertyTest.php
    └── MessageLengthPropertyTest.php
```

### تفاصيل اختبارات الخصائص

| الخاصية     | ما يُولَّد عشوائياً                        | ما يُتحقق منه              |
| ----------- | ------------------------------------------ | -------------------------- |
| Property 1  | URLs بتنسيقات مختلفة، مفاتيح بأطوال مختلفة | القبول/الرفض الصحيح        |
| Property 2  | مفاتيح API بأطوال 20-128                   | التشفير وفك التشفير        |
| Property 3  | مفاتيح API صالحة وغير صالحة                | رمز الاستجابة 200 أو 401   |
| Property 4  | أرقام هواتف، أسماء، نصوص رسائل             | إنشاء محادثة بالنوع الصحيح |
| Property 5  | رسائل لمحادثات مفتوحة موجودة               | الإضافة للمحادثة الموجودة  |
| Property 6  | نصوص ردود بأطوال مختلفة                    | sender_type و sender_name  |
| Property 7  | مجموعات فلاتر مختلفة                       | النتائج تطابق الفلاتر      |
| Property 8  | طلبات API متنوعة                           | هيكل JSON الموحد           |
| Property 9  | رسائل شات داخلي                            | الحمولة المرسلة لـ n8n     |
| Property 10 | مدخلات غير صالحة متنوعة                    | رمز 422 + تفاصيل الأخطاء   |
| Property 11 | نصوص بأطوال > 2000                         | منع الإرسال                |

### اختبارات الوحدة (أمثلة محددة)

- اختبار اتصال n8n ناجح/فاشل (timeout, connection refused)
- اختبار Rate Limiting (61 طلب → 429)
- اختبار عرض صفحة الإعدادات بدون إعدادات محفوظة
- اختبار إخفاء Chat Widget عند تعطيل n8n
- اختبار الحفاظ على سجل المحادثة عبر التنقل بين الصفحات
- اختبار رد على محادثة مغلقة → 422
- اختبار رد على محادثة غير موجودة → 404

### اختبارات التكامل

- اختبار التدفق الكامل: رسالة واتساب واردة → تخزين → رد
- اختبار التدفق الكامل: رسالة شات داخلي → تمرير لـ n8n → استقبال رد
- اختبار تسجيل الأحداث (Logging) للطلبات الناجحة والمرفوضة
- اختبار أداء الاستجابة (< 5 ثوانٍ)

### إعدادات Rate Limiter

```php
// app/Providers/AppServiceProvider.php
RateLimiter::for('n8n-webhook', function (Request $request) {
    return Limit::perMinute(60)->by($request->ip());
});

RateLimiter::for('chatbot', function (Request $request) {
    return Limit::perMinute(30)->by($request->ip());
});
```

---

## اعتبارات الأمان (Security Considerations)

1. **تشفير مفتاح API**: يُخزن باستخدام `encrypt()` في Laravel (AES-256-CBC)
2. **مقارنة آمنة**: استخدام `hash_equals()` لمنع هجمات التوقيت (Timing Attacks)
3. **Rate Limiting**: 60 طلب/دقيقة لكل IP على واجهات Webhook
4. **HTTPS فقط**: عناوين Webhook يجب أن تبدأ بـ `https://`
5. **تسجيل محاولات الوصول**: تسجيل جميع المحاولات غير المصرح بها
6. **عدم كشف الأخطاء الداخلية**: رسائل خطأ عامة للمستخدم، تفاصيل في السجلات فقط
7. **التحقق من المدخلات**: Form Requests لجميع نقاط النهاية
8. **حماية CSRF**: واجهات Webhook معفاة من CSRF (مصادقة عبر API Key)
9. **Session ID**: معرف جلسة فريد (UUID v4) يُحفظ في localStorage للشات الداخلي
