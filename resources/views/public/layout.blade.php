<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta-desc', 'Portal resmi Pemerintah Desa Dosan, Kecamatan Pusako, Kabupaten Siak, Riau.')">
    <title>@yield('title', 'Beranda') — Desa Dosan</title>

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
            --gold: #f59e0b;
            --g1: #070f1e;
            --g2: #0b192c;
            --g3: #1e3a8a;
            --g4: #2563eb;
        }
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body { background: #f8fafc; margin: 0; }

        /* ── Top Bar ── */
        .pub-topbar {
            background: #070f1e;
            padding: .28rem 0;
            font-size: .72rem;
            color: rgba(255,255,255,.7);
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .pub-topbar a { color: rgba(255,255,255,.7); text-decoration: none; transition: color .15s; }
        .pub-topbar a:hover { color: #60a5fa; }

        /* ── Main Nav ── */
        .pub-nav {
            background: #0b192c;
            position: sticky; top: 0; z-index: 1000;
            box-shadow: 0 3px 16px rgba(0,0,0,.3);
            transition: box-shadow .3s;
        }
        .pub-nav.scrolled { box-shadow: 0 4px 24px rgba(0,0,0,.45); }

        .brand-logo {
            width: 46px; height: 46px; border-radius: 50%;
            background: rgba(255,255,255,.12);
            border: 2px solid rgba(255,255,255,.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; flex-shrink: 0;
        }
        .brand-name  { font-size: 1rem; font-weight: 800; color: #fff; line-height: 1.1; }
        .brand-sub   { font-size: .65rem; color: rgba(255,255,255,.65); }

        .pub-nav .nav-link {
            color: rgba(255,255,255,.85) !important;
            font-size: .875rem; font-weight: 500;
            padding: .7rem 1rem !important;
            position: relative;
            transition: color .2s;
        }
        .pub-nav .nav-link::after {
            content: '';
            position: absolute; bottom: 0; left: 50%; right: 50%;
            height: 2px; background: #60a5fa;
            transition: left .2s, right .2s;
        }
        .pub-nav .nav-link:hover,
        .pub-nav .nav-link.active-nav {
            color: #fff !important;
        }
        .pub-nav .nav-link:hover::after,
        .pub-nav .nav-link.active-nav::after { left: 1rem; right: 1rem; }

        .btn-masuk {
            display: inline-block;
            text-decoration: none;
            background: #fff; color: #0b192c !important;
            border-radius: 7px; font-weight: 700 !important;
            padding: .42rem 1.1rem !important; font-size: .83rem !important;
            border: none; transition: background .2s, transform .15s, color .2s;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
        }
        .btn-masuk:hover { background: #eff6ff !important; color: #1e3a8a !important; transform: translateY(-1px); }
        .navbar-toggler { border-color: rgba(255,255,255,.3); }
        .navbar-toggler-icon { filter: brightness(0) invert(1); }

        /* ── Page Header Banner ── */
        .page-banner {
            background: linear-gradient(135deg, #070f1e 0%, #0b192c 55%, #1e3a8a 100%);
            padding: 3rem 0 2.5rem;
            color: #fff; position: relative; overflow: hidden;
        }
        .page-banner::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4z'/%3E%3C/g%3E%3C/svg%3E");
        }
        .page-banner .breadcrumb { --bs-breadcrumb-divider-color: rgba(255,255,255,.4); font-size: .8rem; }
        .page-banner .breadcrumb-item { color: rgba(255,255,255,.7); }
        .page-banner .breadcrumb-item.active { color: #93c5fd; }
        .page-banner .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,.4); }
        .page-banner h1 { font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 900; }

        /* ── Section & Cards ── */
        .section { padding: 3rem 0; }
        .section-title {
            font-size: 1.3rem; font-weight: 800; color: #0b192c;
            margin-bottom: .4rem;
        }
        .section-underline {
            width: 44px; height: 3px;
            background: linear-gradient(90deg, #1e3a8a, #3b82f6);
            border-radius: 2px; margin-bottom: 2rem;
        }

        /* Content card */
        .content-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,.07);
            overflow: hidden;
        }

        /* Stat pills */
        .stat-pill {
            background: #eff6ff;
            border-radius: 14px;
            padding: 1.25rem 1.5rem;
            text-align: center;
            border: 1px solid #bfdbfe;
        }
        .stat-pill-value { font-size: 2rem; font-weight: 900; color: #1e3a8a; line-height: 1; }
        .stat-pill-label { font-size: .78rem; color: #475569; margin-top: .25rem; font-weight: 500; }

        /* Berita card */
        .berita-card {
            background: #fff; border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            display: flex; flex-direction: column;
            height: 100%;
        }
        .berita-card:hover { transform: translateY(-5px); box-shadow: 0 12px 28px rgba(11,25,44,.12); }
        .berita-card img { width: 100%; height: 180px; object-fit: cover; display: block; }
        .berita-card-no-img {
            width: 100%; height: 180px;
            background: linear-gradient(135deg, #0b192c, #2563eb);
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; color: rgba(255,255,255,.5);
        }
        .berita-card-body { padding: 1.1rem; flex: 1; display: flex; flex-direction: column; }
        .berita-card-title {
            font-size: .92rem; font-weight: 700; color: #0f172a;
            line-height: 1.45; margin-bottom: .5rem;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .berita-card-excerpt {
            font-size: .8rem; color: #64748b; line-height: 1.6;
            display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
            flex: 1;
        }
        .berita-card-footer {
            display: flex; align-items: center; gap: .5rem;
            margin-top: .85rem; padding-top: .75rem;
            border-top: 1px solid #f1f5f9; font-size: .75rem; color: #94a3b8;
        }
        .date-badge {
            background: #1e3a8a; color: #fff;
            border-radius: 7px; padding: .25rem .6rem;
            font-size: .72rem; font-weight: 700;
        }

        /* Layanan card */
        .layanan-card {
            background: #fff; border-radius: 16px;
            padding: 2rem 1.5rem; text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.07);
            transition: transform .2s, box-shadow .2s;
            height: 100%;
            border-bottom: 4px solid transparent;
        }
        .layanan-card:hover {
            transform: translateY(-5px); box-shadow: 0 14px 32px rgba(11,25,44,.12);
            border-bottom-color: #1e3a8a;
        }
        .layanan-icon {
            width: 64px; height: 64px; border-radius: 18px;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            color: #1e3a8a;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin: 0 auto 1rem;
        }
        .layanan-title { font-size: .95rem; font-weight: 700; color: #0b192c; margin-bottom: .4rem; }
        .layanan-desc  { font-size: .82rem; color: #64748b; line-height: 1.6; }

        /* ── Footer ── */
        .pub-footer { background: #070f1e; color: rgba(255,255,255,.7); padding: 2.5rem 0 0; }
        .pub-footer h5 { color: #fff; font-weight: 700; font-size: .95rem; margin-bottom: .85rem; }
        .pub-footer a  { color: rgba(255,255,255,.65); text-decoration: none; transition: color .2s; font-size: .85rem; }
        .pub-footer a:hover { color: #60a5fa; }
        .pub-footer ul { list-style: none; padding: 0; margin: 0; }
        .pub-footer ul li { margin-bottom: .4rem; }
        .pub-footer-bottom {
            background: rgba(0,0,0,.3);
            padding: 1rem 0; margin-top: 2rem;
            text-align: center; font-size: .75rem;
            color: rgba(255,255,255,.5);
        }
        .footer-icon { color: #3b82f6; margin-right: .4rem; }

        /* Misc */
        .badge-green { background: #eff6ff; color: #1e3a8a; font-weight: 700; }
        .text-green  { color: #1e3a8a; }
        .bg-green-soft { background: #f8fafc; }

        @media (max-width: 991.98px) {
            .page-banner { padding: 2rem 0 1.75rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Top Bar --}}
<div class="pub-topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-geo-alt-fill me-1"></i>Desa Dosan, Kec. Pusako, Kab. Siak, Riau
        </span>
        <span>
            <a href="tel:+62761123456"><i class="bi bi-telephone me-1"></i>(0761) 123-456</a>
            &nbsp;·&nbsp;
            <i class="bi bi-clock me-1"></i>Senin–Jumat: 08.00–15.00 WIB
        </span>
    </div>
</div>

{{-- Main Navbar --}}
<nav class="pub-nav navbar navbar-expand-lg" id="pubNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3 text-decoration-none" href="{{ route('home') }}">
            <img src="{{ asset('img/logo-inti.png') }}" alt="Logo Desa Dosan" style="height: 46px; width: auto; object-fit: contain;">
            <div>
                <div class="brand-name">Desa Dosan</div>
                <div class="brand-sub">Kec. Pusako · Kab. Siak</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pubNavLinks">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="pubNavLinks">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-0">
                @php
                    $pubNav = [
                        ['route' => 'home',          'label' => 'Beranda',    'icon' => 'bi-house'],
                        ['route' => 'publik.profil', 'label' => 'Profil Desa','icon' => 'bi-building'],
                        ['route' => 'publik.berita', 'label' => 'Berita',     'icon' => 'bi-newspaper'],
                        ['route' => 'publik.layanan','label' => 'Layanan',    'icon' => 'bi-grid'],
                    ];
                @endphp
                @foreach($pubNav as $item)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs($item['route']) ? 'active-nav' : '' }}"
                       href="{{ route($item['route']) }}">
                        <i class="bi {{ $item['icon'] }} me-1 d-lg-none"></i>{{ $item['label'] }}
                    </a>
                </li>
                @endforeach
                <li class="nav-item ms-lg-3">
                    @auth
                        <a class="btn-masuk"
                           href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('warga.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    @else
                        <a class="btn-masuk" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Page Content --}}
@yield('content')

{{-- Footer --}}
<footer class="pub-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset('img/logo-inti.png') }}" alt="Logo Desa Dosan" style="height: 38px; width: auto; object-fit: contain;">
                    <div>
                        <div style="font-weight:800;color:#fff;font-size:.9rem;">Desa Dosan</div>
                        <div style="font-size:.72rem;color:rgba(255,255,255,.5);">Kec. Pusako · Kab. Siak</div>
                    </div>
                </div>
                <p style="font-size:.82rem;line-height:1.7;">
                    Portal resmi Pemerintah Desa Dosan untuk layanan administrasi dan informasi masyarakat.
                </p>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5>Navigasi</h5>
                <ul>
                    <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right footer-icon"></i>Beranda</a></li>
                    <li><a href="{{ route('publik.profil') }}"><i class="bi bi-chevron-right footer-icon"></i>Profil Desa</a></li>
                    <li><a href="{{ route('publik.berita') }}"><i class="bi bi-chevron-right footer-icon"></i>Berita</a></li>
                    <li><a href="{{ route('publik.layanan') }}"><i class="bi bi-chevron-right footer-icon"></i>Layanan</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h5>Layanan Warga</h5>
                <ul>
                    <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right footer-icon"></i>Portal Warga</a></li>
                    <li><a href="{{ route('publik.layanan') }}#surat"><i class="bi bi-chevron-right footer-icon"></i>Pengajuan Surat</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-4">
                <h5>Kontak</h5>
                <ul>
                    <li><a href="#"><i class="bi bi-geo-alt footer-icon"></i>Desa Dosan, Kec. Pusako</a></li>
                    <li><a href="tel:+62761123456"><i class="bi bi-telephone footer-icon"></i>(0761) 123-456</a></li>
                    <li><a href="mailto:desadosan@siak.go.id"><i class="bi bi-envelope footer-icon"></i>desadosan@siak.go.id</a></li>
                    <li><span style="font-size:.82rem;"><i class="bi bi-clock footer-icon"></i>Senin–Jumat 08.00–15.00</span></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="pub-footer-bottom">
        &copy; {{ date('Y') }} Pemerintah Desa Dosan &mdash; Sistem Informasi Desa
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar shadow on scroll
    window.addEventListener('scroll', () => {
        document.getElementById('pubNav').classList.toggle('scrolled', window.scrollY > 30);
    });
</script>
@stack('scripts')
</body>
</html>
