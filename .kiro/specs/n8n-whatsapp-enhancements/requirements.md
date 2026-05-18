# وثيقة المتطلبات

## المقدمة

تحسينات على تكامل n8n مع واتساب لنظام دليل العقار. تشمل هذه التحسينات: إنشاء توثيق شامل لواجهات API المتاحة لمنشئ سير العمل في n8n، إضافة رسائل ترحيبية للمستخدمين الجدد، تدفق جمع اسم المستخدم مع نقطة نهاية لحفظه، ودعم تنسيقات رسائل واتساب التفاعلية (أزرار، قوائم، تنسيق نصي) في نقطة نهاية الرد.

## المصطلحات

- **N8n_System**: نظام أتمتة سير العمل المتصل بالتطبيق عبر Webhooks
- **Reply_Endpoint**: نقطة نهاية POST /api/webhooks/n8n/reply لاستقبال ردود البوت
- **Conversation**: نموذج المحادثة الذي يحتوي على بيانات الضيف (guest_name, guest_phone) والرسائل
- **Message**: نموذج الرسالة الذي يحتوي على حقل body لتخزين محتوى الرسالة
- **ChatbotService**: الخدمة المسؤولة عن معالجة الرسائل الواردة والصادرة
- **N8nWebhookController**: المتحكم المسؤول عن نقاط نهاية الـ Webhooks
- **WhatsApp_Message_Format**: تنسيق الرسائل التفاعلية في واتساب (أزرار، قوائم، ردود سريعة، نص منسق)
- **API_Documentation**: ملف توثيق يشرح جميع واجهات API المتاحة لمنشئ سير العمل
- **Welcome_Message**: رسالة ترحيبية تُرسل تلقائياً عند بدء محادثة جديدة
- **Name_Collection_Flow**: تدفق جمع اسم المستخدم عبر المحادثة

## المتطلبات

### المتطلب 1: توثيق واجهات API لسير عمل n8n

**قصة المستخدم:** بصفتي منشئ سير عمل في n8n، أريد توثيقاً شاملاً لجميع واجهات API المتاحة، حتى أتمكن من فهم كيفية استخدامها بسهولة عند بناء سير العمل.

#### معايير القبول

1. THE API_Documentation SHALL contain a complete description of all available webhook endpoints including HTTP method, URL path, request parameters, and response format
2. WHEN a new endpoint is added to the n8n webhook routes, THE API_Documentation SHALL be updated to include the new endpoint details
3. THE API_Documentation SHALL include example request and response payloads for each endpoint
4. THE API_Documentation SHALL describe authentication requirements including the API key header format
5. THE API_Documentation SHALL list all available filter parameters for the properties endpoint with their data types
6. THE API_Documentation SHALL be stored as a Markdown file at docs/n8n-api.md in the project root

### المتطلب 2: رسالة ترحيبية للمستخدمين الجدد

**قصة المستخدم:** بصفتي مستخدماً جديداً يبدأ محادثة عبر واتساب، أريد أن أتلقى رسالة ترحيبية، حتى أعرف أن الشات بوت نشط ومستعد لمساعدتي.

#### معايير القبول

1. WHEN a new WhatsApp conversation is created for the first time, THE ChatbotService SHALL return a welcome_message flag set to true in the response payload
2. THE N8nWebhookController SHALL include the welcome message text in the whatsappIncoming response when the conversation is newly created
3. THE Welcome_Message text SHALL be configurable through the N8nSetting model with a default value of "مرحباً بك! كيف يمكنني مساعدتك اليوم؟"
4. WHILE a conversation already exists for the same phone number and office, THE ChatbotService SHALL return the welcome_message flag set to false
5. THE N8nWebhookController SHALL include an is_new_conversation boolean field in the whatsappIncoming response to indicate whether this is a first-time conversation

### المتطلب 3: تدفق جمع اسم المستخدم

**قصة المستخدم:** بصفتي منشئ سير عمل في n8n، أريد نقطة نهاية لتحديث اسم الضيف في المحادثة، حتى أتمكن من حفظ الاسم بعد جمعه من المستخدم عبر المحادثة.

#### معايير القبول

1. WHEN a PATCH request is sent to /api/webhooks/n8n/conversations/{id}/name with a valid name, THE N8nWebhookController SHALL update the guest_name field on the specified Conversation
2. IF the conversation_id does not exist, THEN THE N8nWebhookController SHALL return a 404 error response with a descriptive message
3. THE N8nWebhookController SHALL validate that the name field is a non-empty string with a maximum length of 100 characters
4. WHEN the guest_name is successfully updated, THE N8nWebhookController SHALL return the updated conversation data including id, guest_name, and guest_phone
5. THE name update endpoint SHALL be protected by the same n8n API key authentication middleware as other webhook endpoints

### المتطلب 4: دعم تنسيقات رسائل واتساب التفاعلية

**قصة المستخدم:** بصفتي منشئ سير عمل في n8n، أريد أن أرسل رسائل بتنسيقات واتساب التفاعلية (أزرار، قوائم، نص منسق)، حتى أتمكن من تقديم تجربة محادثة غنية للمستخدمين.

#### معايير القبول

1. WHEN the Reply_Endpoint receives a request with message_type set to "text", THE ChatbotService SHALL store the body as a plain text string in the Message model
2. WHEN the Reply_Endpoint receives a request with message_type set to "interactive", THE ChatbotService SHALL store the body as a JSON-encoded string containing the interactive message structure
3. THE Reply_Endpoint SHALL accept a message_type field with allowed values: "text", "interactive"
4. WHEN message_type is "interactive", THE Reply_Endpoint SHALL validate that the body contains a valid interactive object with a required "type" field (values: "button", "list", "quick_reply")
5. WHEN message_type is "interactive" and type is "button", THE Reply_Endpoint SHALL validate that the body contains a "text" field and a "buttons" array with 1 to 3 button objects each having "id" and "title" fields
6. WHEN message_type is "interactive" and type is "list", THE Reply_Endpoint SHALL validate that the body contains a "text" field, a "button_text" field, and a "sections" array with section objects containing "title" and "rows" arrays
7. WHEN message_type is "interactive" and type is "quick_reply", THE Reply_Endpoint SHALL validate that the body contains a "text" field and a "options" array with 1 to 10 option objects each having "id" and "title" fields
8. IF the body field does not match the expected structure for the specified message_type, THEN THE Reply_Endpoint SHALL return a 422 validation error with descriptive field-level error messages
9. WHEN message_type is not provided in the request, THE Reply_Endpoint SHALL default to "text" type for backward compatibility
10. THE Message model body field SHALL store interactive messages as JSON strings that can be parsed back into structured objects

### المتطلب 5: تحديث توثيق API عند إضافة النقاط الجديدة

**قصة المستخدم:** بصفتي منشئ سير عمل في n8n، أريد أن يتضمن التوثيق جميع النقاط الجديدة (تحديث الاسم، تنسيقات الرسائل)، حتى أتمكن من استخدامها بشكل صحيح.

#### معايير القبول

1. THE API_Documentation SHALL include the PATCH /api/webhooks/n8n/conversations/{id}/name endpoint with request and response examples
2. THE API_Documentation SHALL include the updated POST /api/webhooks/n8n/reply endpoint showing both text and interactive message format examples
3. THE API_Documentation SHALL include JSON schema examples for each interactive message type (button, list, quick_reply)
4. THE API_Documentation SHALL document the welcome_message and is_new_conversation fields in the whatsappIncoming response
