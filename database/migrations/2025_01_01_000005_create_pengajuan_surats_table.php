<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warga_id')->constrained('wargas')->onDelete('cascade');
            $table->enum('jenis_surat', [
                'Surat Keterangan Tidak Mampu (SKTM)',
                'Surat Keterangan Domisili',
                'Surat Keterangan Usaha',
                'Surat Keterangan Kelahiran',
                'Surat Keterangan Kematian',
                'Surat Pengantar KTP',
                'Surat Pengantar KK',
                'Lainnya',
            ]);
            $table->text('keperluan');
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'])->default('Menunggu');
            $table->text('keterangan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surats');
    }
};
