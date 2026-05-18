<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendChatMessageRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Conversation;
use App\Services\ChatbotService;
use App\Services\N8nSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ChatbotService $chatbotService,
        protected N8nSettingsService $settingsService
    ) {}

    /**
     * إرسال رسالة من الشات الداخلي.
     * يخزن الرسالة ويمررها إلى n8n عبر Webhook.
     *
     * POST /api/chatbot/send-message
     */
    public function sendMessage(SendChatMessageRequest $request): JsonResponse
    {
        try {
            $result = $this->chatbotService->handleInAppMessage($request->validated());

            return $this->successResponse([
                'conversation_id' => $result['conversation_id'],
                'forwarded' => true,
            ], 'تم إرسال الرسالة بنجاح');
        } catch (\Exception $e) {
            return $this->errorResponse('حدث خطأ أثناء إرسال الرسالة', 500);
        }
    }

    /**
     * جلب رسائل محادثة معينة (للاستعلام الدوري - Polling).
     * يدعم معامل `after` لجلب الرسائل بعد تاريخ معين فقط.
     *
     * GET /api/chatbot/messages/{conversationId}
     */
    public function getMessages(int $conversationId, Request $request): JsonResponse
    {
        $conversation = Conversation::find($conversationId);

        if (!$conversation) {
            return $this->errorResponse('المحادثة غير موجودة', 404);
        }

        $query = $conversation->messages()->orderBy('created_at', 'asc');

        if ($request->has('after')) {
            $query->where('created_at', '>', $request->input('after'));
        }

        $messages = $query->get(['id', 'sender_type', 'sender_name', 'body', 'created_at']);

        return $this->successResponse($messages);
    }

    /**
     * التحقق من حالة تفعيل n8n (لإظهار/إخفاء أيقونة الشات).
     *
     * GET /api/chatbot/status
     */
    public function status(): JsonResponse
    {
        return $this->successResponse([
            'enabled' => $this->settingsService->isEnabled(),
        ]);
    }
}
