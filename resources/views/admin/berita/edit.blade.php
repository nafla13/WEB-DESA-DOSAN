@extends('layouts.app')
@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="mb-0 fw-700">Edit Berita</h5>
</div>

<form method="POST" action="{{ route('admin.berita.update', $berita) }}" enctype="multipart/form-data" novalidate>
    @csrf @method('PUT')

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <div class="form-card mb-3">
                <div class="mb-3">
                    <label class="form-label">Judul Berita <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul', $berita->judul) }}">
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Konten <span class="text-danger">*</span></label>
                    <textarea name="konten" rows="12" class="form-control @error('konten') is-invalid @enderror">{{ old('konten', $berita->konten) }}</textarea>
                    @error('konten')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-card mb-3">
                <h6 class="fw-600 mb-3" style="font-size:.875rem; color:var(--primary);">
                    <i class="bi bi-gear me-2"></i>Pengaturan
                </h6>
                <div class="mb-3">
                    <label class="form-label">Tanggal Publikasi</label>
                    <input type="datetime-local" name="published_at"
                           class="form-control @error('published_at') is-invalid @enderror"
                           value="{{ old('published_at', $berita->published_at?->format('Y-m-d\TH:i')) }}">
                    @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Ganti Thumbnail</label>
                    @if($berita->thumbnail)
                        <div class="mb-2">
                            <img src="{{ $berita->thumbnail_url }}" alt="Thumbnail saat ini"
                                 style="width:100%;border-radius:8px;max-height:120px;object-fit:cover;">
                            <small class="text-muted d-block mt-1">Thumbnail saat ini. Upload baru untuk mengganti.</small>
                        </div>
                    @endif
                    <input type="file" name="thumbnail" accept="image/*"
                           class="form-control @error('thumbnail') is-invalid @enderror">
                    @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-save me-1"></i>Perbarui</button>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
