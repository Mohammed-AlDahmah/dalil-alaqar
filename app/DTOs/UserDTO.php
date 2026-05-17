<?php

namespace App\DTOs;

use App\Models\User;

class UserDTO extends BaseDTO
{
    public $id;
    public $name;
    public $email;
    public $address;
    public $phone_number;
    public $whatsapp_number;
    public $user_type;
    public $role;
    public $office_id;
    public $office;
    public $is_active;
    public $avatar;
    public $locale;
    public $last_login_at;
    public $created_at;
    public $updated_at;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->address = $data['address'] ?? null;
        $this->phone_number = $data['phone_number'] ?? null;
        $this->whatsapp_number = $data['whatsapp_number'] ?? null;
        $this->user_type = $data['user_type'] ?? null;
        $this->role = $data['role'] ?? null;
        $this->office_id = $data['office_id'] ?? null;
        $this->office = $data['office'] ?? null;
        $this->is_active = $data['is_active'] ?? null;
        $this->avatar = $data['avatar'] ?? null;
        $this->locale = $data['locale'] ?? null;
        $this->last_login_at = $data['last_login_at'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->updated_at = $data['updated_at'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var User $user */
        $user = $model;
        $user->loadMissing(['office']);

        return new self([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'address' => $user->address,
            'phone_number' => $user->phone_number,
            'whatsapp_number' => $user->whatsapp_number,
            'user_type' => $user->user_type,
            'role' => $user->role,
            'office_id' => $user->office_id,
            'office' => $user->office ? [
                'id' => $user->office->id,
                'name' => $user->office->name,
                'email' => $user->office->email,
            ] : null,
            'is_active' => $user->is_active,
            'avatar' => $user->avatar,
            'locale' => $user->locale,
            'last_login_at' => $user->last_login_at?->format('Y-m-d H:i:s'),
            'created_at' => $user->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $user->updated_at?->format('Y-m-d H:i:s'),
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'address' => $this->address,
            'phone_number' => $this->phone_number,
            'whatsapp_number' => $this->whatsapp_number,
            'user_type' => $this->user_type,
            'role' => $this->role,
            'office_id' => $this->office_id,
            'office' => $this->office,
            'is_active' => $this->is_active,
            'avatar' => $this->avatar,
            'locale' => $this->locale,
            'last_login_at' => $this->last_login_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'user_type' => $this->user_type,
            'role' => $this->role,
            'office' => $this->office,
            'is_active' => $this->is_active,
            'avatar' => $this->avatar,
            'created_at' => $this->created_at,
        ];
    }
}
