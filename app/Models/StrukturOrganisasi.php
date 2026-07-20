<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StrukturOrganisasi extends Model
{
    use HasFactory;

    protected $table = 'struktur_organisasis';
    protected $guarded = [];

    protected $casts = [
        'urutan' => 'integer',
    ];

    /**
     * Scope default ordering
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')->orderBy('jabatan');
    }
}
