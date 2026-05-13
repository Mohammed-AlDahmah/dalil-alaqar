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

    public function __construct(
        $id,
        $name,
        $email,
        $address,
        $phone_number,
        $whatsapp_number,
        $user_type,
        $role,
        $office_id,
        $office,
        $is_active,
        $avatar,
        $locale,
        $last_login_at,
        $created_at,
        $updated_at
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->address = $address;
        $this->phone_number = $phone_number;
        $this->whatsapp_number = $whatsapp_number;
        $this->user_type = $user_type;
        $this->role = $role;
        $this->office_id = $office_id;
        $this->office = $office;
        $this->is_active = $is_active;
        $this->avatar = $avatar;
        $this->locale = $locale;
        $this->last_login_at = $last_login_at;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public static function fromModel(User $user): self
    {
        $user->loadMissing(['office']);

        return new self(
            $user->id,
            $user->name,
            $user->email,
            $user->address,
            $user->phone_number,
            $user->whatsapp_number,
            $user->user_type,
            $user->role,
            $user->office_id,
            $user->office ? [
                'id' => $user->office->id,
                'name' => $user->office->name,
                'email' => $user->office->email,
            ] : null,
            $user->is_active,
            $user->avatar,
            $user->locale,
            $user->last_login_at?->format('Y-m-d H:i:s'),
            $user->created_at?->format('Y-m-d H:i:s'),
            $user->updated_at?->format('Y-m-d H:i:s')
        );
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
