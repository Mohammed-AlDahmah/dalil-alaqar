<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfficeEmployeeRequest;
use App\Http\Requests\UpdateOfficeEmployeeRequest;
use App\Http\Traits\ApiResponse;
use App\Services\UserService;
use App\DTOs\UserDTO;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OfficeEmployeeController extends Controller
{
    use ApiResponse;

    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * عرض قائمة موظفي المكتب
     */
    public function index(Request $request): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return $this->errorResponse('المستخدم غير مرتبط بمكتب', 403);
        }

        $perPage = $request->input('per_page', 15);
        $employees = $this->userService->paginateOfficeEmployees($office->id, $perPage);

        $employees->getCollection()->transform(function ($employee) {
            return UserDTO::fromModel($employee)->toIndexArray();
        });

        return $this->successResponse($employees);
    }

    /**
     * إضافة موظف جديد
     */
    public function store(StoreOfficeEmployeeRequest $request): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return $this->errorResponse('المستخدم غير مرتبط بمكتب', 403);
        }

        // التحقق من الاشتراك النشط
        if (!$office->canAddEmployee()) {
            return $this->errorResponse('الاشتراك غير نشط. يرجى تجديد الاشتراك لإضافة موظفين.', 403);
        }

        // التحقق من أن المستخدم هو صاحب المكتب
        if (!auth()->user()->isOwner()) {
            return $this->errorResponse('غير مصرح لك بإضافة موظفين', 403);
        }

        $data = $request->validated();
        $data['office_id'] = $office->id;
        $data['user_type'] = 'office_employee';
        $data['is_active'] = true;

        $employee = $this->userService->create($data);

        return $this->successResponse(UserDTO::fromModel($employee)->toArray(), 'تم إضافة الموظف بنجاح', 201);
    }

    /**
     * عرض تفاصيل موظف
     */
    public function show($id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return $this->errorResponse('المستخدم غير مرتبط بمكتب', 403);
        }

        $employee = $this->userService->find($id, ['office']);

        // التحقق من أن الموظف تابع لنفس المكتب
        if ($employee->office_id !== $office->id) {
            return $this->errorResponse('غير مصرح لك بعرض هذا الموظف', 403);
        }

        return $this->successResponse(UserDTO::fromModel($employee)->toArray());
    }

    /**
     * تحديث بيانات موظف
     */
    public function update(UpdateOfficeEmployeeRequest $request, $id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return $this->errorResponse('المستخدم غير مرتبط بمكتب', 403);
        }

        // التحقق من أن المستخدم هو صاحب المكتب
        if (!auth()->user()->isOwner()) {
            return $this->errorResponse('غير مصرح لك بتعديل الموظفين', 403);
        }

        $employee = $this->userService->find($id);

        // التحقق من أن الموظف تابع لنفس المكتب
        if ($employee->office_id !== $office->id) {
            return $this->errorResponse('غير مصرح لك بتعديل هذا الموظف', 403);
        }

        $data = $request->validated();
        $employee = $this->userService->update($id, $data);

        return $this->successResponse(UserDTO::fromModel($employee)->toArray(), 'تم تحديث بيانات الموظف بنجاح');
    }

    /**
     * حذف موظف
     */
    public function destroy($id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return $this->errorResponse('المستخدم غير مرتبط بمكتب', 403);
        }

        // التحقق من أن المستخدم هو صاحب المكتب
        if (!auth()->user()->isOwner()) {
            return $this->errorResponse('غير مصرح لك بحذف الموظفين', 403);
        }

        $employee = $this->userService->find($id);

        // التحقق من أن الموظف تابع لنفس المكتب
        if ($employee->office_id !== $office->id) {
            return $this->errorResponse('غير مصرح لك بحذف هذا الموظف', 403);
        }

        $this->userService->delete($id);

        return $this->successResponse(null, 'تم حذف الموظف بنجاح');
    }

    /**
     * تبديل حالة الموظف (تفعيل/تعطيل)
     */
    public function toggleStatus($id): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return $this->errorResponse('المستخدم غير مرتبط بمكتب', 403);
        }

        // التحقق من أن المستخدم هو صاحب المكتب
        if (!auth()->user()->isOwner()) {
            return $this->errorResponse('غير مصرح لك بتغيير حالة الموظفين', 403);
        }

        $employee = $this->userService->find($id);

        // التحقق من أن الموظف تابع لنفس المكتب
        if ($employee->office_id !== $office->id) {
            return $this->errorResponse('غير مصرح لك بتغيير حالة هذا الموظف', 403);
        }

        $employee = $this->userService->toggleStatus($id);

        $message = $employee->is_active ? 'تم تفعيل الموظف بنجاح' : 'تم تعطيل الموظف بنجاح';

        return $this->successResponse(UserDTO::fromModel($employee)->toArray(), $message);
    }

    /**
     * إحصائيات الموظفين
     */
    public function stats(): JsonResponse
    {
        $office = auth()->user()->office;

        if (!$office) {
            return $this->errorResponse('المستخدم غير مرتبط بمكتب', 403);
        }

        $totalEmployees = $office->users()
            ->where('user_type', 'office_employee')
            ->count();

        $activeEmployees = $office->users()
            ->where('user_type', 'office_employee')
            ->where('is_active', true)
            ->count();

        $inactiveEmployees = $totalEmployees - $activeEmployees;

        return $this->successResponse([
            'total' => $totalEmployees,
            'active' => $activeEmployees,
            'inactive' => $inactiveEmployees,
            'can_add_more' => $office->canAddEmployee(),
        ]);
    }
}
