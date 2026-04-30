<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',            // 👤 USER ROLE
        'plain_password',  // ⚠️ OPTIONAL (NOT SAFE FOR PRODUCTION LONG-TERM)
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * =========================
     * 🔐 ROLE HELPERS
     * =========================
     */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isClerk(): bool
    {
        return $this->role === 'clerk';
    }

    public function isTreasurer(): bool
    {
        return $this->role === 'treasurer';
    }

    public function isPriest(): bool
    {
        return $this->role === 'priest';
    }

    /**
     * 🔥 GENERIC ROLE CHECK (BEST PRACTICE)
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}