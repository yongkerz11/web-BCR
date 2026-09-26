<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function hasRole(Role $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Check if user's role is at least the given level.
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
}

