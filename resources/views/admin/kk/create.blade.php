@extends('layouts.app')
@section('title', 'Tambah Kartu Keluarga')
@section('page-title', 'Tambah Kartu Keluarga')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.kk.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-700">Form Tambah Kartu Keluarga</h5>
</div>

<form method="POST" action="{{ route('admin.kk.store') }}" novalidate>
    @csrf

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="form-card mb-3">
        <h6 class="fw-600 mb-3" style="font-size:.9rem; color:var(--primary);">
            <i class="bi bi-house-door me-2"></i>Data Kartu Keluarga
        </h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">No. KK (16 digit) <span class="text-danger">*</span></label>
                <input type="text" name="no_kk" maxlength="16" inputmode="numeric"
                       class="form-control @error('no_kk') is-invalid @enderror"
                       placeholder="16 digit angka" value="{{ old('no_kk') }}">
                @error('no_kk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Kepala Keluarga <span class="text-danger">*</span></label>
                <input type="text" name="kepala_keluarga"
                       class="form-control @error('kepala_keluarga') is-invalid @enderror"
                       value="{{ old('kepala_keluarga') }}">
                @error('kepala_keluarga')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-12">
                <label class="form-label">Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat" rows="2"
                          class="form-control @error('alamat') is-invalid @enderror"
                          placeholder="Nama jalan, nomor rumah...">{{ old('alamat') }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">RT <span class="text-danger">*</span></label>
                <input type="text" name="rt" maxlength="5"
                       class="form-control @error('rt') is-invalid @enderror"
                       placeholder="001" value="{{ old('rt') }}">
                @error('rt')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">RW <span class="text-danger">*</span></label>
                <input type="text" name="rw" maxlength="5"
                       class="form-control @error('rw') is-invalid @enderror"
                       placeholder="001" value="{{ old('rw') }}">
                @error('rw')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Dusun <span class="text-danger">*</span></label>
                <input type="text" name="dusun"
                       class="form-control @error('dusun') is-invalid @enderror"
                       placeholder="Contoh: Dusun Seberang" value="{{ old('dusun') }}">
                @error('dusun')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('admin.kk.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
        <button type="submit" class="btn btn-primary-custom px-4">
            <i class="bi bi-save me-1"></i> Simpan KK
        </button>
    </div>
</form>
@endsection
