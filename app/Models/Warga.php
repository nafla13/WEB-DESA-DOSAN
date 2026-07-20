<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'wargas';

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    /**
     * Relationship: Warga belongs to a KartuKeluarga.
     */
    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }

    /**
     * Relationship: Warga may be linked to a User account.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Warga can have many PengajuanSurat.
     */
    public function pengajuanSurats()
    {
        return $this->hasMany(PengajuanSurat::class);
    }

    /**
     * Accessor: Calculate age from tanggal_lahir.
     */
    public function getUmurAttribute(): int
    {
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    /**
     * Accessor: Return full nama with NIK for display.
     */
    public function getNamaLengkapNikAttribute(): string
    {
        return "{$this->nama_lengkap} ({$this->nik})";
    }
}
