<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;

class UserService
{
    protected UserRepositoryInterface $users;

    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function all(array $with = [])
    {
        return $this->users->all($with);
    }

    public function paginate(int $perPage = 15, array $with = [])
    {
        return $this->users->paginate($perPage, $with);
    }

    public function find($id, array $with = [])
    {
        return $this->users->findOrFail($id, $with);
    }

    public function create(array $attributes)
    {
        return $this->users->create($attributes);
    }

    public function update($id, array $attributes)
    {
        return $this->users->update($id, $attributes);
    }

    public function delete($id)
    {
        return $this->users->delete($id);
    }

    public function activate($id)
    {
        return $this->users->activate($id);
    }

    public function deactivate($id)
    {
        return $this->users->deactivate($id);
    }

    public function toggleStatus($id)
    {
        return $this->users->toggleStatus($id);
    }

    /**
     * الحصول على موظفي مكتب معين
     */
    public function getOfficeEmployees($officeId, array $with = [])
    {
        return $this->users->getOfficeEmployees($officeId, $with);
    }

    /**
     * الحصول على موظفي مكتب معين مع pagination
     */
    public function paginateOfficeEmployees($officeId, int $perPage = 15, array $with = [])
    {
        return $this->users->paginateOfficeEmployees($officeId, $perPage, $with);
    }
}
