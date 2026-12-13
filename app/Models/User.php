<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_blocked',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_blocked' => 'boolean',
    ];

    public function inventorySheets(): HasMany
    {
        return $this->hasMany(InventorySheet::class, 'created_by');
    }

    public function inspectedLines(): HasMany
    {
        return $this->hasMany(InventoryLine::class, 'inspected_by');
    }

    public function reviewedDiscrepancies(): HasMany
    {
        return $this->hasMany(Discrepancy::class, 'reviewed_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isChairman(): bool
    {
        return $this->role === 'chairman';
    }
}
