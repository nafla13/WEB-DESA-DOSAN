@extends('public.layout')
@section('title', 'Profil Desa')
@section('meta-desc', 'Profil lengkap Desa Dosan: sejarah, visi misi, struktur pemerintahan, dan data kependudukan.')

@section('content')

{{-- Banner --}}
<div class="page-banner">
    <div class="container position-relative" style="z-index:2;">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,.65);text-decoration:none;">Beranda</a></li>
                <li class="breadcrumb-item active">Profil Desa</li>
            </ol>
        </nav>
        <h1 class="mb-1">Profil Desa Dosan</h1>
        <p style="color:rgba(255,255,255,.75);margin:0;font-size:.92rem;">
            Mengenal lebih dekat Desa Dosan, Kecamatan Pusako, Kabupaten Siak
        </p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4">

            {{-- LEFT: Sejarah + Visi Misi + Struktur --}}
            <div class="col-lg-8">

                {{-- Sejarah --}}
                <div class="content-card mb-4">
                    <div class="d-flex align-items-center gap-3 px-4 py-3"
                         style="border-bottom:2px solid #eff6ff;background:#f8fafc;">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#eff6ff,#dbeafe);
                                    border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">📜</div>
                        <h2 class="mb-0 fw-800" style="font-size:1rem;color:#0b192c;">Sejarah Desa</h2>
                    </div>
                    <div class="p-4" style="font-size:.92rem;color:#374151;line-height:1.85;">
                        @if($sejarah)
                            {!! nl2br(e($sejarah)) !!}
                        @else
                            <p>
                                Desa Dosan merupakan salah satu desa yang berada di wilayah Kecamatan Pusako, Kabupaten Siak,
                                Provinsi Riau. Desa ini telah berdiri sejak puluhan tahun silam dan terus berkembang seiring
                                dengan kemajuan daerah Kabupaten Siak.
                            </p>
                            <p>
                                Nama "Dosan" memiliki makna mendalam bagi masyarakat sekitarnya. Desa ini dikelilingi oleh kekayaan alam yang melimpah, dengan sebagian besar
                                warganya bermata pencaharian di sektor perkebunan, pertanian, dan perikanan.
                            </p>
                            <p class="mb-0">
                                Dengan semangat gotong royong yang kuat, Desa Dosan terus berbenah menuju desa yang mandiri,
                                maju, dan sejahtera demi terwujudnya kehidupan masyarakat yang lebih baik.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Visi & Misi --}}
                <div class="content-card mb-4">
                    <div class="d-flex align-items-center gap-3 px-4 py-3"
                         style="border-bottom:2px solid #eff6ff;background:#f8fafc;">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#eff6ff,#dbeafe);
                                    border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">🎯</div>
                        <h2 class="mb-0 fw-800" style="font-size:1rem;color:#0b192c;">Visi &amp; Misi</h2>
                    </div>
                    <div class="p-4">
                        <div class="mb-4 p-3 rounded-3"
                             style="background:linear-gradient(90deg,#eff6ff,#f8fafc);border-left:4px solid #1e3a8a;">
                            <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;
                                        color:#64748b;margin-bottom:.4rem;">Visi</div>
                            <div style="font-size:.97rem;font-weight:700;color:#0b192c;line-height:1.6;">
                                {{ $visi ?: '"Terwujudnya Desa Dosan yang Maju, Mandiri, Sejahtera, dan Berkeadilan Berlandaskan Nilai-Nilai Agama dan Budaya Melayu"' }}
                            </div>
                        </div>

                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#6b7280;margin-bottom:.75rem;">Misi</div>
                        <div class="row g-2">
                            @php
                                $misiList = !empty($misi) ? $misi : [
                                    'Meningkatkan kualitas pelayanan publik yang transparan dan akuntabel',
                                    'Mengembangkan ekonomi masyarakat berbasis potensi lokal',
                                    'Meningkatkan kualitas pendidikan dan kesehatan masyarakat',
                                    'Membangun infrastruktur desa yang merata dan berkualitas',
                                    'Melestarikan nilai-nilai budaya dan kearifan lokal',
                                    'Mendorong partisipasi aktif masyarakat dalam pembangunan',
                                ];
                            @endphp
                            @foreach($misiList as $i => $m)
                            <div class="col-12">
                                <div class="d-flex align-items-start gap-3"
                                     style="padding:.65rem .85rem;background:#f8faf8;border-radius:10px;">
                                    <span style="width:24px;height:24px;background:linear-gradient(135deg,#0b192c,#1e3a8a);
                                                 color:#fff;border-radius:6px;display:flex;align-items:center;
                                                 justify-content:center;font-size:.72rem;font-weight:800;flex-shrink:0;">
                                        {{ $i+1 }}
                                    </span>
                                    <span style="font-size:.88rem;color:#374151;line-height:1.5;">{{ $m }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Struktur Organisasi --}}
                <div class="content-card">
                    <div class="d-flex align-items-center gap-3 px-4 py-3"
                         style="border-bottom:2px solid #eff6ff;background:#f8fafc;">
                        <div style="width:36px;height:36px;background:linear-gradient(135deg,#eff6ff,#dbeafe);
                                    border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">🏛️</div>
                        <h2 class="mb-0 fw-800" style="font-size:1rem;color:#0b192c;">Struktur Organisasi Pemerintah Kampung Dosan</h2>
                    </div>
                    <div class="p-4">
                        <p class="mb-4" style="font-size:.82rem;color:#6b7280;text-align:center;">
                            Kecamatan Pusako, Kabupaten Siak
                        </p>

                        @php
                            // Map by urutan for dynamic lookup, fallback to default names
                            $sk = isset($strukturs) ? $strukturs->keyBy('urutan') : collect();
                            $bx = function(int $u, string $dj, string $dn) use ($sk) {
                                $st = $sk->get($u);
                                return ['j' => $st?->jabatan ?? $dj, 'n' => $st?->nama ?? $dn];
                            };
                            $penghulu = $bx(1,  'Penghulu (Kepala Desa)',   'ZAMRI, S. Ag');
                            $kerani   = $bx(2,  'Kerani (Sekretaris Desa)', 'SYUFNO SUSILO. M');
                            $jutuI    = $bx(3,  'Juru Tulis I',             'YUSMIDAR');
                            $jutuII   = $bx(4,  'Juru Tulis II',            'JUFRIZAL');
                            $jutuIII  = $bx(5,  'Juru Tulis III',           'M. ANIZAR');
                            $kaurKeu  = $bx(6,  'Kaur Keuangan',            'NUR AFNI, S. I. P');
                            $kaurPer  = $bx(7,  'Kaur Perencanaan',         'IRWAN SALEH, NST');
                            $kd01     = $bx(8,  'Kepala Dusun 01',          'FITRAH');
                            $rk01     = $bx(9,  'Ketua RK 01',              'BURHAN');
                            $rt01     = $bx(10, 'Ketua RT 01',              'AFRIZON AZUAR');
                            $rt02     = $bx(11, 'Ketua RT 02',              'DAHARI SIREGAR');
                            $kd02     = $bx(12, 'Kepala Dusun 02',          'SUBRANTAS');
                            $rk02     = $bx(13, 'Ketua RK 02',              'ASRIL');
                            $rt03     = $bx(14, 'Ketua RT 03',              'HERMAWAN');
                            $rt04     = $bx(15, 'Ketua RT 04',              'NASR HERU S');
                            $kd03     = $bx(16, 'Kepala Dusun 03',          'SAMSUL BAHRI, S. Sos');
                            $rk03     = $bx(17, 'Ketua RK 03',              'SAMSUL BAHRI K');
                            $rt05     = $bx(18, 'Ketua RT 05',              'GUNANTA');
                            $rt06     = $bx(19, 'Ketua RT 06',              'SADIKIN');
                        @endphp

                        <style>
                            .do-box { border:1.5px solid #1e3a8a; background:#fff; text-align:center; border-radius:4px;
                                      box-shadow:0 2px 6px rgba(11,25,44,.06); overflow:hidden;
                                      transition:transform .15s,box-shadow .15s; }
                            .do-box:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(30,58,138,.15); }
                            .do-hd { font-size:.65rem; font-weight:800; text-transform:uppercase; letter-spacing:.5px;
                                     color:#1e3a8a; padding:5px 6px; border-bottom:1.5px solid #1e3a8a;
                                     background:#eff6ff; line-height:1.2; }
                            .do-bd { font-size:.74rem; font-weight:800; color:#0b192c; padding:7px 8px;
                                     background:#fff; line-height:1.25; min-height:32px;
                                     display:flex; align-items:center; justify-content:center; }
                            .vl { width:2px; background:#1e3a8a; }
                            .hl-l { border-top:2px solid #1e3a8a; border-left:2px solid #1e3a8a; }
                            .hl-m { border-top:2px solid #1e3a8a; }
                            .hl-r { border-top:2px solid #1e3a8a; border-right:2px solid #1e3a8a; }
                        </style>

                        <div style="overflow-x:auto;padding:10px 0;">
                          <div style="min-width:820px;padding:15px;background:#fff;">

                            {{-- PENGHULU --}}
                            <div style="display:flex;justify-content:center;">
                                <div class="do-box" style="width:200px;">
                                    <div class="do-hd" style="background:#0b192c;color:#fff;border-bottom-color:#0b192c;">{{ strtoupper($penghulu['j']) }}</div>
                                    <div class="do-bd" style="font-size:.85rem;">{{ strtoupper($penghulu['n']) }}</div>
                                </div>
                            </div>
                            <div style="display:flex;justify-content:center;"><div class="vl" style="height:24px;"></div></div>

                            {{-- Split bar: left=Juru Tulis, right=Kerani --}}
                            <div style="display:flex;margin:0 90px;">
                                <div class="hl-l" style="flex:1.3;height:20px;"></div>
                                <div class="hl-r" style="flex:1;height:20px;"></div>
                            </div>

                            <div style="display:flex;gap:20px;align-items:flex-start;">
                                {{-- LEFT: 3 Juru Tulis --}}
                                <div style="flex:1.3;display:flex;flex-direction:column;align-items:center;">
                                    <div style="display:flex;width:100%;height:20px;">
                                        <div class="hl-l" style="flex:1;height:100%;"></div>
                                        <div class="hl-m" style="flex:1;height:100%;"></div>
                                        <div class="hl-r" style="flex:1;height:100%;"></div>
                                    </div>
                                    <div style="display:flex;gap:8px;width:100%;">
                                        <div class="do-box" style="flex:1;"><div class="do-hd">{{ strtoupper($jutuI['j']) }}</div><div class="do-bd">{{ strtoupper($jutuI['n']) }}</div></div>
                                        <div class="do-box" style="flex:1;"><div class="do-hd">{{ strtoupper($jutuII['j']) }}</div><div class="do-bd">{{ strtoupper($jutuII['n']) }}</div></div>
                                        <div class="do-box" style="flex:1;"><div class="do-hd">{{ strtoupper($jutuIII['j']) }}</div><div class="do-bd">{{ strtoupper($jutuIII['n']) }}</div></div>
                                    </div>
                                </div>

                                {{-- RIGHT: Kerani + 2 Kaur --}}
                                <div style="flex:1;display:flex;flex-direction:column;align-items:center;">
                                    <div class="do-box" style="width:170px;">
                                        <div class="do-hd">{{ strtoupper($kerani['j']) }}</div>
                                        <div class="do-bd">{{ strtoupper($kerani['n']) }}</div>
                                    </div>
                                    <div class="vl" style="height:20px;"></div>
                                    <div style="display:flex;width:80%;height:20px;">
                                        <div class="hl-l" style="flex:1;height:100%;"></div>
                                        <div class="hl-r" style="flex:1;height:100%;"></div>
                                    </div>
                                    <div style="display:flex;gap:8px;width:100%;">
                                        <div class="do-box" style="flex:1;"><div class="do-hd">{{ strtoupper($kaurKeu['j']) }}</div><div class="do-bd">{{ strtoupper($kaurKeu['n']) }}</div></div>
                                        <div class="do-box" style="flex:1;"><div class="do-hd">{{ strtoupper($kaurPer['j']) }}</div><div class="do-bd">{{ strtoupper($kaurPer['n']) }}</div></div>
                                    </div>
                                </div>
                            </div>

                            {{-- Trunk ke Dusun --}}
                            <div style="display:flex;justify-content:center;margin-top:-15px;"><div class="vl" style="height:45px;"></div></div>
                            <div style="display:flex;margin:0 110px;">
                                <div class="hl-l" style="flex:1;height:20px;"></div>
                                <div class="hl-m" style="flex:1;height:20px;"></div>
                                <div class="hl-r" style="flex:1;height:20px;"></div>
                            </div>

                            {{-- 3 Dusun columns (DRY loop) --}}
                            <div style="display:flex;gap:15px;">
                                @foreach([
                                    [$kd01,$rk01,$rt01,$rt02],
                                    [$kd02,$rk02,$rt03,$rt04],
                                    [$kd03,$rk03,$rt05,$rt06],
                                ] as $col)
                                <div style="flex:1;display:flex;flex-direction:column;align-items:center;">
                                    <div class="do-box" style="width:150px;">
                                        <div class="do-hd">{{ strtoupper($col[0]['j']) }}</div>
                                        <div class="do-bd" style="font-size:.7rem;">{{ strtoupper($col[0]['n']) }}</div>
                                    </div>
                                    <div class="vl" style="height:18px;"></div>
                                    <div class="do-box" style="width:150px;">
                                        <div class="do-hd">{{ strtoupper($col[1]['j']) }}</div>
                                        <div class="do-bd">{{ strtoupper($col[1]['n']) }}</div>
                                    </div>
                                    <div class="vl" style="height:18px;"></div>
                                    <div style="display:flex;width:80%;height:18px;">
                                        <div class="hl-l" style="flex:1;height:100%;"></div>
                                        <div class="hl-r" style="flex:1;height:100%;"></div>
                                    </div>
                                    <div style="display:flex;gap:6px;width:100%;">
                                        <div class="do-box" style="flex:1;"><div class="do-hd">{{ strtoupper($col[2]['j']) }}</div><div class="do-bd">{{ strtoupper($col[2]['n']) }}</div></div>
                                        <div class="do-box" style="flex:1;"><div class="do-hd">{{ strtoupper($col[3]['j']) }}</div><div class="do-bd">{{ strtoupper($col[3]['n']) }}</div></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                          </div>
                        </div>

                    </div>
                </div>

            </div>{{-- /col-lg-8 --}}

            {{-- RIGHT: Statistik + Info Desa --}}
            <div class="col-lg-4">

                {{-- Statistik --}}
                <div class="content-card mb-3">
                    <div class="px-4 py-3" style="border-bottom:2px solid #eff6ff;background:#f8fafc;">
                        <h2 class="mb-0 fw-800" style="font-size:1rem;color:#0b192c;">
                            <i class="bi bi-bar-chart-fill me-2 text-primary"></i>Data Kependudukan
                        </h2>
                    </div>
                    <div class="p-4">
                        <div class="row g-2">
                            @php
                                $statsDisplay = [
                                    ['value' => $stats['total_warga'], 'label' => 'Total Jiwa',     'icon' => '👥'],
                                    ['value' => $stats['total_kk'],    'label' => 'Kartu Keluarga',  'icon' => '🏠'],
                                    ['value' => $stats['laki_laki'],   'label' => 'Laki-laki',       'icon' => '👨'],
                                    ['value' => $stats['perempuan'],   'label' => 'Perempuan',        'icon' => '👩'],
                                ];
                            @endphp
                            @foreach($statsDisplay as $s)
                            <div class="col-6">
                                <div class="stat-pill">
                                    <div style="font-size:1.4rem;margin-bottom:.2rem;">{{ $s['icon'] }}</div>
                                    <div class="stat-pill-value">{{ number_format($s['value']) }}</div>
                                    <div class="stat-pill-label">{{ $s['label'] }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Info Desa --}}
                <div class="content-card mb-3">
                    <div class="px-4 py-3" style="border-bottom:2px solid #eff6ff;background:#f8fafc;">
                        <h2 class="mb-0 fw-800" style="font-size:1rem;color:#0b192c;">
                            <i class="bi bi-info-circle me-2 text-primary"></i>Identitas Desa
                        </h2>
                    </div>
                    <div class="p-3">
                        @php
                            $identitas = [
                                ['label' => 'Provinsi',       'value' => 'Riau'],
                                ['label' => 'Kabupaten',      'value' => 'Siak'],
                                ['label' => 'Kecamatan',      'value' => 'Pusako'],
                                ['label' => 'Kode Desa',      'value' => '14.08.14.2003'],
                                ['label' => 'Luas Wilayah',   'value' => '±11.250 Ha'],
                                ['label' => 'Jumlah Dusun',   'value' => '3 Dusun'],
                                ['label' => 'Penduduk',       'value' => '±635 Orang (168 KK)'],
                            ];
                        @endphp
                        @foreach($identitas as $id)
                        <div class="d-flex align-items-center justify-content-between py-2"
                             style="border-bottom:1px solid #f1f5f9;font-size:.85rem;">
                            <span style="color:#64748b;">{{ $id['label'] }}</span>
                            <span style="font-weight:600;color:#0b192c;">{{ $id['value'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- CTA Layanan --}}
                <div style="background:linear-gradient(135deg,#070f1e,#0b192c,#1e3a8a);border-radius:16px;
                            padding:1.5rem;text-align:center;color:#fff;">
                    <div style="font-size:2rem;margin-bottom:.75rem;">📋</div>
                    <div style="font-weight:700;margin-bottom:.4rem;">Butuh Layanan Desa?</div>
                    <div style="font-size:.8rem;opacity:.8;margin-bottom:1rem;">
                        Ajukan surat keterangan secara online
                    </div>
                    <a href="{{ route('publik.layanan') }}"
                       style="background:#fff;color:#0b192c;padding:.55rem 1.25rem;border-radius:8px;
                              font-weight:700;font-size:.85rem;text-decoration:none;display:inline-block;">
                        Lihat Layanan →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
