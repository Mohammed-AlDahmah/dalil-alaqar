<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InAppIncomingRequest;
use App\Http\Requests\N8nReplyRequest;
use App\Http\Requests\UpdateConversationNameRequest;
use App\Http\Requests\WhatsappIncomingRequest;
use App\Http\Traits\ApiResponse;
use App\Models\Conversation;
use App\Models\Office;
use App\Models\Property;
use App\Services\ChatbotService;
use App\Services\N8nSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class N8nWebhookController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected ChatbotService $chatbotService,
        protected N8nSettingsService $settingsService
    ) {}

    /**
     * POST /api/webhooks/n8n/whatsapp/incoming
     * استقبال رسالة واتساب واردة من n8n
     */
    public function whatsappIncoming(WhatsappIncomingRequest $request): JsonResponse
    {
        $result = $this->chatbotService->handleIncomingWhatsapp($request->validated());

        return $this->successResponse([
            'conversation_id' => $result['conversation_id'],
            'message_id' => $result['message_id'],
            'is_new_conversation' => $result['is_new_conversation'],
            'welcome_message' => $result['welcome_message'],
        ], 'تم استقبال الرسالة بنجاح');
    }

    /**
     * POST /api/webhooks/n8n/reply
     * استقبال رد الشات بوت من n8n
     */
    public function reply(N8nReplyRequest $request): JsonResponse
    {
        $conversationId = $request->validated('conversation_id');
        $body = $request->validated('body');
        $messageType = $request->validated('message_type') ?? 'text';

        $conversation = Conversation::find($conversationId);

        if (!$conversation) {
            return $this->errorResponse('المحادثة غير موجودة', 404);
        }

        if ($conversation->status !== 'open') {
            return $this->errorResponse('المحادثة مغلقة ولا يمكن إضافة رد', 422);
        }

        $message = $this->chatbotService->storeReply($conversationId, $body, $messageType);

        return $this->successResponse([
            'message_id' => $message->id,
        ], 'تم تخزين الرد بنجاح');
    }

    /**
     * POST /api/webhooks/n8n/in-app/incoming
     * استقبال رد الشات بوت للمحادثات الداخلية من n8n
     */
    public function inAppIncoming(InAppIncomingRequest $request): JsonResponse
    {
        $conversationId = $request->validated('conversation_id');
        $body = $request->validated('body');

        $message = $this->chatbotService->storeInAppReply($conversationId, $body);

        return $this->successResponse([
            'message_id' => $message->id,
        ], 'تم تخزين الرد بنجاح');
    }

    /**
     * PATCH /api/webhooks/n8n/conversations/{id}/name
     * تحديث اسم الضيف في المحادثة
     */
    public function updateConversationName(UpdateConversationNameRequest $request, int $id): JsonResponse
    {
        try {
            $conversation = Conversation::find($id);

            if (!$conversation) {
                return $this->errorResponse('المحادثة غير موجودة', 404);
            }

            $conversation->update([
                'guest_name' => $request->validated('name'),
            ]);

            return $this->successResponse([
                'id' => $conversation->id,
                'guest_name' => $conversation->guest_name,
                'guest_phone' => $conversation->guest_phone,
            ], 'تم تحديث اسم الضيف بنجاح');
        } catch (\Exception $e) {
            Log::error('خطأ في تحديث اسم الضيف', [
                'conversation_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return $this->errorResponse('حدث خطأ أثناء تحديث اسم الضيف', 500);
        }
    }

    /**
     * GET /api/webhooks/n8n/properties
     * جلب العقارات المتاحة والمنشورة مع دعم الفلترة
     */
    public function properties(Request $request): JsonResponse
    {
        $query = Property::available()
            ->published()
            ->with(['propertyType', 'offerType', 'neighborhood.district.governorate', 'currency', 'primaryImage', 'office']);

        if ($request->filled('property_type_id')) {
            $query->where('property_type_id', $request->input('property_type_id'));
        }

        if ($request->filled('offer_type_id')) {
            $query->where('offer_type_id', $request->input('offer_type_id'));
        }

        if ($request->filled('governorate_id')) {
            $query->where('governorate_id', $request->input('governorate_id'));
        }

        if ($request->filled('district_id')) {
            $query->where('district_id', $request->input('district_id'));
        }

        if ($request->filled('neighborhood_id')) {
            $query->where('neighborhood_id', $request->input('neighborhood_id'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        $properties = $query->orderBy('published_at', 'desc')->paginate(20);

        return $this->paginatedResponse($properties, 'تم جلب العقارات بنجاح');
    }

    /**
     * GET /api/webhooks/n8n/properties/{id}
     * جلب تفاصيل عقار محدد
     */
    public function showProperty(int $id): JsonResponse
    {
        $property = Property::with([
            'images',
            'office',
            'propertyType',
            'offerType',
            'neighborhood.district.governorate',
            'currency',
        ])->find($id);

        if (!$property) {
            return $this->errorResponse('العقار غير موجود', 404);
        }

        return $this->successResponse($property, 'تم جلب تفاصيل العقار بنجاح');
    }

    /**
     * GET /api/webhooks/n8n/offices/{id}
     * جلب معلومات مكتب عقاري محدد
     */
    public function showOffice(int $id): JsonResponse
    {
        $office = Office::find($id);

        if (!$office) {
            return $this->errorResponse('المكتب غير موجود', 404);
        }

        return $this->successResponse([
            'id' => $office->id,
            'name' => $office->name,
            'phone' => $office->phone,
            'whatsapp' => $office->whatsapp_number,
            'address' => $office->address,
            'location' => [
                'latitude' => $office->latitude,
                'longitude' => $office->longitude,
            ],
            'rating' => $office->rating,
        ], 'تم جلب معلومات المكتب بنجاح');
    }
}
