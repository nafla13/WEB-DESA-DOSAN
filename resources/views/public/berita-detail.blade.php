<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $berita->excerpt }}">
    <meta property="og:title" content="{{ $berita->judul }} — Desa Dosan">
    <meta property="og:description" content="{{ $berita->excerpt }}">
    @if($berita->thumbnail)
    <meta property="og:image" content="{{ $berita->thumbnail_url }}">
    @endif
    <title>{{ $berita->judul }} — Desa Dosan</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy-dark: #0b192c;
            --navy-main: #1e3a8a;
            --navy-accent: #2563eb;
            --navy-light: #eff6ff;
            --navy-pale:  #f8fafc;
        }
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: #f8fafc; margin: 0; }

        /* ── Navbar (konsisten dengan index) ── */
        .top-bar {
            background: #070f1e;
            padding: .3rem 0;
            font-size: .75rem;
            color: rgba(255,255,255,.7);
        }
        .main-nav {
            background: #0b192c;
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 2px 12px rgba(0,0,0,.3);
        }
        .main-nav .brand-text { font-size: 1rem; font-weight: 800; color: #fff; line-height: 1.1; }
        .main-nav .brand-sub  { font-size: .68rem; color: rgba(255,255,255,.65); }
        .main-nav .nav-link {
            color: rgba(255,255,255,.85) !important;
            font-size: .875rem; font-weight: 500;
            padding: .6rem 1rem !important;
            border-bottom: 2px solid transparent;
            transition: all .2s;
        }
        .main-nav .nav-link:hover { color: #fff !important; border-bottom-color: #60a5fa; }
        .btn-nav-masuk {
            background: #fff; color: #0b192c !important;
            border-radius: 6px; font-weight: 700 !important;
            padding: .4rem 1.1rem !important; font-size: .85rem !important;
            border-bottom: none !important; transition: background .2s;
        }
        .btn-nav-masuk:hover { background: #eff6ff !important; }
        .navbar-toggler { border-color: rgba(255,255,255,.4); }
        .navbar-toggler-icon { filter: brightness(0) invert(1); }
        .nav-brand-logo {
            width: 44px; height: 44px; border-radius: 50%;
            border: 2px solid rgba(255,255,255,.3);
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; flex-shrink: 0;
        }

        /* ── Article Header ── */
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

        /* ── Thumbnail ── */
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

        /* ── Article Body ── */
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
        .article-body h2, .article-body h3 { color: var(--g2); font-weight: 700; }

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

        /* ── Related News ── */
        .related-section { background: #f5f5f5; padding: 2.5rem 0 4rem; }
        .related-card {
            background: #fff; border-radius: 14px; overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            text-decoration: none; display: block;
        }
        .related-card:hover { transform: translateY(-4px); box-shadow: 0 10px 28px rgba(0,0,0,.12); }
        .related-card img { width: 100%; height: 140px; object-fit: cover; display: block; }
        .related-card-no-img {
            width: 100%; height: 140px;
            background: linear-gradient(135deg, var(--g2), var(--g4));
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: rgba(255,255,255,.5);
        }
        .related-card-body { padding: .9rem 1rem; }
        .related-card-title {
            font-size: .88rem; font-weight: 700; color: #1a1a1a;
            line-height: 1.4; margin-bottom: .3rem;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .related-card-date {
            font-size: .75rem; color: #9ca3af;
            display: flex; align-items: center; gap: .3rem;
        }
        .date-badge-sm {
            display: inline-block;
            background: var(--g4); color: #fff;
            border-radius: 6px; padding: .2rem .5rem;
            font-size: .7rem; font-weight: 700; text-align: center;
        }

        /* ── Footer ── */
        .site-footer { background: var(--g1); color: rgba(255,255,255,.75); padding: 2rem 0 0; }
        .site-footer h5 { color: #fff; font-weight: 700; margin-bottom: .75rem; font-size: .95rem; }
        .site-footer a { color: rgba(255,255,255,.65); text-decoration: none; transition: color .2s; }
        .site-footer a:hover { color: #a5d6a7; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            padding: 1rem 0;
            margin-top: 2rem;
            font-size: .78rem; color: rgba(255,255,255,.5);
            text-align: center;
        }
    </style>
</head>
<body>

{{-- Top Bar --}}
<div class="top-bar d-none d-md-block">
    <div class="container d-flex justify-content-between">
        <span><i class="bi bi-geo-alt-fill me-1"></i>Desa Dosan, Kecamatan Pusako, Kabupaten Siak, Riau</span>
        <span><i class="bi bi-clock me-1"></i>{{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>
    </div>
</div>

{{-- Main Navbar --}}
<nav class="main-nav navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('home') }}">
            <img src="{{ asset('img/logo-inti.png') }}" alt="Logo Desa Dosan" style="height: 42px; width: auto; object-fit: contain;">
            <div>
                <div class="brand-text">Desa Dosan</div>
                <div class="brand-sub">Kec. Pusako · Kab. Siak</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-house-fill me-1"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#profil">Profil Desa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}#berita">Berita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#layanan">Layanan</a>
                </li>
                <li class="nav-item ms-lg-2">
                    @auth
                        <a class="nav-link btn-nav-masuk"
                           href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    @else
                        <a class="nav-link btn-nav-masuk" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Article Header --}}
<div class="article-header">
    <div class="container position-relative" style="z-index:2; max-width:800px;">
        <a href="{{ route('home') }}#berita" class="d-inline-flex align-items-center gap-1 mb-3"
           style="color:rgba(255,255,255,.7); text-decoration:none; font-size:.82rem; transition:color .2s;"
           onmouseover="this.style.color='#a5d6a7'" onmouseout="this.style.color='rgba(255,255,255,.7)'">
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
        <span><i class="bi bi-share-fill me-1" style="color:var(--g2);"></i>Bagikan:</span>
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
                <h5 class="fw-700 mb-0" style="color:var(--g2);">Berita Lainnya</h5>
                <div style="width:40px; height:3px; background:var(--g4); border-radius:2px; margin-top:.4rem;"></div>
            </div>
            <a href="{{ route('home') }}#berita"
               style="font-size:.85rem; color:var(--g2); text-decoration:none; font-weight:600;">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3" style="max-width:800px; margin:0 auto;">
            @foreach($relatedBerita as $related)
            <div class="col-md-4">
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

{{-- Footer --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5><img src="{{ asset('img/logo-inti.png') }}" alt="Logo Desa Dosan" style="height: 28px; width: auto; object-fit: contain;" class="me-2">Desa Dosan</h5>
                <p style="font-size:.875rem;">Portal resmi Pemerintah Desa Dosan, Kecamatan Pusako, Kabupaten Siak, Provinsi Riau.</p>
            </div>
            <div class="col-lg-4">
                <h5>Navigasi Cepat</h5>
                <ul style="list-style:none; padding:0; font-size:.875rem;">
                    <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right me-1"></i>Beranda</a></li>
                    <li><a href="{{ route('home') }}#berita"><i class="bi bi-chevron-right me-1"></i>Berita Desa</a></li>
                    <li><a href="{{ route('home') }}#layanan"><i class="bi bi-chevron-right me-1"></i>Layanan</a></li>
                    <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right me-1"></i>Portal Warga</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5>Kontak</h5>
                <ul style="list-style:none; padding:0; font-size:.875rem;">
                    <li class="mb-1"><i class="bi bi-geo-alt-fill me-2" style="color:#a5d6a7;"></i>Desa Dosan, Kec. Pusako</li>
                    <li class="mb-1"><i class="bi bi-telephone-fill me-2" style="color:#a5d6a7;"></i>(0761) 123-456</li>
                    <li><i class="bi bi-envelope-fill me-2" style="color:#a5d6a7;"></i>desadosan@siak.go.id</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} Pemerintah Desa Dosan &mdash; Sistem Informasi Desa
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Smooth back navigation
    window.addEventListener('scroll', () => {
        const nav = document.querySelector('.main-nav');
        nav.style.boxShadow = window.scrollY > 50
            ? '0 4px 20px rgba(0,0,0,.35)'
            : '0 2px 12px rgba(0,0,0,.3)';
    });
</script>
</body>
</html>
