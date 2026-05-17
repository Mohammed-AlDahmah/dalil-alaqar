<?php

namespace App\Services;

use App\Repositories\Contracts\ReviewRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReviewService
{
    public function __construct(
        protected ReviewRepositoryInterface $reviewRepository
    ) {}

    public function paginate(int $perPage = 10)
    {
        return $this->reviewRepository->paginate($perPage, ['office', 'creator']);
    }

    public function find(int $id)
    {
        return $this->reviewRepository->findOrFail($id, ['office', 'creator']);
    }

    public function approve(int $id)
    {
        try {
            DB::beginTransaction();

            $review = $this->reviewRepository->findOrFail($id);
            $review->update([
                'is_approved' => true,
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return $review;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error approving review: ' . $e->getMessage());
            throw $e;
        }
    }

    public function reject(int $id)
    {
        try {
            DB::beginTransaction();

            $review = $this->reviewRepository->findOrFail($id);
            $review->update([
                'is_approved' => false,
                'is_visible' => false,
                'updated_by' => auth()->id(),
            ]);

            DB::commit();

            return $review;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error rejecting review: ' . $e->getMessage());
            throw $e;
        }
    }
}
