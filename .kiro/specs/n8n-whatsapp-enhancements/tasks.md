# Implementation Plan: n8n WhatsApp Enhancements

## Overview

Enhance the existing n8n-WhatsApp integration for Dalil Al-Aqar by adding API documentation, welcome message detection, a name collection PATCH endpoint, and interactive message format support in the reply endpoint. All changes extend existing Laravel controllers, services, and form requests without introducing new service classes or middleware.

## Tasks

- [x]   1. Database migration and settings service extension
    - [x] 1.1 Create migration to add welcome_message column to n8n_settings table
        - Create a new migration file adding `welcome_message` (text, nullable) to the `n8n_settings` table
        - Run the migration to verify it applies cleanly
        - _Requirements: 2.3_
    - [x] 1.2 Extend N8nSettingsService with getWelcomeMessage method
        - Add `getWelcomeMessage(): string` method to `app/Services/N8nSettingsService.php`
        - Return the configured welcome message from N8nSetting or default: "مرحباً بك! كيف يمكنني مساعدتك اليوم؟"
        - Add `welcome_message` to the N8nSetting model's `$fillable` array
        - _Requirements: 2.3_

- [x]   2. Welcome message and new conversation detection
    - [x] 2.1 Modify ChatbotService::handleIncomingWhatsapp to detect new conversations
        - Track whether the conversation was newly created (no prior open conversation found)
        - Add `getWelcomeMessage()` method to ChatbotService that delegates to N8nSettingsService
        - Return `is_new_conversation` (bool) and `welcome_message` (string|null) in the result array
        - When conversation already exists, set `is_new_conversation` to false and `welcome_message` to null
        - _Requirements: 2.1, 2.4, 2.5_
    - [x] 2.2 Update N8nWebhookController::whatsappIncoming response to include welcome flags
        - Include `is_new_conversation` and `welcome_message` fields in the JSON response
        - Pass through the new fields from ChatbotService result
        - _Requirements: 2.2, 2.5_
    - [ ]\* 2.3 Write property test for new conversation detection (Property 1)
        - **Property 1: New conversation detection**
        - Test that `handleIncomingWhatsapp` returns `is_new_conversation = true` only when no prior open conversation exists for the phone/office pair
        - Use Faker to generate random phone numbers and office IDs across 100+ iterations
        - **Validates: Requirements 2.1, 2.4**

- [x]   3. Name collection endpoint
    - [x] 3.1 Create UpdateConversationNameRequest form request
        - Create `app/Http/Requests/UpdateConversationNameRequest.php`
        - Validate `name` field: required, string, min:1, max:100
        - Add Arabic validation messages consistent with existing requests
        - _Requirements: 3.3_
    - [x] 3.2 Add updateConversationName method to N8nWebhookController
        - Add `updateConversationName(UpdateConversationNameRequest $request, int $id): JsonResponse` method
        - Find conversation by ID, return 404 if not found
        - Update `guest_name` field with the validated name
        - Return success response with id, guest_name, and guest_phone
        - _Requirements: 3.1, 3.2, 3.4_
    - [x] 3.3 Register the PATCH route in api.php
        - Add `Route::patch('/conversations/{id}/name', [N8nWebhookController::class, 'updateConversationName'])` inside the existing `webhooks/n8n` route group
        - Ensure it inherits the `throttle:n8n-webhook` and `verify.n8n.api.key` middleware
        - _Requirements: 3.5_
    - [ ]\* 3.4 Write property test for name update round-trip (Property 2)
        - **Property 2: Name update round-trip**
        - For any valid name string (non-empty, ≤100 chars), verify the database guest_name matches exactly after PATCH
        - Use Faker to generate random names across 100+ iterations
        - **Validates: Requirements 3.1**
    - [ ]\* 3.5 Write property test for invalid name rejection (Property 3)
        - **Property 3: Invalid name rejection**
        - For any empty string or string >100 chars, verify 422 response and guest_name unchanged
        - Generate random invalid names (empty, 101+ chars) across 100+ iterations
        - **Validates: Requirements 3.3**

- [x]   4. Checkpoint - Ensure all tests pass
    - Ensure all tests pass, ask the user if questions arise.

- [x]   5. Interactive message format support
    - [x] 5.1 Extend N8nReplyRequest with interactive message validation rules
        - Add `message_type` field validation: sometimes, string, in:text,interactive
        - Add conditional validation rules for `body` when message_type is "interactive"
        - Validate button type: body.type, body.text, body.buttons (array, min:1, max:3), body.buttons._.id, body.buttons._.title
        - Validate list type: body.type, body.text, body.button*text, body.sections (array, min:1), body.sections.*.title, body.sections.\_.rows
        - Validate quick*reply type: body.type, body.text, body.options (array, min:1, max:10), body.options.*.id, body.options.\_.title
        - Handle backward compatibility: when message_type is absent, validate body as plain string
        - Add descriptive Arabic error messages for all new validation rules
        - _Requirements: 4.3, 4.4, 4.5, 4.6, 4.7, 4.8, 4.9_
    - [x] 5.2 Modify ChatbotService::storeReply to handle interactive messages
        - Add optional `message_type` parameter (default: "text")
        - When message_type is "interactive", JSON-encode the body array before storing in Message model
        - When message_type is "text" or absent, store body as plain string (existing behavior)
        - _Requirements: 4.1, 4.2, 4.10_
    - [x] 5.3 Update N8nWebhookController::reply to pass message_type to ChatbotService
        - Extract `message_type` from validated request data (default to "text" if absent)
        - Pass `message_type` and appropriate body format to `ChatbotService::storeReply`
        - When interactive, pass the body array; when text, pass the body string
        - _Requirements: 4.1, 4.2, 4.9_
    - [ ]\* 5.4 Write property test for text message storage (Property 4)
        - **Property 4: Text message storage preserves content**
        - For any valid text string, verify stored Message body equals the original input exactly
        - Use Faker to generate random text strings across 100+ iterations
        - **Validates: Requirements 4.1**
    - [ ]\* 5.5 Write property test for interactive message JSON round-trip (Property 5)
        - **Property 5: Interactive message JSON round-trip**
        - For any valid interactive structure, verify JSON-decoding the stored body produces equivalent structure
        - Generate random button/list/quick_reply structures across 100+ iterations
        - **Validates: Requirements 4.2, 4.9**
    - [ ]\* 5.6 Write property test for invalid message_type rejection (Property 6)
        - **Property 6: Invalid message_type rejection**
        - For any string not "text" or "interactive", verify 422 response
        - Generate random invalid strings across 100+ iterations
        - **Validates: Requirements 4.3**
    - [ ]\* 5.7 Write property test for button structure validation (Property 7)
        - **Property 7: Button structure validation**
        - Verify acceptance iff body has text + buttons array (1-3 items with id and title)
        - Generate valid and invalid button structures across 100+ iterations
        - **Validates: Requirements 4.4**
    - [ ]\* 5.8 Write property test for list structure validation (Property 8)
        - **Property 8: List structure validation**
        - Verify acceptance iff body has text + button_text + sections array with title and rows
        - Generate valid and invalid list structures across 100+ iterations
        - **Validates: Requirements 4.5**
    - [ ]\* 5.9 Write property test for quick reply structure validation (Property 9)
        - **Property 9: Quick reply structure validation**
        - Verify acceptance iff body has text + options array (1-10 items with id and title)
        - Generate valid and invalid quick_reply structures across 100+ iterations
        - **Validates: Requirements 4.6**

- [x]   6. Checkpoint - Ensure all tests pass
    - Ensure all tests pass, ask the user if questions arise.

- [x]   7. API Documentation
    - [x] 7.1 Create docs/n8n-api.md with complete API documentation
        - Create `docs/n8n-api.md` file in the project root
        - Document authentication requirements (X-N8N-API-Key header format)
        - Document all existing endpoints: POST /whatsapp/incoming, POST /reply, POST /in-app/incoming, GET /properties, GET /properties/{id}, GET /offices/{id}
        - Include HTTP method, URL path, request parameters, and response format for each endpoint
        - Include example request and response payloads for each endpoint
        - Document all filter parameters for the properties endpoint with their data types
        - Document the new PATCH /conversations/{id}/name endpoint with request/response examples
        - Document the updated POST /reply endpoint showing both text and interactive message format examples
        - Include JSON schema examples for each interactive message type (button, list, quick_reply)
        - Document the welcome_message and is_new_conversation fields in the whatsappIncoming response
        - _Requirements: 1.1, 1.2, 1.3, 1.4, 1.5, 1.6, 5.1, 5.2, 5.3, 5.4_

- [x]   8. Final checkpoint - Ensure all tests pass
    - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties from the design document
- Unit tests validate specific examples and edge cases
- The project uses PHP (Laravel) — all implementation uses existing project patterns
- No new migrations are needed for Conversation or Message models (fields already exist)
- Only the N8nSetting model requires a migration for the `welcome_message` column

## Task Dependency Graph

```json
{
    "waves": [
        { "id": 0, "tasks": ["1.1", "3.1"] },
        { "id": 1, "tasks": ["1.2", "3.2", "5.1"] },
        { "id": 2, "tasks": ["2.1", "3.3"] },
        { "id": 3, "tasks": ["2.2", "5.2"] },
        { "id": 4, "tasks": ["2.3", "3.4", "3.5", "5.3"] },
        { "id": 5, "tasks": ["5.4", "5.5", "5.6", "5.7", "5.8", "5.9"] },
        { "id": 6, "tasks": ["7.1"] }
    ]
}
```
