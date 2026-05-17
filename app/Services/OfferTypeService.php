<?php

namespace App\Services;

use App\Repositories\Contracts\OfferTypeRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OfferTypeService
{
    public function __construct(
        protected OfferTypeRepositoryInterface $offerTypeRepository
    ) {}

    public function getAll()
    {
        return $this->offerTypeRepository->getAllWithCreator();
    }

    public function getActive()
    {
        return $this->offerTypeRepository->getActive();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->offerTypeRepository->paginate($perPage, ['creator', 'updater']);
    }

    public function findById(int $id)
    {
        return $this->offerTypeRepository->findWithRelations($id);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            $offerType = $this->offerTypeRepository->create($data);

            DB::commit();

            return $offerType;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating offer type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function update(int $id, array $data)
    {
        try {
            DB::beginTransaction();

            $data['updated_by'] = auth()->id();

            $offerType = $this->offerTypeRepository->update($id, $data);

            DB::commit();

            return $offerType;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating offer type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->offerTypeRepository->delete($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting offer type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function activate(int $id)
    {
        try {
            DB::beginTransaction();

            $result = $this->offerTypeRepository->activate($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error activating offer type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deactivate(int $id)
    {
        try {
            DB::beginTransaction();

            $result = $this->offerTypeRepository->deactivate($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deactivating offer type: ' . $e->getMessage());
            throw $e;
        }
    }
}
