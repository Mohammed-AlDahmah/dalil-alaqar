<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Office;
use App\Models\Property;
use App\Repositories\PropertyRepository;

abstract class BaseOfficeController extends Controller
{
    use ApiResponse;

    /**
     * الحصول على المكتب المرتبط بالمستخدم الحالي
     * يُرجع المكتب أو يُوقف التنفيذ بخطأ 403
     */
    protected function resolveOffice(): Office
    {
        $office = auth()->user()->office;

        if (!$office) {
            abort(403, 'المستخدم غير مرتبط بمكتب');
        }

        return $office;
    }

    /**
     * التحقق من أن العقار تابع للمكتب المحدد
     * يُرجع العقار أو يُوقف التنفيذ بخطأ 404
     */
    protected function authorizeOfficeProperty(int $propertyId, Office $office): Property
    {
        $propertyRepository = app(PropertyRepository::class);

        $property = $propertyRepository->findOfficeProperty($propertyId, $office->id);

        if (!$property) {
            abort(404, 'العقار غير موجود أو غير مصرح لك بالوصول إليه');
        }

        return $property;
    }
}
