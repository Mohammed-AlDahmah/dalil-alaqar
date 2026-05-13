<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'address',
        'phone_number',
        'whatsapp_number',
        'user_type',
        'role',
        'office_id',
        'is_active',
        'password',
        'avatar',
        'locale',
        'created_by',
        'updated_by',
        'last_login_at',
    ];

    protected array $dontLog = ['password', 'remember_token'];

    // العلاقات
    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function createdUsers()
    {
        return $this->hasMany(User::class, 'created_by');
    }

    public function updatedUsers()
    {
        return $this->hasMany(User::class, 'updated_by');
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Helper Methods للصلاحيات
    public function hasPermission($permission)
    {
        // إذا صاحب المكتب: كل الصلاحيات
        if ($this->user_type === 'office_owner') {
            return true;
        }

        // إذا مستخدم إداري: استخدام Spatie Permissions
        if ($this->user_type === 'admin') {
            return $this->hasPermissionTo($permission);
        }

        // حسب الدور للموظفين
        switch ($this->role) {
            case 'owner':
                return true;

            case 'manager':
                return in_array($permission, [
                    'properties.create',
                    'properties.update',
                    'properties.delete',
                    'properties.view',
                    'images.upload',
                    'employees.manage',
                    'stats.view'
                ]);

            case 'employee':
                return in_array($permission, [
                    'properties.create',
                    'properties.update',
                    'properties.delete',
                    'properties.view',
                    'images.upload'
                ]);

            case 'viewer':
                return $permission === 'properties.view';

            default:
                return false;
        }
    }

    public function isOwner()
    {
        return $this->user_type === 'office_owner' || $this->role === 'owner';
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }

    public function isEmployee()
    {
        return $this->user_type === 'office_employee' || $this->role === 'employee';
    }

    public function isViewer()
    {
        return $this->role === 'viewer';
    }
}
