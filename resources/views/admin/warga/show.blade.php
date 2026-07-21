@extends('layouts.app')

@section('title', 'Detail Warga')
@section('page-title', 'Detail Warga')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.warga.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-700">Detail Warga</h5>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="form-card h-100 text-center">
            <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-light));display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;">
                {{ $warga->jenis_kelamin === 'Laki-laki' ? '&#9794;' : '&#9792;' }}
            </div>
            <h5 class="fw-700">{{ $warga->nama_lengkap }}</h5>
            <p class="text-muted mb-1"><code>{{ $warga->nik }}</code></p>
            <span class="badge bg-primary">{{ $warga->status_perkawinan }}</span>
            <hr>
            <div class="text-start">
                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:.85rem;">
                    <span class="text-muted">Umur</span><strong>{{ $warga->umur }} tahun</strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:.85rem;">
                    <span class="text-muted">Agama</span><strong>{{ $warga->agama }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size:.85rem;">
                    <span class="text-muted">Pendidikan</span><strong>{{ $warga->pendidikan }}</strong>
                </div>
                <div class="d-flex justify-content-between py-1" style="font-size:.85rem;">
                    <span class="text-muted">Pekerjaan</span><strong>{{ $warga->pekerjaan }}</strong>
                </div>
            </div>
            <hr>
            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('admin.warga.edit', $warga) }}" class="btn btn-sm btn-primary-custom">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.warga.destroy', $warga) }}" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        {{-- KK Info --}}
        @if($warga->kartuKeluarga)
        <div class="form-card mb-3">
            <h6 class="fw-600 mb-3" style="color:var(--primary);">
                <i class="bi bi-house-door me-2"></i>Data Kartu Keluarga
            </h6>
            <div class="row g-2" style="font-size:.875rem;">
                <div class="col-sm-6">
                    <span class="text-muted d-block">No. KK</span>
                    <strong>{{ $warga->kartuKeluarga->no_kk }}</strong>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted d-block">Kepala Keluarga</span>
                    <strong>{{ $warga->kartuKeluarga->kepala_keluarga }}</strong>
                </div>
                <div class="col-sm-12">
                    <span class="text-muted d-block">Alamat</span>
                    <strong>{{ $warga->kartuKeluarga->alamat }}</strong>
                    — RT {{ $warga->kartuKeluarga->rt }} / RW {{ $warga->kartuKeluarga->rw }},
                    Dusun {{ $warga->kartuKeluarga->dusun }}
                </div>
            </div>
        </div>
        @endif

        {{-- Riwayat Surat --}}
        <div class="table-card">
            <div class="px-3 py-2 border-bottom">
                <h6 class="mb-0" style="font-size:.875rem; font-weight:600;">
                    <i class="bi bi-file-earmark-text me-2"></i>Riwayat Pengajuan Surat
                </h6>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Jenis Surat</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warga->pengajuanSurats as $surat)
                            <tr>
                                <td style="font-size:.82rem;">{{ $surat->jenis_surat }}</td>
                                <td style="font-size:.82rem; max-width:200px;">{{ Str::limit($surat->keperluan, 60) }}</td>
                                <td><span class="badge bg-{{ $surat->status_color }}">{{ $surat->status }}</span></td>
                                <td style="font-size:.75rem; color:#9ca3af;">{{ $surat->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada riwayat pengajuan surat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
