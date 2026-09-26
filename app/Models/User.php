<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'status',
    ];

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
            'role' => Role::class,
        ];
    }

    public function hasRole(Role $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Hierarchy: SUPER_ADMIN > ADMIN > OPERATOR > VIEWER
     */
    public function isAtLeast(Role $role): bool
    {
        $hierarchy = [
            Role::VIEWER->value => 0,
            Role::OPERATOR->value => 1,
            Role::ADMIN->value => 2,
            Role::SUPER_ADMIN->value => 3,
        ];

        return $hierarchy[$this->role->value] >= $hierarchy[$role->value];
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
