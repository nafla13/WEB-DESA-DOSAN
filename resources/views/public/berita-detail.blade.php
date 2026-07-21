@extends('public.layout')
@section('title', $berita->judul)
@section('meta-desc', $berita->excerpt)

@push('styles')
<style>
    /* Article Header Banner */
    .article-header {
        background: linear-gradient(135deg, #070f1e 0%, #0b192c 60%, #1e3a8a 100%);
        padding: 4rem 0 3rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .article-header::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .article-category-badge {
        display: inline-block;
        background: rgba(96,165,250,.25);
        color: #93c5fd;
        font-size: .75rem; font-weight: 700;
        padding: .3rem .9rem; border-radius: 100px;
        letter-spacing: .5px; text-transform: uppercase;
        margin-bottom: 1rem;
    }
    .article-header h1 {
        font-size: clamp(1.5rem, 4vw, 2.4rem);
        font-weight: 900; line-height: 1.3;
        text-shadow: 0 2px 8px rgba(0,0,0,.2);
    }
    .article-meta { font-size: .85rem; color: rgba(255,255,255,.75); }
    .article-meta i { color: #60a5fa; }

    /* Thumbnail */
    .thumbnail-wrapper {
        max-width: 800px; margin: -2rem auto 0;
        position: relative; z-index: 10;
        padding: 0 1rem;
    }
    .thumbnail-wrapper img {
        width: 100%; height: 380px; object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }

    /* Article Body */
    .article-content-wrapper {
        max-width: 800px; margin: 0 auto;
        padding: 2.5rem 1rem 4rem;
    }
    .article-body {
        font-size: 1.05rem; line-height: 1.9; color: #374151;
        background: #fff; border-radius: 16px;
        padding: 2rem 2.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
    }
    .article-body p { margin-bottom: 1.25rem; }
    .article-body h2, .article-body h3 { color: #0b192c; font-weight: 700; }

    /* Share buttons */
    .share-section {
        background: #fff; border-radius: 16px;
        padding: 1.25rem 1.5rem; margin-top: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
    }
    .share-section span { font-size: .85rem; font-weight: 600; color: #374151; }
    .btn-share {
        display: inline-flex; align-items: center; gap: .4rem;
        padding: .4rem 1rem; border-radius: 8px;
        font-size: .82rem; font-weight: 600;
        text-decoration: none; transition: opacity .2s;
    }
    .btn-share:hover { opacity: .85; }
    .btn-share-fb  { background: #1877f2; color: #fff; }
    .btn-share-wa  { background: #25d366; color: #fff; }
    .btn-share-tw  { background: #1da1f2; color: #fff; }
    .btn-copy      { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }

    /* Related News */
    .related-section { background: #f8fafc; padding: 2.5rem 0 4rem; }
    .related-card {
        background: #fff; border-radius: 14px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.07);
        transition: transform .2s, box-shadow .2s;
        text-decoration: none; display: block;
        height: 100%;
    }
    .related-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(0,0,0,.12); }
    .related-card img { width: 100%; height: 140px; object-fit: cover; display: block; }
    .related-card-no-img {
        width: 100%; height: 140px;
        background: linear-gradient(135deg, #0b192c, #2563eb);
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; color: rgba(255,255,255,.5);
    }
    .related-card-body { padding: .9rem 1rem; }
    .related-card-title {
        font-size: .88rem; font-weight: 700; color: #0b192c;
        line-height: 1.4; margin-bottom: .3rem;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .related-card-date {
        font-size: .75rem; color: #64748b;
        display: flex; align-items: center; gap: .3rem;
    }
    .date-badge-sm {
        display: inline-block;
        background: #1e3a8a; color: #fff;
        border-radius: 6px; padding: .2rem .5rem;
        font-size: .7rem; font-weight: 700; text-align: center;
    }
</style>
@endpush

@section('content')

{{-- Article Header --}}
<div class="article-header">
    <div class="container position-relative" style="z-index:2; max-width:800px;">
        <a href="{{ route('publik.berita') }}" class="d-inline-flex align-items-center gap-1 mb-3"
           style="color:rgba(255,255,255,.8); text-decoration:none; font-size:.82rem; transition:color .2s;"
           onmouseover="this.style.color='#60a5fa'" onmouseout="this.style.color='rgba(255,255,255,.8)'">
            <i class="bi bi-arrow-left"></i> Kembali ke Berita
        </a>
        <div class="article-category-badge"><i class="bi bi-newspaper me-1"></i>Berita Desa</div>
        <h1>{{ $berita->judul }}</h1>
        <div class="d-flex align-items-center gap-4 mt-3 article-meta flex-wrap">
            <span><i class="bi bi-person-circle me-1"></i>{{ $berita->user->name ?? 'Administrator' }}</span>
            <span><i class="bi bi-calendar3 me-1"></i>{{ $berita->published_at->isoFormat('D MMMM YYYY') }}</span>
            <span><i class="bi bi-clock me-1"></i>{{ $berita->published_at->format('H:i') }} WIB</span>
        </div>
    </div>
</div>

{{-- Thumbnail --}}
@if($berita->thumbnail)
<div class="thumbnail-wrapper">
    <img src="{{ $berita->thumbnail_url }}" alt="{{ $berita->judul }}">
</div>
@endif

{{-- Article Content --}}
<div class="article-content-wrapper" style="{{ $berita->thumbnail ? 'padding-top: 3rem;' : '' }}">
    <div class="article-body">
        {!! nl2br(e($berita->konten)) !!}
    </div>

    {{-- Share Buttons --}}
    <div class="share-section">
        <span><i class="bi bi-share-fill me-1 text-primary"></i>Bagikan:</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
           target="_blank" class="btn-share btn-share-fb">
            <i class="bi bi-facebook"></i> Facebook
        </a>
        <a href="https://wa.me/?text={{ urlencode($berita->judul . ' — ' . request()->url()) }}"
           target="_blank" class="btn-share btn-share-wa">
            <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($berita->judul) }}"
           target="_blank" class="btn-share btn-share-tw">
            <i class="bi bi-twitter-x"></i> Twitter/X
        </a>
        <button onclick="navigator.clipboard.writeText(window.location.href).then(()=>this.textContent='✓ Disalin!')"
                class="btn-share btn-copy" style="cursor:pointer; border:none;">
            <i class="bi bi-link-45deg"></i> Salin Link
        </button>
    </div>
</div>

{{-- Related News --}}
@if($relatedBerita->isNotEmpty())
<section class="related-section">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-3" style="max-width:800px; margin:0 auto 1.5rem;">
            <div>
                <h5 class="fw-700 mb-0" style="color:#0b192c;">Berita Lainnya</h5>
                <div style="width:40px; height:3px; background:#2563eb; border-radius:2px; margin-top:.4rem;"></div>
            </div>
            <a href="{{ route('publik.berita') }}"
               style="font-size:.85rem; color:#1e3a8a; text-decoration:none; font-weight:600;">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3" style="max-width:800px; margin:0 auto;">
            @foreach($relatedBerita as $related)
            <div class="col-md-6">
                <a href="{{ route('berita.show', $related->slug) }}" class="related-card">
                    @if($related->thumbnail)
                        <img src="{{ $related->thumbnail_url }}" alt="{{ $related->judul }}"
                             onerror="this.parentNode.innerHTML='<div class=\'related-card-no-img\'><i class=\'bi bi-newspaper\'></i></div>'">
                    @else
                        <div class="related-card-no-img"><i class="bi bi-newspaper"></i></div>
                    @endif
                    <div class="related-card-body">
                        <div class="related-card-title">{{ $related->judul }}</div>
                        <div class="related-card-date">
                            <span class="date-badge-sm">{{ $related->published_at->format('d M') }}</span>
                            {{ $related->published_at->format('Y') }}
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
