<?php

namespace App\Services;

use App\Repositories\Contracts\ComplaintRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ComplaintService
{
    public function __construct(
        protected ComplaintRepositoryInterface $complaintRepository
    ) {}

    public function paginate(int $perPage = 10)
    {
        return $this->complaintRepository->paginate($perPage, ['office', 'repliedBy']);
    }

    public function find(int $id)
    {
        return $this->complaintRepository->findOrFail($id, ['office', 'repliedBy']);
    }

    public function reply(int $id, string $reply)
    {
        try {
            DB::beginTransaction();

            $complaint = $this->complaintRepository->findOrFail($id);
            $complaint->update([
                'admin_reply' => $reply,
                'replied_at' => now(),
                'replied_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return $complaint;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error replying to complaint: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status)
    {
        try {
            DB::beginTransaction();

            $complaint = $this->complaintRepository->findOrFail($id);
            $complaint->update([
                'status' => $status,
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return $complaint;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating complaint status: ' . $e->getMessage());
            throw $e;
        }
    }
}
