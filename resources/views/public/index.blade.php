@extends('public.layout')
@section('title', 'Beranda')
@section('meta-desc', 'Portal resmi Pemerintah Desa Dosan. Informasi desa, berita terkini, dan layanan administrasi warga.')

@section('content')

{{-- ══ HERO ══ --}}
<section style="background: linear-gradient(145deg, #070f1e 0%, #0b192c 50%, #1e3a8a 85%, #0f172a 100%);
                min-height: 72vh; display: flex; align-items: center; position: relative; overflow: hidden;">
    {{-- Dekorasi --}}
    <div style="position:absolute;width:500px;height:500px;border-radius:50%;
                background:rgba(255,255,255,.04);top:-150px;right:-100px;"></div>
    <div style="position:absolute;width:300px;height:300px;border-radius:50%;
                background:rgba(255,255,255,.03);bottom:-80px;left:80px;"></div>

    <div class="container position-relative" style="z-index:2; padding: 4rem 0;">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="mb-3 d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill"
                     style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);font-size:.8rem;color:rgba(255,255,255,.85);">
                    <span style="width:7px;height:7px;background:#60a5fa;border-radius:50%;"></span>
                    Pemerintah Desa Dosan — Kec. Pusako, Kab. Siak
                </div>
                <h1 style="font-size:clamp(2rem,5vw,3.2rem);font-weight:900;color:#fff;line-height:1.2;margin-bottom:1rem;">
                    Portal Layanan<br>
                    <span style="color:#60a5fa;">Digital Desa</span><br>
                    Dosan
                </h1>
                <p style="color:rgba(255,255,255,.78);font-size:1.05rem;line-height:1.8;max-width:520px;margin-bottom:2rem;">
                    Akses informasi desa, ajukan surat keterangan, dan pantau berita terkini — semua dalam satu portal yang mudah digunakan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('publik.layanan') }}"
                       style="background:#fff;color:#0b192c;padding:.75rem 1.75rem;border-radius:10px;
                              font-weight:700;font-size:.95rem;text-decoration:none;
                              box-shadow:0 4px 16px rgba(0,0,0,.2);transition:all .2s;"
                       onmouseover="this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.transform=''">
                        <i class="bi bi-grid me-2"></i>Lihat Layanan
                    </a>
                    <a href="{{ route('publik.berita') }}"
                       style="background:rgba(255,255,255,.15);color:#fff;padding:.75rem 1.75rem;border-radius:10px;
                              font-weight:600;font-size:.95rem;text-decoration:none;
                              border:1px solid rgba(255,255,255,.25);transition:all .2s;"
                       onmouseover="this.style.background='rgba(255,255,255,.22)'"
                       onmouseout="this.style.background='rgba(255,255,255,.15)'">
                        <i class="bi bi-newspaper me-2"></i>Baca Berita
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                {{-- Statistik dalam hero --}}
                <div class="row g-3">
                    @php
                        $heroStats = [
                            ['label' => 'Total Warga',  'value' => $stats['total_warga'],  'icon' => '👥', 'sub' => 'Jiwa Terdaftar'],
                            ['label' => 'Kartu Keluarga','value' => $stats['total_kk'],    'icon' => '🏠', 'sub' => 'Keluarga'],
                            ['label' => 'Laki-laki',    'value' => $stats['laki_laki'],    'icon' => '👨', 'sub' => 'Jiwa'],
                            ['label' => 'Perempuan',    'value' => $stats['perempuan'],    'icon' => '👩', 'sub' => 'Jiwa'],
                        ];
                    @endphp
                    @foreach($heroStats as $s)
                    <div class="col-6">
                        <div style="background:rgba(255,255,255,.12);backdrop-filter:blur(12px);
                                    border:1px solid rgba(255,255,255,.2);border-radius:16px;
                                    padding:1.25rem;text-align:center;">
                            <div style="font-size:1.8rem;margin-bottom:.3rem;">{{ $s['icon'] }}</div>
                            <div style="font-size:1.8rem;font-weight:900;color:#fff;line-height:1;">
                                {{ number_format($s['value']) }}
                            </div>
                            <div style="font-size:.75rem;color:rgba(255,255,255,.7);margin-top:.2rem;">{{ $s['sub'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ QUICK ACCESS ══ --}}
<section class="section" style="background:#fff;">
    <div class="container">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill"
                 style="background:#eff6ff;font-size:.78rem;color:#1e3a8a;font-weight:700;">
                <i class="bi bi-lightning-fill"></i> Akses Cepat
            </div>
            <h2 class="section-title">Layanan Utama</h2>
            <div class="section-underline mx-auto"></div>
        </div>
        <div class="row g-3 justify-content-center">
            @php
                $quickLinks = [
                    ['icon' => '📄', 'label' => 'Pengajuan Surat',  'desc' => 'SKTM, Domisili, Pengantar', 'url' => route('publik.layanan'), 'color' => '#eff6ff', 'border' => '#1e3a8a'],
                    ['icon' => '📰', 'label' => 'Berita Desa',       'desc' => 'Informasi terkini',          'url' => route('publik.berita'),  'color' => '#f0f9ff', 'border' => '#0284c7'],
                    ['icon' => '🏛️', 'label' => 'Profil Desa',       'desc' => 'Sejarah & pemerintahan',    'url' => route('publik.profil'),  'color' => '#fef3c7', 'border' => '#f59e0b'],
                    ['icon' => '👤', 'label' => 'Portal Warga',      'desc' => 'Login & pantau surat',       'url' => route('login'),          'color' => '#f3e8ff', 'border' => '#9333ea'],
                ];
            @endphp
            @foreach($quickLinks as $q)
            <div class="col-6 col-md-3">
                <a href="{{ $q['url'] }}" class="text-decoration-none d-block h-100">
                    <div style="background:{{ $q['color'] }};border-radius:16px;padding:1.5rem 1rem;
                                text-align:center;border:2px solid transparent;
                                transition:all .2s;height:100%;"
                         onmouseover="this.style.borderColor='{{ $q['border'] }}';this.style.transform='translateY(-4px)';this.style.boxShadow='0 10px 24px rgba(11,25,44,.1)'"
                         onmouseout="this.style.borderColor='transparent';this.style.transform='';this.style.boxShadow=''">
                        <div style="font-size:2rem;margin-bottom:.6rem;">{{ $q['icon'] }}</div>
                        <div style="font-weight:700;font-size:.88rem;color:#0b192c;margin-bottom:.25rem;">{{ $q['label'] }}</div>
                        <div style="font-size:.75rem;color:#64748b;">{{ $q['desc'] }}</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══ BERITA TERBARU ══ --}}
@if($latestBerita->isNotEmpty())
<section class="section" style="background:#f8fafc;">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill"
                     style="background:#eff6ff;font-size:.78rem;color:#1e3a8a;font-weight:700;">
                    <i class="bi bi-newspaper"></i> Terkini
                </div>
                <h2 class="section-title mb-1">Berita Desa</h2>
                <div class="section-underline mb-0"></div>
            </div>
            <a href="{{ route('publik.berita') }}"
               style="font-size:.85rem;color:#1e3a8a;font-weight:700;text-decoration:none;
                      display:flex;align-items:center;gap:.3rem;white-space:nowrap;">
                Semua Berita <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3">
            @foreach($latestBerita as $berita)
            <div class="col-md-4">
                <a href="{{ route('berita.show', $berita->slug) }}" class="text-decoration-none">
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
                                <span class="date-badge">{{ $berita->published_at->format('d M') }}</span>
                                <span>{{ $berita->published_at->format('Y') }}</span>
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
    </div>
</section>
@endif

{{-- ══ CTA WARGA ══ --}}
<section style="background: linear-gradient(135deg, #070f1e, #0b192c, #1e3a8a); padding: 3.5rem 0;">
    <div class="container text-center">
        <div style="font-size:2.5rem;margin-bottom:1rem;">🪪</div>
        <h2 style="font-size:1.6rem;font-weight:900;color:#fff;margin-bottom:.75rem;">
            Sudah Punya Akun Warga?
        </h2>
        <p style="color:rgba(255,255,255,.75);max-width:480px;margin:0 auto 1.75rem;font-size:.95rem;line-height:1.7;">
            Masuk ke portal warga untuk mengajukan surat, memantau status, dan mengelola data kependudukan Anda.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('login') }}"
               style="background:#fff;color:#0b192c;padding:.75rem 2rem;border-radius:10px;
                      font-weight:700;text-decoration:none;box-shadow:0 4px 16px rgba(0,0,0,.2);">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
            </a>
        </div>
    </div>
</section>

@endsection
