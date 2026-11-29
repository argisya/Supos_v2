<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Alias trait method dulu, baru bisa di-override
    use HasRoles {
        syncRoles as protected syncRolesTrait;
    }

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

    public function primary_role(): string
    {
        return $this->role ?? '—';
    }

    // ============ SYNC: Spatie ⇄ column ============

    /**
     * Override syncRoles — update column `role` juga.
     * WAJIB pakai `syncRolesTrait()` (alias), bukan `parent::syncRoles()`.
     */
    public function syncRoles(...$roles)
    {
        // Panggil method asli dari trait
        $result = $this->syncRolesTrait(...$roles);

        // Sync column `role`
        $firstRole = $this->getRoleNames()->first();
        if ($firstRole && $firstRole !== $this->role) {
            $this->role = $firstRole;
            $this->saveQuietly();  // hindari trigger event berulang
        }

        return $result;
    }
}