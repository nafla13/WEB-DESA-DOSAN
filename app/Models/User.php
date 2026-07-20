<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is warga.
     */
    public function isWarga(): bool
    {
        return $this->role === 'warga';
    }

    /**
     * Relationship: User may be linked to one Warga record.
     */
    public function warga()
    {
        return $this->hasOne(Warga::class);
    }

    /**
     * Relationship: User (admin) can write many Berita.
     */
    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }
}
