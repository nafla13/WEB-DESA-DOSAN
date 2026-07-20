@extends('layouts.app')
@section('title', 'Detail Kartu Keluarga')
@section('page-title', 'Detail Kartu Keluarga')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.kk.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="mb-0 fw-700">Detail KK: {{ $kk->kepala_keluarga }}</h5>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="form-card">
            <h6 class="fw-600 mb-3" style="color:var(--primary);"><i class="bi bi-house-door me-2"></i>Info KK</h6>
            <dl class="row g-1" style="font-size:.875rem;">
                <dt class="col-5 text-muted fw-500">No. KK</dt>
                <dd class="col-7"><code>{{ $kk->no_kk }}</code></dd>
                <dt class="col-5 text-muted fw-500">Kepala KK</dt>
                <dd class="col-7">{{ $kk->kepala_keluarga }}</dd>
                <dt class="col-5 text-muted fw-500">Alamat</dt>
                <dd class="col-7">{{ $kk->alamat }}</dd>
                <dt class="col-5 text-muted fw-500">RT/RW</dt>
                <dd class="col-7">{{ $kk->rt }} / {{ $kk->rw }}</dd>
                <dt class="col-5 text-muted fw-500">Dusun</dt>
                <dd class="col-7">{{ $kk->dusun }}</dd>
            </dl>
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('admin.kk.edit', $kk) }}" class="btn btn-sm btn-primary-custom">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="table-card">
            <div class="px-3 py-2 border-bottom d-flex align-items-center justify-content-between">
                <h6 class="mb-0" style="font-size:.875rem; font-weight:600;">
                    <i class="bi bi-people me-2"></i>Anggota Keluarga ({{ $kk->wargas->count() }})
                </h6>
                <a href="{{ route('admin.warga.create') }}" class="btn btn-sm btn-primary-custom">
                    <i class="bi bi-plus me-1"></i>Tambah Anggota
                </a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>NIK</th><th>Nama</th><th>TTL</th><th>JK</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse($kk->wargas as $warga)
                            <tr>
                                <td><code style="font-size:.78rem;">{{ $warga->nik }}</code></td>
                                <td class="fw-500" style="font-size:.875rem;">{{ $warga->nama_lengkap }}</td>
                                <td style="font-size:.78rem; color:#6b7280;">
                                    {{ $warga->tempat_lahir }}, {{ $warga->tanggal_lahir->format('d/m/Y') }}
                                </td>
                                <td style="font-size:.78rem;">{{ $warga->jenis_kelamin }}</td>
                                <td style="font-size:.78rem;">{{ $warga->status_perkawinan }}</td>
                                <td>
                                    <a href="{{ route('admin.warga.show', $warga) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-3 text-muted">Belum ada anggota keluarga.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
