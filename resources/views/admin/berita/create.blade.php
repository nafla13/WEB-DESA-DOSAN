@extends('layouts.app')
@section('title', 'Tulis Berita')
@section('page-title', 'Tulis Berita')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="mb-0 fw-700">Form Tulis Berita</h5>
</div>

<form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data" novalidate>
    @csrf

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
                    <input type="text" name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           placeholder="Masukkan judul yang menarik..." value="{{ old('judul') }}">
                    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Slug URL akan dibuat otomatis dari judul.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konten <span class="text-danger">*</span></label>
                    <textarea name="konten" id="konten" rows="12"
                              class="form-control @error('konten') is-invalid @enderror"
                              placeholder="Tulis isi berita di sini...">{{ old('konten') }}</textarea>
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
                           value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}">
                    @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Kosongkan untuk simpan sebagai Draft.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Thumbnail</label>
                    <input type="file" name="thumbnail" id="thumbnailInput" accept="image/*"
                           class="form-control @error('thumbnail') is-invalid @enderror">
                    @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <small class="text-muted">Maks. 2MB. Format: JPG, PNG, WebP.</small>
                    <div class="mt-2" id="thumbnailPreview" style="display:none;">
                        <img id="previewImg" src="" alt="Preview" style="width:100%;border-radius:8px;max-height:150px;object-fit:cover;">
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="bi bi-send me-1"></i> Publikasikan
                    </button>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Thumbnail preview
    document.getElementById('thumbnailInput').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('thumbnailPreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
