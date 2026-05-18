<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    public function __construct(
        protected N8nSettingsService $settingsService
    ) {}

    /**
     * Handle an incoming WhatsApp message from n8n.
     * Find or create a conversation of type 'whatsapp', add message with sender_type='guest'.
     */
    public function handleIncomingWhatsapp(array $data): array
    {
        try {
            DB::beginTransaction();

            $conversation = $this->findOpenConversation(
                $data['from'],
                $data['office_id'],
                'whatsapp'
            );

            $isNewConversation = false;

            if (!$conversation) {
                $conversation = $this->createConversation([
                    'type' => 'whatsapp',
                    'guest_name' => $data['sender_name'],
                    'guest_phone' => $data['from'],
                    'office_id' => $data['office_id'],
                    'status' => 'open',
                    'last_message_at' => now(),
                ]);
                $isNewConversation = true;
            }

            $message = $conversation->messages()->create([
                'sender_type' => 'guest',
                'sender_name' => $data['sender_name'],
                'body' => $data['body'],
            ]);

            $conversation->update(['last_message_at' => now()]);

            DB::commit();

            return [
                'conversation_id' => $conversation->id,
                'message_id' => $message->id,
                'is_new_conversation' => $isNewConversation,
                'welcome_message' => $isNewConversation ? $this->getWelcomeMessage() : null,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error handling incoming WhatsApp message', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * Get the configured welcome message from N8nSettingsService.
     */
    public function getWelcomeMessage(): string
    {
        return $this->settingsService->getWelcomeMessage();
    }

    /**
     * Handle an in-app chat message from a visitor.
     * Find or create an in_app_chat conversation, add message with sender_type='guest', forward to n8n.
     */
    public function handleInAppMessage(array $data): array
    {
        try {
            DB::beginTransaction();

            $conversation = $this->findOpenConversation(
                $data['guest_phone'],
                $data['office_id'] ?? null,
                'in_app_chat'
            );

            if (!$conversation) {
                $conversation = $this->createConversation([
                    'type' => 'in_app_chat',
                    'guest_name' => $data['guest_name'],
                    'guest_phone' => $data['guest_phone'],
                    'office_id' => $data['office_id'] ?? null,
                    'session_id' => $data['session_id'],
                    'status' => 'open',
                    'last_message_at' => now(),
                ]);
            }

            $message = $conversation->messages()->create([
                'sender_type' => 'guest',
                'sender_name' => $data['guest_name'],
                'body' => $data['body'],
            ]);

            $conversation->update(['last_message_at' => now()]);

            DB::commit();

            // Forward to n8n after committing the DB transaction
            $this->forwardToN8n($conversation->id, [
                'conversation_id' => $conversation->id,
                'guest_name' => $conversation->guest_name,
                'guest_phone' => $conversation->guest_phone,
                'body' => $data['body'],
            ], 'in_app');

            return [
                'conversation_id' => $conversation->id,
                'message_id' => $message->id,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error handling in-app message', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * Store a bot reply for a WhatsApp conversation.
     * Store with sender_type='bot', sender_name='Chatbot', update last_message_at.
     *
     * @param int $conversationId
     * @param string|array $body The message body - plain string for text, array for interactive
     * @param string $messageType The message type: "text" or "interactive"
     * @return Message
     */
    public function storeReply(int $conversationId, string|array $body, string $messageType = 'text'): Message
    {
        $conversation = Conversation::findOrFail($conversationId);

        $storedBody = $messageType === 'interactive' ? json_encode($body, JSON_UNESCAPED_UNICODE) : $body;

        $message = $conversation->messages()->create([
            'sender_type' => 'bot',
            'sender_name' => 'Chatbot',
            'body' => $storedBody,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return $message;
    }

    /**
     * Store a bot reply for an in-app chat conversation.
     * Same as storeReply for in-app.
     */
    public function storeInAppReply(int $conversationId, string $body): Message
    {
        $conversation = Conversation::findOrFail($conversationId);

        $message = $conversation->messages()->create([
            'sender_type' => 'bot',
            'sender_name' => 'Chatbot',
            'body' => $body,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return $message;
    }

    /**
     * Forward a message to n8n via HTTP POST with 30s timeout.
     * Sends: conversation_id, guest_name, guest_phone, body.
     */
    public function forwardToN8n(int $conversationId, array $messageData, string $webhookType): bool
    {
        $webhookUrl = $webhookType === 'whatsapp'
            ? $this->settingsService->getWhatsappWebhookUrl()
            : $this->settingsService->getInAppWebhookUrl();

        if (empty($webhookUrl)) {
            Log::warning('n8n webhook URL not configured', [
                'conversation_id' => $conversationId,
                'webhook_type' => $webhookType,
            ]);
            return false;
        }

        try {
            $response = Http::timeout(30)->post($webhookUrl, $messageData);

            if ($response->failed()) {
                Log::error('n8n returned error', [
                    'conversation_id' => $conversationId,
                    'status' => $response->status(),
                    'webhook_type' => $webhookType,
                ]);
                return false;
            }

            return true;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Failed to connect to n8n', [
                'conversation_id' => $conversationId,
                'error' => $e->getMessage(),
                'webhook_type' => $webhookType,
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('n8n request failed', [
                'conversation_id' => $conversationId,
                'error' => $e->getMessage(),
                'webhook_type' => $webhookType,
            ]);
            return false;
        }
    }

    /**
     * Find an open conversation matching phone + office + type.
     * Uses scopeOpen() and scopeByPhone() on the Conversation model.
     */
    public function findOpenConversation(string $phone, ?int $officeId, string $type): ?Conversation
    {
        if (!$officeId) {
            return Conversation::open()
                ->where('type', $type)
                ->where('guest_phone', $phone)
                ->latest('last_message_at')
                ->first();
        }

        return Conversation::open()
            ->byPhone($phone, $officeId)
            ->where('type', $type)
            ->latest('last_message_at')
            ->first();
    }

    /**
     * Create a new conversation record.
     */
    public function createConversation(array $data): Conversation
    {
        return Conversation::create($data);
    }
}
