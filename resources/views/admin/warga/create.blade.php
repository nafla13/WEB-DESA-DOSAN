@extends('layouts.app')

@section('title', 'Tambah Data Warga')
@section('page-title', 'Tambah Data Warga')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.warga.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-700">Form Tambah Data Warga</h5>
</div>

<form method="POST" action="{{ route('admin.warga.store') }}" novalidate>
    @csrf

    {{-- Error Summary --}}
    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan input:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Section: Data KK --}}
    <div class="form-card mb-3">
        <h6 class="fw-600 mb-3" style="font-size:.9rem; color: var(--primary);">
            <i class="bi bi-house-door me-2"></i>Data Kartu Keluarga
        </h6>
        <div class="mb-3">
            <label for="kartu_keluarga_id" class="form-label">Nomor Kartu Keluarga <span class="text-danger">*</span></label>
            <select name="kartu_keluarga_id" id="kartu_keluarga_id"
                    class="form-select @error('kartu_keluarga_id') is-invalid @enderror">
                <option value="">-- Pilih Kartu Keluarga --</option>
                @foreach($kartuKeluargas as $kk)
                    <option value="{{ $kk->id }}" {{ old('kartu_keluarga_id') == $kk->id ? 'selected' : '' }}>
                        {{ $kk->no_kk }} — {{ $kk->kepala_keluarga }}
                    </option>
                @endforeach
            </select>
            @error('kartu_keluarga_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="text-muted">
                Belum ada KK? <a href="{{ route('admin.kk.create') }}" target="_blank">Tambah KK baru</a>
            </small>
        </div>
    </div>

    {{-- Section: Identitas --}}
    <div class="form-card mb-3">
        <h6 class="fw-600 mb-3" style="font-size:.9rem; color: var(--primary);">
            <i class="bi bi-person-badge me-2"></i>Data Identitas
        </h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
                <input type="text" name="nik" id="nik" maxlength="16" inputmode="numeric"
                       class="form-control @error('nik') is-invalid @enderror"
                       placeholder="16 digit angka" value="{{ old('nik') }}"
                       pattern="\d{16}" title="NIK harus tepat 16 digit">
                @error('nik')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted" id="nikCounter">0/16 karakter</small>
            </div>
            <div class="col-md-6">
                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" id="nama_lengkap"
                       class="form-control @error('nama_lengkap') is-invalid @enderror"
                       placeholder="Nama sesuai KTP" value="{{ old('nama_lengkap') }}">
                @error('nama_lengkap')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="tempat_lahir" id="tempat_lahir"
                       class="form-control @error('tempat_lahir') is-invalid @enderror"
                       placeholder="Kota/Kabupaten" value="{{ old('tempat_lahir') }}">
                @error('tempat_lahir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror"
                       max="{{ date('Y-m-d') }}" value="{{ old('tanggal_lahir') }}">
                @error('tanggal_lahir')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" id="jenis_kelamin"
                        class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    {{-- Section: Data Tambahan --}}
    <div class="form-card mb-3">
        <h6 class="fw-600 mb-3" style="font-size:.9rem; color: var(--primary);">
            <i class="bi bi-info-circle me-2"></i>Data Tambahan
        </h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label for="agama" class="form-label">Agama <span class="text-danger">*</span></label>
                <select name="agama" id="agama" class="form-select @error('agama') is-invalid @enderror">
                    <option value="">-- Pilih Agama --</option>
                    @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agama)
                        <option value="{{ $agama }}" {{ old('agama') === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                    @endforeach
                </select>
                @error('agama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="pendidikan" class="form-label">Pendidikan Terakhir <span class="text-danger">*</span></label>
                <select name="pendidikan" id="pendidikan" class="form-select @error('pendidikan') is-invalid @enderror">
                    <option value="">-- Pilih Pendidikan --</option>
                    @foreach(['Tidak/Belum Sekolah','SD/Sederajat','SMP/Sederajat','SMA/Sederajat','Diploma','Sarjana','Pascasarjana'] as $pendidikan)
                        <option value="{{ $pendidikan }}" {{ old('pendidikan') === $pendidikan ? 'selected' : '' }}>{{ $pendidikan }}</option>
                    @endforeach
                </select>
                @error('pendidikan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="status_perkawinan" class="form-label">Status Perkawinan <span class="text-danger">*</span></label>
                <select name="status_perkawinan" id="status_perkawinan" class="form-select @error('status_perkawinan') is-invalid @enderror">
                    <option value="">-- Pilih Status --</option>
                    @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $status)
                        <option value="{{ $status }}" {{ old('status_perkawinan') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status_perkawinan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-12">
                <label for="pekerjaan" class="form-label">Pekerjaan <span class="text-danger">*</span></label>
                <input type="text" name="pekerjaan" id="pekerjaan"
                       class="form-control @error('pekerjaan') is-invalid @enderror"
                       placeholder="Contoh: Petani, PNS, Wiraswasta, dll." value="{{ old('pekerjaan') }}">
                @error('pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        <button type="submit" class="btn btn-primary-custom px-4">
            <i class="bi bi-save me-1"></i> Simpan Data Warga
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // NIK character counter
    const nikInput = document.getElementById('nik');
    const nikCounter = document.getElementById('nikCounter');
    nikInput?.addEventListener('input', function() {
        const len = this.value.length;
        nikCounter.textContent = len + '/16 karakter';
        nikCounter.style.color = len === 16 ? '#1a6b3c' : (len > 16 ? '#ef4444' : '#6b7280');
        // Only allow digits
        this.value = this.value.replace(/\D/g, '').slice(0, 16);
    });
</script>
@endpush
