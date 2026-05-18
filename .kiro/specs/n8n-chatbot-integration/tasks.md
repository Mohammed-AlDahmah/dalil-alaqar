# Implementation Plan: n8n Chatbot Integration

## Overview

تنفيذ تكامل n8n مع نظام الشات بوت في تطبيق دليل العقار. يشمل إنشاء جداول قاعدة البيانات، النماذج، الخدمات، المتحكمات، المسارات، وواجهات Vue.js للإدارة والشات الداخلي.

## Tasks

- [x]   1. Database migrations and schema setup
    - [x] 1.1 Create n8n_settings table migration
        - Create migration file `create_n8n_settings_table`
        - Define columns: id, whatsapp_webhook_url (varchar 2048), in_app_webhook_url (varchar 2048), api_key (text, encrypted), is_enabled (boolean), last_tested_at (timestamp), last_test_status (enum: success/failed), created_by, updated_by, timestamps
        - Add foreign keys for created_by and updated_by referencing users table
        - _Requirements: 1.1, 1.3_
    - [x] 1.2 Create migration to modify conversations table
        - Modify `type` enum to add 'whatsapp' and 'in_app_chat' values
        - Add `session_id` column (varchar 64, nullable) after `guest_email`
        - Add composite index `idx_guest_phone_office_type` on (guest_phone, office_id, type, status)
        - Add index `idx_session_id` on (session_id)
        - _Requirements: 6.1, 4.6_

- [x]   2. Models setup
    - [x] 2.1 Create N8nSetting model
        - Create `app/Models/N8nSetting.php`
        - Define fillable fields: whatsapp_webhook_url, in_app_webhook_url, api_key, is_enabled, last_tested_at, last_test_status, created_by, updated_by
        - Define casts: is_enabled as boolean, api_key as encrypted, last_tested_at as datetime
        - Add relationships: createdBy(), updatedBy() to User
        - _Requirements: 1.1, 1.3_
    - [x] 2.2 Update Conversation model
        - Add `session_id` to $fillable array
        - Add scopes: scopeWhatsapp(), scopeInAppChat(), scopeChatbot(), scopeByPhone($phone, $officeId)
        - _Requirements: 6.1, 6.2, 6.3_

- [x]   3. Middleware implementation
    - [x] 3.1 Create VerifyN8nApiKey middleware
        - Create `app/Http/Middleware/VerifyN8nApiKey.php`
        - Inject N8nSettingsService
        - Extract API key from `X-N8N-API-Key` header
        - Use `hash_equals()` for timing-safe comparison with stored decrypted key
        - Return 401 JSON response with Arabic error message on failure
        - Log warning on unauthorized attempts (IP, path, timestamp)
        - Log info on successful requests (IP, path)
        - Register middleware alias `verify.n8n.api.key` in bootstrap/app.php
        - _Requirements: 7.1, 7.2, 7.5, 7.6_
    - [ ]\* 3.2 Write property test for API key authentication (Property 3)
        - **Property 3: API key authentication via Middleware**
        - Generate random valid and invalid API keys
        - Verify requests with matching key return 200, non-matching return 401
        - **Validates: Requirements 2.4, 2.5, 7.1, 7.2**

- [x]   4. Services implementation
    - [x] 4.1 Create N8nSettingsService
        - Create `app/Services/N8nSettingsService.php`
        - Implement getSettings(): retrieve single N8nSetting record
        - Implement saveSettings(array $data): validate and store settings
        - Implement testConnection(string $webhookUrl): HTTP GET with 10s timeout, return status and response time
        - Implement getDecryptedApiKey(): return decrypted API key
        - Implement isEnabled(): check if n8n integration is active
        - Implement getWhatsappWebhookUrl() and getInAppWebhookUrl()
        - _Requirements: 1.2, 1.3, 1.4, 1.5_
    - [ ]\* 4.2 Write property test for settings validation (Property 1)
        - **Property 1: N8n settings validation**
        - Generate random URLs (valid https://, invalid http://, malformed)
        - Generate API keys of various lengths (less than 20, 20-128, more than 128)
        - Verify only valid URLs and keys with 20+ chars are accepted
        - **Validates: Requirements 1.2**
    - [ ]\* 4.3 Write property test for API key encryption round-trip (Property 2)
        - **Property 2: API key encryption round-trip**
        - Generate random API keys (20-128 chars)
        - Save via service, retrieve, verify decrypted matches original
        - Verify stored DB value differs from original (encrypted)
        - **Validates: Requirements 1.3**
    - [x] 4.4 Create ChatbotService
        - Create `app/Services/ChatbotService.php`
        - Inject ConversationRepositoryInterface and N8nSettingsService
        - Implement handleIncomingWhatsapp(array $data): find or create conversation, add message
        - Implement handleInAppMessage(array $data): find or create in_app_chat conversation, add message, forward to n8n
        - Implement storeReply(int $conversationId, string $body): store bot reply with sender_type='bot', sender_name='Chatbot'
        - Implement storeInAppReply(int $conversationId, string $body): same as storeReply for in-app
        - Implement forwardToN8n(int $conversationId, array $messageData, string $webhookType): HTTP POST with 30s timeout
        - Implement findOpenConversation(string $phone, int $officeId, string $type): query open conversation
        - Implement createConversation(array $data): create new conversation record
        - _Requirements: 2.2, 2.3, 3.3, 3.4, 8.1, 8.2, 8.3, 8.4_
    - [ ]\* 4.5 Write property test for conversation creation (Property 4)
        - **Property 4: New conversation creation with correct type and data**
        - Generate random phone numbers, names, office IDs
        - Verify new conversation created with correct type, guest_name, guest_phone, office_id
        - **Validates: Requirements 2.2, 4.6, 6.2, 6.3**
    - [ ]\* 4.6 Write property test for message appending (Property 5)
        - **Property 5: Appending messages to existing open conversations**
        - Create open conversations, send messages from same phone/office/type
        - Verify message added to existing conversation, last_message_at updated
        - **Validates: Requirements 2.3**
    - [ ]\* 4.7 Write property test for bot reply storage (Property 6)
        - **Property 6: Bot reply storage with correct values**
        - Generate random reply texts for open conversations
        - Verify stored with sender_type='bot', sender_name='Chatbot', last_message_at updated
        - **Validates: Requirements 3.3, 3.4**

- [x]   5. Checkpoint - Ensure all tests pass
    - Ensure all tests pass, ask the user if questions arise.

- [x]   6. Form Requests
    - [x] 6.1 Create WhatsappIncomingRequest
        - Create `app/Http/Requests/WhatsappIncomingRequest.php`
        - Rules: from (required, string, regex phone 7-15 digits), sender_name (required, string, min:1, max:255), body (required, string, min:1, max:4096), office_id (required, integer, exists:offices,id)
        - _Requirements: 2.1, 2.7, 2.8_
    - [x] 6.2 Create N8nReplyRequest
        - Create `app/Http/Requests/N8nReplyRequest.php`
        - Rules: conversation_id (required, integer), body (required, string, min:1, max:5000)
        - _Requirements: 3.1, 3.7_
    - [x] 6.3 Create InAppIncomingRequest
        - Create `app/Http/Requests/InAppIncomingRequest.php`
        - Rules: conversation_id (required, integer, exists:conversations,id), body (required, string, min:1, max:5000)
        - _Requirements: 4.5_
    - [x] 6.4 Create SendChatMessageRequest
        - Create `app/Http/Requests/SendChatMessageRequest.php`
        - Rules: session_id (required, string, max:64), guest_name (required, string, min:2, max:50), guest_phone (required, string, regex phone 7-15 digits), body (required, string, min:1, max:2000), office_id (nullable, integer, exists:offices,id)
        - _Requirements: 4.2, 4.3, 8.1, 8.7_
    - [x] 6.5 Create StoreN8nSettingsRequest
        - Create `app/Http/Requests/StoreN8nSettingsRequest.php`
        - Rules: whatsapp_webhook_url (nullable, url, starts with https://, max:2048), in_app_webhook_url (nullable, url, starts with https://, max:2048), api_key (required, string, min:20, max:128), is_enabled (required, boolean)
        - _Requirements: 1.1, 1.2_
    - [ ]\* 6.6 Write property test for input validation rejection (Property 10)
        - **Property 10: Invalid input rejection with error details**
        - Generate requests with missing required fields, oversized values
        - Verify 422 response with field-specific error messages
        - **Validates: Requirements 2.7, 2.8, 3.7, 6.5**

- [x]   7. Controllers implementation
    - [x] 7.1 Create N8nWebhookController
        - Create `app/Http/Controllers/Api/N8nWebhookController.php`
        - Use ApiResponse trait
        - Inject ChatbotService and N8nSettingsService
        - Implement whatsappIncoming(): validate via WhatsappIncomingRequest, delegate to ChatbotService, return conversation_id and message_id
        - Implement reply(): validate via N8nReplyRequest, check conversation exists and is open (404/422), store reply
        - Implement inAppIncoming(): validate via InAppIncomingRequest, store in-app reply
        - Implement properties(): query available+published properties with filters (property_type_id, offer_type_id, governorate_id, district_id, area_id, min_price, max_price), paginate 20/page
        - Implement showProperty(int $id): return property details with relations
        - Implement showOffice(int $id): return office details
        - _Requirements: 2.1, 2.6, 3.1, 3.3, 3.5, 3.6, 4.5, 5.1, 5.2, 5.3, 5.5, 5.7, 5.8_
    - [ ]\* 7.2 Write property test for property filtering (Property 7)
        - **Property 7: Property filtering returns only available and published**
        - Generate properties with various statuses and published_at values
        - Apply random filter combinations
        - Verify results only contain available + published properties matching all filters
        - **Validates: Requirements 5.1, 5.5**
    - [ ]\* 7.3 Write property test for response format (Property 8)
        - **Property 8: Unified response structure**
        - Send various valid requests to n8n API endpoints
        - Verify response follows {success: true, message, data} structure
        - Verify paginated responses include meta with current_page, last_page, per_page, total
        - **Validates: Requirements 2.6, 5.8**
    - [x] 7.4 Create ChatbotController
        - Create `app/Http/Controllers/Api/ChatbotController.php`
        - Use ApiResponse trait
        - Inject ChatbotService
        - Implement sendMessage(): validate via SendChatMessageRequest, delegate to ChatbotService::handleInAppMessage(), return conversation_id
        - Implement getMessages(int $conversationId): return messages for conversation (for polling)
        - Implement status(): return whether n8n is enabled (for widget visibility)
        - _Requirements: 4.3, 4.4, 4.7, 8.1_
    - [ ]\* 7.5 Write property test for message forwarding (Property 9)
        - **Property 9: Message forwarding to n8n with complete payload**
        - Generate valid in-app chat messages
        - Verify message stored in DB and HTTP POST sent to webhook with conversation_id, guest_name, guest_phone, body
        - **Validates: Requirements 8.1, 8.2**
    - [x] 7.6 Create Admin N8nSettingsController
        - Create `app/Http/Controllers/Admin/N8nSettingsController.php`
        - Implement index(): render Inertia page with current settings
        - Implement store(): validate via StoreN8nSettingsRequest, save settings via N8nSettingsService
        - Implement testConnection(): call N8nSettingsService::testConnection(), return result
        - _Requirements: 1.1, 1.4, 1.5, 1.6, 1.7, 1.8_

- [x]   8. Checkpoint - Ensure all tests pass
    - Ensure all tests pass, ask the user if questions arise.

- [x]   9. Routes and Rate Limiting
    - [x] 9.1 Register routes and middleware
        - Add n8n webhook routes in `routes/api.php` with prefix `webhooks/n8n`, middleware `throttle:n8n-webhook` and `verify.n8n.api.key`
        - Add chatbot public routes with prefix `chatbot`, middleware `throttle:chatbot`
        - Add admin N8nSettings routes in admin web routes (Inertia)
        - Register `verify.n8n.api.key` middleware alias
        - _Requirements: 7.1, 7.3_
    - [x] 9.2 Configure Rate Limiters
        - Add `n8n-webhook` rate limiter in AppServiceProvider: 60 requests/minute per IP
        - Add `chatbot` rate limiter in AppServiceProvider: 30 requests/minute per IP
        - _Requirements: 7.3, 7.4_

- [x]   10. Frontend - Admin N8n Settings Page
    - [x] 10.1 Create N8nSettings.vue admin page
        - Create `resources/js/Pages/Admin/N8nSettings/Index.vue`
        - Form fields: whatsapp_webhook_url, in_app_webhook_url, api_key (password input), is_enabled (toggle)
        - Display connection status (connected/disconnected/not configured)
        - Test connection button with loading state, show response time on success or error reason on failure
        - Save button with validation error display under each field
        - Disable test connection button when settings not saved
        - _Requirements: 1.1, 1.4, 1.5, 1.6, 1.7, 1.8_
    - [x] 10.2 Add N8n Settings link to admin sidebar
        - Add navigation item in `AppSidebar.vue` for N8n Settings page
        - Use appropriate icon and Arabic label
        - _Requirements: 1.1_

- [x]   11. Frontend - Chat Widget
    - [x] 11.1 Create ChatWidget.vue component
        - Create `resources/js/Components/ChatWidget.vue`
        - Floating icon: bottom-right for RTL (Arabic), bottom-left for LTR (English)
        - Chat window with header, message list, input form
        - Guest info form: name (min 2, max 50 chars), phone (7-15 digits) - shown before first message
        - Message input with 2000 char limit, show error if exceeded (Property 11)
        - Display messages with visual distinction: guest messages vs bot messages (different alignment)
        - Short polling every 3 seconds for new messages via GET /api/chatbot/messages/{conversationId}
        - Store session_id (UUID v4) in localStorage to maintain conversation across page navigation
        - Hide widget entirely when n8n is disabled (check GET /api/chatbot/status)
        - Show "service unavailable" message when webhook URL not configured
        - Show "processing" message on timeout/failure from n8n
        - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.6, 4.7, 4.8, 4.9, 8.5, 8.6, 8.7_
    - [x] 11.2 Integrate ChatWidget into public layout
        - Import and mount ChatWidget in `App.vue` or public layout component
        - Ensure widget persists across page navigation (Inertia)
        - _Requirements: 4.1, 4.9_

- [x]   12. Final checkpoint - Ensure all tests pass
    - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties from the design document
- Unit tests validate specific examples and edge cases
- The project uses Laravel (PHP) with Inertia.js + Vue.js frontend
- All API responses follow the unified structure: `{success, message, data}`
- Arabic language is used for user-facing messages

## Task Dependency Graph

```json
{
    "waves": [
        { "id": 0, "tasks": ["1.1", "1.2"] },
        { "id": 1, "tasks": ["2.1", "2.2"] },
        { "id": 2, "tasks": ["3.1", "4.1"] },
        { "id": 3, "tasks": ["3.2", "4.2", "4.3", "4.4"] },
        {
            "id": 4,
            "tasks": ["4.5", "4.6", "4.7", "6.1", "6.2", "6.3", "6.4", "6.5"]
        },
        { "id": 5, "tasks": ["6.6", "7.1", "7.4", "7.6"] },
        { "id": 6, "tasks": ["7.2", "7.3", "7.5", "9.1", "9.2"] },
        { "id": 7, "tasks": ["10.1", "10.2", "11.1"] },
        { "id": 8, "tasks": ["11.2"] }
    ]
}
```
