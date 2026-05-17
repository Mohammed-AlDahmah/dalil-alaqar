<?php

namespace App\Actions;

use App\Models\Property;
use App\Repositories\Contracts\PropertyRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CreatePropertyAction
{
    public function __construct(
        private PropertyRepositoryInterface $propertyRepository,
    ) {}

    /**
     * إنشاء عقار جديد مع سياق المكتب
     */
    public function execute(int $officeId, array $data): Property
    {
        $data['office_id'] = $officeId;
        $data['created_by'] = auth()->id();
        $data['published_at'] = now();

        return DB::transaction(fn() => $this->propertyRepository->create($data));
    }
}
