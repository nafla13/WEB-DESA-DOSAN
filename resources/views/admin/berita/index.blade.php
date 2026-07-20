@extends('layouts.app')
@section('title', 'Manajemen Berita')
@section('page-title', 'Manajemen Berita')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Manajemen Berita</h5>
        <small class="text-muted">Total: {{ $beritas->total() }} artikel</small>
    </div>
    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary-custom d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tulis Berita Baru
    </a>
</div>

{{-- Search Filter --}}
<div class="form-card mb-4 p-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-9">
            <label class="form-label" style="font-size:.8rem;">Cari Judul</label>
            <div class="input-group">
                <span class="input-group-text" style="border-radius:8px 0 0 8px;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control"
                       placeholder="Ketik judul berita..."
                       value="{{ request('search') }}"
                       style="border-radius:0 8px 8px 0;">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-fill">Cari</button>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

{{-- Berita Grid --}}
<div class="row g-3">
    @forelse($beritas as $berita)
    <div class="col-md-6 col-lg-4">
        <div class="h-100" style="background:#fff;border-radius:16px;overflow:hidden;
                    box-shadow:0 2px 8px rgba(0,0,0,.06);transition:transform .2s,box-shadow .2s;"
             onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 28px rgba(0,0,0,.12)'"
             onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(0,0,0,.06)'">

            {{-- Thumbnail --}}
            <div style="height:170px;overflow:hidden;position:relative;background:#f0f4f0;">
                <img src="{{ $berita->thumbnail_url }}" alt="{{ $berita->judul }}"
                     style="width:100%;height:100%;object-fit:cover;display:block;"
                     onerror="this.parentNode.innerHTML='<div style=\'width:100%;height:100%;background:linear-gradient(135deg,#2e7d32,#43a047);display:flex;align-items:center;justify-content:center;font-size:2.5rem;\'>📰</div>'">

                {{-- Status Badge Overlay --}}
                <div style="position:absolute;top:.6rem;left:.6rem;">
                    @if($berita->published_at)
                        <span class="badge"
                              style="background:rgba(16,185,129,.9);backdrop-filter:blur(4px);font-size:.72rem;padding:.3rem .7rem;">
                            <i class="bi bi-check-circle me-1"></i>Published
                        </span>
                    @else
                        <span class="badge"
                              style="background:rgba(245,158,11,.9);backdrop-filter:blur(4px);color:#fff;font-size:.72rem;padding:.3rem .7rem;">
                            <i class="bi bi-pencil me-1"></i>Draft
                        </span>
                    @endif
                </div>
            </div>

            {{-- Card Body --}}
            <div class="p-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div style="width:24px;height:24px;border-radius:6px;background:#e8f5e9;
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-person" style="font-size:.7rem;color:#2e7d32;"></i>
                    </div>
                    <small class="text-muted" style="font-size:.78rem;">{{ $berita->user->name ?? 'Admin' }}</small>
                    <small class="text-muted ms-auto" style="font-size:.75rem;">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $berita->published_at?->format('d M Y') ?? 'Draft' }}
                    </small>
                </div>

                <h6 class="fw-700 mb-2" style="font-size:.9rem;line-height:1.45;color:#111827;
                            display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    {{ $berita->judul }}
                </h6>

                <p class="text-muted mb-3" style="font-size:.8rem;line-height:1.55;
                           display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    {{ $berita->excerpt }}
                </p>

                {{-- Actions --}}
                <div class="d-flex gap-2 pt-2" style="border-top:1px solid #f0f4f0;">
                    @if($berita->published_at)
                    <a href="{{ route('berita.show', $berita->slug) }}" target="_blank"
                       class="btn btn-sm" style="background:#f0fdf4;color:#15803d;border-radius:7px;font-weight:600;font-size:.78rem;">
                        <i class="bi bi-eye me-1"></i>Lihat
                    </a>
                    @endif
                    <a href="{{ route('admin.berita.edit', $berita) }}"
                       class="btn btn-sm" style="background:#dbeafe;color:#1e40af;border-radius:7px;font-weight:600;font-size:.78rem;">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <button type="button" class="btn btn-sm ms-auto"
                            style="background:#fef2f2;color:#dc2626;border-radius:7px;font-weight:600;font-size:.78rem;"
                            data-delete-url="{{ route('admin.berita.destroy', $berita) }}"
                            data-delete-title="Hapus Berita?"
                            data-delete-msg="Artikel &quot;{{ addslashes(Str::limit($berita->judul, 50)) }}&quot; akan dihapus secara permanen.">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @empty
    <div class="col-12">
        <div class="form-card">
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-newspaper"></i></div>
                <h6>Belum Ada Berita</h6>
                <p>Mulai tulis berita pertama untuk Desa Benayah.</p>
                <a href="{{ route('admin.berita.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-plus-lg me-1"></i>Tulis Berita
                </a>
            </div>
        </div>
    </div>
    @endforelse
</div>

@if($beritas->hasPages())
    <div class="mt-4">{{ $beritas->links() }}</div>
@endif
@endsection
