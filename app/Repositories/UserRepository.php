<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\BaseRepository;
use Illuminate\Support\Facades\Hash;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * إنشاء مستخدم جديد
     */
    public function create(array $data)
    {
        // تشفير كلمة المرور
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        // معالجة رفع الصورة الرمزية
        if (isset($data['avatar']) && $data['avatar'] instanceof \Illuminate\Http\UploadedFile) {
            $data['avatar'] = $data['avatar']->store('users/avatars', 'public');
        }

        // تعيين created_by
        if (auth()->check()) {
            $data['created_by'] = auth()->id();
        }

        return parent::create($data);
    }

    /**
     * تحديث مستخدم
     */
    public function update($id, array $data)
    {
        $user = $this->findOrFail($id);

        // تشفير كلمة المرور إذا تم تغييرها
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // معالجة رفع الصورة الرمزية الجديدة
        if (isset($data['avatar']) && $data['avatar'] instanceof \Illuminate\Http\UploadedFile) {
            // حذف الصورة القديمة
            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }

            // رفع الصورة الجديدة
            $data['avatar'] = $data['avatar']->store('users/avatars', 'public');
        }

        // تعيين updated_by
        if (auth()->check()) {
            $data['updated_by'] = auth()->id();
        }

        return parent::update($id, $data);
    }

    /**
     * الحصول على موظفي مكتب معين
     */
    public function getOfficeEmployees($officeId, array $with = [])
    {
        return $this->query()
            ->with($with)
            ->where('office_id', $officeId)
            ->where('user_type', 'office_employee')
            ->latest()
            ->get();
    }

    /**
     * الحصول على موظفي مكتب معين مع pagination
     */
    public function paginateOfficeEmployees($officeId, int $perPage = 15, array $with = [])
    {
        return $this->query()
            ->with($with)
            ->where('office_id', $officeId)
            ->where('user_type', 'office_employee')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * تفعيل مستخدم
     */
    public function activate($id)
    {
        $user = $this->findOrFail($id);
        $user->update(['is_active' => true]);
        return $user;
    }

    /**
     * تعطيل مستخدم
     */
    public function deactivate($id)
    {
        $user = $this->findOrFail($id);
        $user->update(['is_active' => false]);
        return $user;
    }

    /**
     * تبديل حالة المستخدم
     */
    public function toggleStatus($id)
    {
        $user = $this->findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        return $user;
    }
}
