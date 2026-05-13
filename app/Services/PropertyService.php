<?php

namespace App\Services;

use App\DTOs\PropertyDTO;
use App\Repositories\PropertyRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PropertyService
{
    protected PropertyRepository $propertyRepository;

    public function __construct(PropertyRepository $propertyRepository)
    {
        $this->propertyRepository = $propertyRepository;
    }

    /**
     * الحصول على جميع العقارات (مع Pagination)
     */
    public function getAllProperties(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $properties = $this->propertyRepository->getAllWithRelations($filters, $perPage);

        // تحويل النتائج إلى DTOs
        $properties->getCollection()->transform(function ($property) {
            return new PropertyDTO($this->preparePropertyData($property));
        });

        return $properties;
    }

    /**
     * الحصول على عقار واحد
     */
    public function getPropertyById(int $id): ?PropertyDTO
    {
        $property = $this->propertyRepository->findWithRelations($id);

        if (!$property) {
            return null;
        }

        return new PropertyDTO($this->preparePropertyData($property));
    }

    /**
     * تحديث حالة العقار
     */
    public function updateStatus(int $id, string $status): bool
    {
        try {
            DB::beginTransaction();

            $updated = $this->propertyRepository->updateStatus($id, $status);

            if ($updated) {
                // تسجيل النشاط
                activity()
                    ->performedOn($this->propertyRepository->find($id))
                    ->causedBy(auth()->user())
                    ->withProperties(['status' => $status])
                    ->log('تم تحديث حالة العقار');

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating property status: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * حذف عقار (Soft Delete)
     */
    public function deleteProperty(int $id): bool
    {
        try {
            DB::beginTransaction();

            $property = $this->propertyRepository->find($id);

            if (!$property) {
                return false;
            }

            $deleted = $this->propertyRepository->delete($id);

            if ($deleted) {
                // تسجيل النشاط
                activity()
                    ->performedOn($property)
                    ->causedBy(auth()->user())
                    ->log('تم حذف العقار');

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting property: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * استرجاع عقار محذوف
     */
    public function restoreProperty(int $id): bool
    {
        try {
            DB::beginTransaction();

            $property = $this->propertyRepository->findTrashed($id);

            if (!$property) {
                return false;
            }

            $restored = $property->restore();

            if ($restored) {
                // تسجيل النشاط
                activity()
                    ->performedOn($property)
                    ->causedBy(auth()->user())
                    ->log('تم استرجاع العقار');

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error restoring property: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * الحصول على إحصائيات العقارات
     */
    public function getStatistics(): array
    {
        return [
            'total' => $this->propertyRepository->count(),
            'by_status' => $this->propertyRepository->countByStatus(),
            'most_viewed' => $this->propertyRepository->getMostViewed(5),
        ];
    }

    /**
     * زيادة عدد المشاهدات
     */
    public function incrementViews(int $id): bool
    {
        return $this->propertyRepository->incrementViews($id);
    }

    /**
     * تحضير بيانات العقار للـ DTO
     */
    private function preparePropertyData($property): array
    {
        $data = $property->toArray();

        // إضافة أسماء العلاقات
        if ($property->office) {
            $data['office_name'] = $property->office->name;
            $data['office_phone'] = $property->office->phone;
            $data['office_whatsapp_number'] = $property->office->whatsapp_number;
        }

        if ($property->propertyType) {
            $data['property_type_name'] = $property->propertyType->name;
        }

        if ($property->offerType) {
            $data['offer_type_name'] = $property->offerType->name;
        }

        if ($property->governorate) {
            $data['governorate_name'] = $property->governorate->name_ar;
        }

        if ($property->district) {
            $data['district_name'] = $property->district->name_ar;
        }

        if ($property->area) {
            $data['area_name'] = $property->area->name_ar;
        }

        if ($property->creator) {
            $data['creator_name'] = $property->creator->name;
        }

        if ($property->updater) {
            $data['updater_name'] = $property->updater->name;
        }

        // إضافة الصور
        if ($property->images) {
            $data['images'] = $property->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'image_path' => $image->image_path,
                    'image_url' => $image->image_path ? asset('storage/' . $image->image_path) : null,
                    'is_primary' => $image->is_primary,
                    'order' => $image->order,
                ];
            })->toArray();
        }

        if ($property->primaryImage) {
            $data['primary_image'] = $property->primaryImage->image_path;
            $data['primary_image_url'] = $property->primaryImage->image_path ? asset('storage/' . $property->primaryImage->image_path) : null;
        }

        return $data;
    }

    /**
     * الحصول على عقارات مكتب معين
     */
    public function getOfficeProperties(int $officeId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $properties = $this->propertyRepository->getOfficeProperties($officeId, $filters, $perPage);

        // تحويل النتائج إلى DTOs
        $properties->getCollection()->transform(function ($property) {
            return new PropertyDTO($this->preparePropertyData($property));
        });

        return $properties;
    }

    /**
     * إنشاء عقار جديد لمكتب
     */
    public function createOfficeProperty(int $officeId, array $data): PropertyDTO
    {
        try {
            DB::beginTransaction();

            // إضافة office_id
            $data['office_id'] = $officeId;
            $data['created_by'] = auth()->id();
            $data['published_at'] = now();

            $property = $this->propertyRepository->create($data);

            // تحديث عدد العقارات في المكتب
            $property->office->increment('total_properties');

            // تسجيل النشاط
            activity()
                ->performedOn($property)
                ->causedBy(auth()->user())
                ->log('تم إضافة عقار جديد');

            DB::commit();

            return new PropertyDTO($this->preparePropertyData($property));
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating property: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * تحديث عقار لمكتب
     */
    public function updateOfficeProperty(int $id, int $officeId, array $data): ?PropertyDTO
    {
        try {
            DB::beginTransaction();

            $property = $this->propertyRepository->findOfficeProperty($id, $officeId);

            if (!$property) {
                return null;
            }

            $data['updated_by'] = auth()->id();

            $updated = $this->propertyRepository->update($id, $data);

            if ($updated) {
                // تسجيل النشاط
                activity()
                    ->performedOn($property)
                    ->causedBy(auth()->user())
                    ->log('تم تحديث العقار');

                DB::commit();

                return new PropertyDTO($this->preparePropertyData($updated));
            }

            DB::rollBack();
            return null;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating property: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * حذف عقار لمكتب
     */
    public function deleteOfficeProperty(int $id, int $officeId): bool
    {
        try {
            DB::beginTransaction();

            $property = $this->propertyRepository->findOfficeProperty($id, $officeId);

            if (!$property) {
                return false;
            }

            $deleted = $this->propertyRepository->delete($id);

            if ($deleted) {
                // تحديث عدد العقارات في المكتب
                $property->office->decrement('total_properties');

                // تسجيل النشاط
                activity()
                    ->performedOn($property)
                    ->causedBy(auth()->user())
                    ->log('تم حذف العقار');

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting property: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * إحصائيات عقارات مكتب
     */
    public function getOfficeStatistics(int $officeId): array
    {
        return $this->propertyRepository->countOfficePropertiesByStatus($officeId);
    }
}
