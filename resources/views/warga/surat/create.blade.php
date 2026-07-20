@extends('layouts.app')
@section('title', 'Ajukan Surat')
@section('page-title', 'Pengajuan Surat Baru')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('warga.surat.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="mb-0 fw-700">Form Pengajuan Surat</h5>
</div>

<div class="row g-3">
    <div class="col-md-8">
        <form method="POST" action="{{ route('warga.surat.store') }}" novalidate>
            @csrf

            @if($errors->any())
                <div class="alert alert-danger mb-3">
                    <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="form-card mb-3">
                <h6 class="fw-600 mb-3" style="color:var(--primary);">
                    <i class="bi bi-file-earmark-text me-2"></i>Data Pemohon
                </h6>
                <div class="row g-2 mb-3 p-3 rounded-3" style="background:#f9fafb; font-size:.875rem;">
                    <div class="col-6">
                        <span class="text-muted">Nama</span>
                        <div class="fw-600">{{ $warga->nama_lengkap }}</div>
                    </div>
                    <div class="col-6">
                        <span class="text-muted">NIK</span>
                        <div class="fw-600"><code>{{ $warga->nik }}</code></div>
                    </div>
                    <div class="col-12">
                        <span class="text-muted">Alamat</span>
                        <div class="fw-600">
                            {{ $warga->kartuKeluarga?->alamat }},
                            RT {{ $warga->kartuKeluarga?->rt }}/RW {{ $warga->kartuKeluarga?->rw }},
                            Dusun {{ $warga->kartuKeluarga?->dusun }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card mb-3">
                <h6 class="fw-600 mb-3" style="color:var(--primary);">
                    <i class="bi bi-envelope-paper me-2"></i>Detail Surat
                </h6>
                <div class="mb-3">
                    <label class="form-label">Jenis Surat yang Diminta <span class="text-danger">*</span></label>
                    <select name="jenis_surat" class="form-select @error('jenis_surat') is-invalid @enderror">
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach($jenisSurats as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_surat') === $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Keperluan / Keterangan <span class="text-danger">*</span></label>
                    <textarea name="keperluan" rows="4"
                              class="form-control @error('keperluan') is-invalid @enderror"
                              placeholder="Jelaskan keperluan Anda secara singkat dan jelas. Contoh: Untuk persyaratan beasiswa pendidikan anak...">{{ old('keperluan') }}</textarea>
                    @error('keperluan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Maksimal 1000 karakter.</small>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('warga.surat.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                <button type="submit" class="btn btn-primary-custom px-4">
                    <i class="bi bi-send me-1"></i> Kirim Pengajuan
                </button>
            </div>
        </form>
    </div>

    <div class="col-md-4">
        <div class="form-card" style="border-left: 4px solid var(--accent);">
            <h6 class="fw-600 mb-2"><i class="bi bi-lightbulb me-2 text-warning"></i>Informasi Penting</h6>
            <ul class="text-muted mb-0 ps-3" style="font-size:.8rem; line-height:1.8;">
                <li>Proses pengajuan 1–3 hari kerja</li>
                <li>Pastikan keterangan diisi dengan jelas</li>
                <li>Cek status pengajuan di menu Riwayat</li>
                <li>Dokumen dapat diambil di kantor desa</li>
                <li>Bawa fotokopi KTP saat pengambilan</li>
            </ul>
        </div>

        <div class="form-card mt-3">
            <h6 class="fw-600 mb-2"><i class="bi bi-telephone me-2 text-primary"></i>Kontak Desa</h6>
            <p class="text-muted mb-0" style="font-size:.8rem; line-height:1.8;">
                <strong>Kantor Desa Benayah</strong><br>
                Kec. Pusako, Kab. Siak<br>
                Senin–Jumat: 08.00–15.00 WIB
            </p>
        </div>
    </div>
</div>
@endsection
