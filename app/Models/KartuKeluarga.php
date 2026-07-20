<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'kartu_keluargas';

    /**
     * Relationship: One KK has many Warga.
     */
    public function wargas()
    {
        return $this->hasMany(Warga::class, 'kartu_keluarga_id');
    }

    /**
     * Get total anggota (members) in this KK.
     */
    public function getTotalAnggotaAttribute(): int
    {
        return $this->relationLoaded('wargas')
            ? $this->wargas->count()
            : $this->wargas()->count();
    }
}
