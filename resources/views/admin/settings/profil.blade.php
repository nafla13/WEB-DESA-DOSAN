@extends('layouts.app')
@section('title', 'Pengaturan Profil Desa')
@section('page-title', 'Profil Desa')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Profil Desa</h5>
        <small class="text-muted">Kelola informasi identitas dan sejarah desa</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('publik.profil') }}" target="_blank"
           class="btn btn-sm d-flex align-items-center gap-2"
           style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;border-radius:8px;font-weight:600;">
            <i class="bi bi-eye"></i> Lihat Publik
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.settings.profil.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Identitas Desa --}}
        <div class="col-lg-8">
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-4" style="font-size:.95rem;color:var(--primary);border-bottom:2px solid #e8f5e9;padding-bottom:.75rem;">
                    <i class="bi bi-building me-2"></i>Identitas Desa
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Desa <span class="text-danger">*</span></label>
                        <input type="text" name="nama_desa" class="form-control @error('nama_desa') is-invalid @enderror"
                               value="{{ old('nama_desa', $setting['nama_desa']) }}" placeholder="Contoh: Desa Benayah">
                        @error('nama_desa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" name="kecamatan" class="form-control @error('kecamatan') is-invalid @enderror"
                               value="{{ old('kecamatan', $setting['kecamatan']) }}" placeholder="Contoh: Pusako">
                        @error('kecamatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kabupaten <span class="text-danger">*</span></label>
                        <input type="text" name="kabupaten" class="form-control @error('kabupaten') is-invalid @enderror"
                               value="{{ old('kabupaten', $setting['kabupaten']) }}" placeholder="Contoh: Siak">
                        @error('kabupaten')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                        <input type="text" name="provinsi" class="form-control @error('provinsi') is-invalid @enderror"
                               value="{{ old('provinsi', $setting['provinsi']) }}" placeholder="Contoh: Riau">
                        @error('provinsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kode Pos</label>
                        <input type="text" name="kode_pos" class="form-control"
                               value="{{ old('kode_pos', $setting['kode_pos']) }}" placeholder="Contoh: 28882">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Telepon Kantor</label>
                        <input type="text" name="telepon" class="form-control"
                               value="{{ old('telepon', $setting['telepon']) }}" placeholder="Contoh: 0811-xxxx-xxxx">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email Resmi</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $setting['email']) }}" placeholder="desa@benayah.id">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Website</label>
                        <input type="url" name="website" class="form-control"
                               value="{{ old('website', $setting['website']) }}" placeholder="https://benayah.desa.id">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat Kantor Desa</label>
                        <textarea name="alamat_kantor" class="form-control" rows="2"
                                  placeholder="Jl. Utama No. 1, Desa Benayah...">{{ old('alamat_kantor', $setting['alamat_kantor']) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Sejarah Desa --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-4" style="font-size:.95rem;color:var(--primary);border-bottom:2px solid #e8f5e9;padding-bottom:.75rem;">
                    <i class="bi bi-book me-2"></i>Sejarah Desa
                </h6>
                <textarea name="sejarah" class="form-control" rows="8"
                          placeholder="Tulis sejarah dan latar belakang desa...">{{ old('sejarah', $setting['sejarah']) }}</textarea>
                <small class="text-muted">Teks ini akan ditampilkan di halaman Profil Desa publik.</small>
            </div>
        </div>

        {{-- Logo + Aksi --}}
        <div class="col-lg-4">
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-4" style="font-size:.95rem;color:var(--primary);border-bottom:2px solid #e8f5e9;padding-bottom:.75rem;">
                    <i class="bi bi-image me-2"></i>Logo Desa
                </h6>
                @if($setting['logo'])
                    <div class="mb-3 text-center">
                        <img src="{{ asset('storage/' . $setting['logo']) }}" alt="Logo"
                             style="max-width:120px;max-height:120px;object-fit:contain;border-radius:12px;border:2px solid #e8f5e9;padding:8px;">
                    </div>
                @endif
                <input type="file" name="logo" accept="image/*" class="form-control" id="logoInput">
                <small class="text-muted d-block mt-1">Format: PNG, JPG, WebP. Maks 2MB.</small>
                <div id="logoPreview" class="mt-2 text-center" style="display:none;">
                    <img id="logoPreviewImg" src="" alt="Preview" style="max-width:100px;border-radius:8px;">
                </div>
            </div>

            <div class="form-card">
                <h6 class="fw-700 mb-3" style="font-size:.95rem;">Navigasi Pengaturan</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.settings.visi-misi') }}"
                       class="btn btn-outline-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-bullseye"></i> Visi &amp; Misi
                    </a>
                    <a href="{{ route('admin.settings.struktur') }}"
                       class="btn btn-outline-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-diagram-3"></i> Struktur Organisasi
                    </a>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>

    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('logoInput')?.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('logoPreviewImg').src = e.target.result;
            document.getElementById('logoPreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
