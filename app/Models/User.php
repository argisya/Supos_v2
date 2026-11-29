<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ============ ROLE HELPERS ============

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOperator(): bool
    {
        return $this->role === 'operator';
    }

    /** Backward-compat — masih dipakai di beberapa view */
    public function primary_role(): string
    {
        return $this->role ?? '—';
    }

    // ============ AUTO-SYNC: Spatie ⇄ column ============

    /**
     * Override syncRoles() → otomatis update column `role` setiap kali
     * role Spatie di-assign. Ini mencegah drift antara column & Spatie.
     */
    public function syncRoles(...$roles)
    {
        $result = parent::syncRoles(...$roles);

        $firstRole = $this->getRoleNames()->first();

        if ($firstRole && $firstRole !== $this->role) {
            $this->role = $firstRole;
            $this->saveQuietly();  // hindari trigger event 'saved' berulang
        }

        return $result;
    }
}