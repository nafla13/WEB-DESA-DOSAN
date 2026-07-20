<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'pengajuan_surats';

    /**
     * Status badge color mapping.
     */
    const STATUS_COLORS = [
        'Menunggu'  => 'warning',
        'Diproses'  => 'info',
        'Selesai'   => 'success',
        'Ditolak'   => 'danger',
    ];

    /**
     * Jenis surat yang didukung oleh sistem.
     */
    const JENIS_SURAT = [
        'Surat Keterangan Tidak Mampu (SKTM)',
        'Surat Keterangan Domisili',
        'Surat Keterangan Usaha',
        'Surat Keterangan Kelahiran',
        'Surat Keterangan Kematian',
        'Surat Pengantar KTP',
        'Surat Pengantar KK',
        'Lainnya',
    ];

    /**
     * Relationship: PengajuanSurat belongs to a Warga.
     */
    public function warga()
    {
        return $this->belongsTo(Warga::class);
    }

    /**
     * Accessor: Return Bootstrap badge color based on status.
     */
    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    /**
     * Scope: Filter by pending status.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Menunggu');
    }
}
