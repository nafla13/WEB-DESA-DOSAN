@extends('public.layout')
@section('title', 'Berita Desa')
@section('meta-desc', 'Berita dan informasi terkini Desa Benayah, Kecamatan Pusako, Kabupaten Siak.')

@section('content')

{{-- Banner --}}
<div class="page-banner">
    <div class="container position-relative" style="z-index:2;">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,.65);text-decoration:none;">Beranda</a></li>
                <li class="breadcrumb-item active">Berita Desa</li>
            </ol>
        </nav>
        <h1 class="mb-1">Berita & Informasi</h1>
        <p style="color:rgba(255,255,255,.75);margin:0;font-size:.92rem;">
            Kabar terkini seputar Desa Benayah
        </p>
    </div>
</div>

<section class="section">
    <div class="container">

        {{-- Search Bar --}}
        <form method="GET" class="mb-4">
            <div class="input-group" style="max-width:480px;">
                <span class="input-group-text" style="background:#fff;border-color:#e5e7eb;border-radius:10px 0 0 10px;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control"
                       style="border-color:#e5e7eb;border-left:none;font-size:.9rem;"
                       placeholder="Cari berita..." value="{{ request('search') }}">
                <button type="submit" class="btn"
                        style="background:var(--g2);color:#fff;border-radius:0 10px 10px 0;font-weight:600;font-size:.88rem;padding:.5rem 1.25rem;">
                    Cari
                </button>
                @if(request('search'))
                <a href="{{ route('publik.berita') }}" class="btn btn-outline-secondary ms-2" style="border-radius:10px;">Reset</a>
                @endif
            </div>
        </form>

        @if(request('search'))
        <div class="mb-3" style="font-size:.88rem;color:#6b7280;">
            Menampilkan hasil pencarian untuk: <strong>"{{ request('search') }}"</strong>
            — {{ $beritas->total() }} artikel ditemukan
        </div>
        @endif

        {{-- Grid Berita --}}
        @if($beritas->isNotEmpty())
        <div class="row g-3 mb-4">
            @foreach($beritas as $berita)
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('berita.show', $berita->slug) }}" class="text-decoration-none d-block h-100">
                    <div class="berita-card">
                        @if($berita->thumbnail)
                            <img src="{{ $berita->thumbnail_url }}" alt="{{ $berita->judul }}">
                        @else
                            <div class="berita-card-no-img"><i class="bi bi-newspaper"></i></div>
                        @endif
                        <div class="berita-card-body">
                            <div class="berita-card-title">{{ $berita->judul }}</div>
                            <div class="berita-card-excerpt">{{ $berita->excerpt }}</div>
                            <div class="berita-card-footer">
                                <span class="date-badge">{{ $berita->published_at->format('d M Y') }}</span>
                                <span class="ms-auto">
                                    <i class="bi bi-person me-1"></i>{{ $berita->user->name ?? 'Admin' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($beritas->hasPages())
        <div class="d-flex justify-content-center">
            {{ $beritas->links() }}
        </div>
        @endif

        @else
        <div class="content-card py-5 text-center">
            <div style="font-size:3rem;margin-bottom:1rem;">📭</div>
            <h5 style="color:#6b7280;font-weight:600;">Belum Ada Berita</h5>
            <p style="color:#9ca3af;font-size:.88rem;">
                @if(request('search'))
                    Tidak ditemukan berita dengan kata kunci tersebut.
                @else
                    Berita desa akan segera hadir. Pantau terus!
                @endif
            </p>
        </div>
        @endif
    </div>
</section>

@endsection
