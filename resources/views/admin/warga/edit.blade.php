@extends('layouts.app')

@section('title', 'Edit Data Warga')
@section('page-title', 'Edit Data Warga')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.warga.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-700">Edit Data: {{ $warga->nama_lengkap }}</h5>
</div>

<form method="POST" action="{{ route('admin.warga.update', $warga) }}" novalidate>
    @csrf @method('PUT')

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="form-card mb-3">
        <h6 class="fw-600 mb-3" style="font-size:.9rem; color: var(--primary);">
            <i class="bi bi-house-door me-2"></i>Data Kartu Keluarga
        </h6>
        <div class="mb-3">
            <label class="form-label">Kartu Keluarga <span class="text-danger">*</span></label>
            <select name="kartu_keluarga_id" class="form-select @error('kartu_keluarga_id') is-invalid @enderror">
                <option value="">-- Pilih KK --</option>
                @foreach($kartuKeluargas as $kk)
                    <option value="{{ $kk->id }}" {{ (old('kartu_keluarga_id', $warga->kartu_keluarga_id) == $kk->id) ? 'selected' : '' }}>
                        {{ $kk->no_kk }} — {{ $kk->kepala_keluarga }}
                    </option>
                @endforeach
            </select>
            @error('kartu_keluarga_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-card mb-3">
        <h6 class="fw-600 mb-3" style="font-size:.9rem; color: var(--primary);">
            <i class="bi bi-person-badge me-2"></i>Data Identitas
        </h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NIK <span class="text-danger">*</span></label>
                <input type="text" name="nik" maxlength="16" inputmode="numeric"
                       class="form-control @error('nik') is-invalid @enderror"
                       value="{{ old('nik', $warga->nik) }}" pattern="\d{16}">
                @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap"
                       class="form-control @error('nama_lengkap') is-invalid @enderror"
                       value="{{ old('nama_lengkap', $warga->nama_lengkap) }}">
                @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="tempat_lahir"
                       class="form-control @error('tempat_lahir') is-invalid @enderror"
                       value="{{ old('tempat_lahir', $warga->tempat_lahir) }}">
                @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_lahir"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror"
                       max="{{ date('Y-m-d') }}"
                       value="{{ old('tanggal_lahir', $warga->tanggal_lahir->format('Y-m-d')) }}">
                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="Laki-laki" {{ old('jenis_kelamin', $warga->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $warga->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="form-card mb-3">
        <h6 class="fw-600 mb-3" style="font-size:.9rem; color: var(--primary);">
            <i class="bi bi-info-circle me-2"></i>Data Tambahan
        </h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Agama <span class="text-danger">*</span></label>
                <select name="agama" class="form-select @error('agama') is-invalid @enderror">
                    @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agama)
                        <option value="{{ $agama }}" {{ old('agama', $warga->agama) === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                    @endforeach
                </select>
                @error('agama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Pendidikan Terakhir <span class="text-danger">*</span></label>
                <select name="pendidikan" class="form-select @error('pendidikan') is-invalid @enderror">
                    @foreach(['Tidak/Belum Sekolah','SD/Sederajat','SMP/Sederajat','SMA/Sederajat','Diploma','Sarjana','Pascasarjana'] as $pendidikan)
                        <option value="{{ $pendidikan }}" {{ old('pendidikan', $warga->pendidikan) === $pendidikan ? 'selected' : '' }}>{{ $pendidikan }}</option>
                    @endforeach
                </select>
                @error('pendidikan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Status Perkawinan <span class="text-danger">*</span></label>
                <select name="status_perkawinan" class="form-select @error('status_perkawinan') is-invalid @enderror">
                    @foreach(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati'] as $status)
                        <option value="{{ $status }}" {{ old('status_perkawinan', $warga->status_perkawinan) === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status_perkawinan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-12">
                <label class="form-label">Pekerjaan <span class="text-danger">*</span></label>
                <input type="text" name="pekerjaan"
                       class="form-control @error('pekerjaan') is-invalid @enderror"
                       value="{{ old('pekerjaan', $warga->pekerjaan) }}">
                @error('pekerjaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        <button type="submit" class="btn btn-primary-custom px-4">
            <i class="bi bi-save me-1"></i> Perbarui Data
        </button>
    </div>
</form>
@endsection
