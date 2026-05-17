<?php

namespace App\Services;

use App\Repositories\Contracts\PropertyTypeRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PropertyTypeService
{
    public function __construct(
        protected PropertyTypeRepositoryInterface $propertyTypeRepository
    ) {}

    public function getAll()
    {
        return $this->propertyTypeRepository->getAllWithCreator();
    }

    public function getActive()
    {
        return $this->propertyTypeRepository->getActive();
    }

    public function paginate(int $perPage = 10)
    {
        return $this->propertyTypeRepository->paginate($perPage, ['creator', 'updater']);
    }

    public function findById(int $id)
    {
        return $this->propertyTypeRepository->findWithRelations($id);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            $propertyType = $this->propertyTypeRepository->create($data);

            DB::commit();

            return $propertyType;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating property type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function update(int $id, array $data)
    {
        try {
            DB::beginTransaction();

            $data['updated_by'] = auth()->id();

            $propertyType = $this->propertyTypeRepository->update($id, $data);

            DB::commit();

            return $propertyType;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating property type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->propertyTypeRepository->delete($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting property type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function activate(int $id)
    {
        try {
            DB::beginTransaction();

            $result = $this->propertyTypeRepository->activate($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error activating property type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deactivate(int $id)
    {
        try {
            DB::beginTransaction();

            $result = $this->propertyTypeRepository->deactivate($id);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deactivating property type: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateOrder(int $id, int $order): bool
    {
        try {
            DB::beginTransaction();

            $result = $this->propertyTypeRepository->updateOrder($id, $order);

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating property type order: ' . $e->getMessage());
            throw $e;
        }
    }
}
