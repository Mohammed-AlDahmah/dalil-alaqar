<?php

namespace App\Services;

use App\Repositories\Contracts\ConversationRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ConversationService
{
    public function __construct(
        protected ConversationRepositoryInterface $conversationRepository
    ) {}

    public function paginate(int $perPage = 10)
    {
        return $this->conversationRepository->paginate($perPage, ['office', 'lastMessage']);
    }

    public function find(int $id)
    {
        return $this->conversationRepository->findOrFail($id, ['office', 'messages']);
    }

    public function addMessage(int $id, array $data)
    {
        try {
            DB::beginTransaction();

            $conversation = $this->conversationRepository->findOrFail($id);
            $message = $conversation->messages()->create([
                'sender_type' => $data['sender_type'] ?? 'admin',
                'sender_id' => auth()->id(),
                'sender_name' => $data['sender_name'] ?? auth()->user()->name,
                'body' => $data['body'],
            ]);

            $conversation->update([
                'last_message_at' => now(),
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return $message;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error adding message to conversation: ' . $e->getMessage());
            throw $e;
        }
    }

    public function close(int $id)
    {
        try {
            DB::beginTransaction();

            $conversation = $this->conversationRepository->findOrFail($id);
            $conversation->update([
                'status' => 'closed',
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return $conversation;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error closing conversation: ' . $e->getMessage());
            throw $e;
        }
    }
}
