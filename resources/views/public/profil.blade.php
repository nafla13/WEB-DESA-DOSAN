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
                                $j = $st?->jabatan ?? $dj;
                                $j = str_replace([' (Kepala Desa)', ' (Sekretaris Desa)'], '', $j);
                                return ['j' => $j, 'n' => $st?->nama ?? $dn];
                            };
                            $penghulu = $bx(1,  'PENGHULU',         'ZAMRI, S. Ag');
                            $kerani   = $bx(2,  'KERANI',           'SYUFNO SUSILO. M');
                            $jutuI    = $bx(3,  'JURU TULIS I',     'YUSMIDAR');
                            $jutuII   = $bx(4,  'JURU TULIS II',    'JUFRIZAL');
                            $jutuIII  = $bx(5,  'JURU TULIS III',   'M. ANIZAR');
                            $kaurKeu  = $bx(6,  'KAUR KEUANGAN',    'NUR AFNI, S. I. P');
                            $kaurPer  = $bx(7,  'KAUR PERENCANAAN', 'IRWAN SALEH, NST');
                            $kd01     = $bx(8,  'KEPALA DUSUN 01',  'FITRAH');
                            $rk01     = $bx(9,  'KETUA RK 01',      'BURHAN');
                            $rt01     = $bx(10, 'KETUA RT 01',      'AFRIZON AZUAR');
                            $rt02     = $bx(11, 'KETUA RT 02',      'DAHARI SIREGAR');
                            $kd02     = $bx(12, 'KEPALA DUSUN 02',  'SUBRANTAS S');
                            $rk02     = $bx(13, 'KETUA RK 02',      'ASRIL');
                            $rt03     = $bx(14, 'KETUA RT 03',      'HERMAWAN');
                            $rt04     = $bx(15, 'KETUA RT 04',      'NASR HERU S');
                            $kd03     = $bx(16, 'KEPALA DUSUN 03',  'SAMSUL BAHRI, S. Sos');
                            $rk03     = $bx(17, 'KETUA RK 03',      'SAMSUL BAHRI K');
                            $rt05     = $bx(18, 'KETUA RT 05',      'GUNANTA');
                            $rt06     = $bx(19, 'KETUA RT 06',      'SADIKIN');
                        @endphp

                        <style>
                            .org-chart-container {
                                position: relative;
                                width: 900px;
                                height: 475px;
                                margin: 0 auto;
                                background: #ffffff;
                                color: #000000;
                                font-family: Arial, Helvetica, sans-serif;
                            }
                            .org-box {
                                position: absolute;
                                border: 1px solid #000000;
                                background: #ffffff;
                                text-align: center;
                                border-radius: 0;
                                box-shadow: none;
                                overflow: hidden;
                                box-sizing: border-box;
                                transform: translateX(-50%);
                                z-index: 2;
                            }
                            .org-hd {
                                font-size: 0.65rem;
                                font-weight: 700;
                                text-transform: uppercase;
                                letter-spacing: 0.2px;
                                color: #000000;
                                padding: 3px 2px;
                                border-bottom: 1px solid #000000;
                                background: #ffffff;
                                line-height: 1.2;
                            }
                            .org-bd {
                                font-size: 0.70rem;
                                font-weight: 500;
                                color: #000000;
                                padding: 4px 2px;
                                background: #ffffff;
                                line-height: 1.2;
                                height: 27px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                text-transform: uppercase;
                            }
                        </style>

                        <div style="overflow-x:auto; padding:15px 0; background:#fff;">
                          <div class="org-chart-container">

                            <!-- SVG OVERLAY FOR ZERO-GAP CONTINUOUS CONNECTING LINES -->
                            <svg style="position:absolute; top:0; left:0; width:100%; height:100%; pointer-events:none; z-index:1;">
                                <!-- 1. MAIN CENTRAL TRUNK LINE (Penghulu down to Kepala Dusun 02) -->
                                <line x1="50%" y1="55" x2="50%" y2="285" stroke="#000000" stroke-width="1.5" />

                                <!-- 2. KERANI BRANCH (From central trunk right to Kerani) -->
                                <line x1="50%" y1="85" x2="77.08%" y2="85" stroke="#000000" stroke-width="1.5" />
                                <line x1="77.08%" y1="85" x2="77.08%" y2="105" stroke="#000000" stroke-width="1.5" />

                                <!-- 3. KAUR BRANCH (From bottom of Kerani to Kaur Keuangan & Kaur Perencanaan) -->
                                <line x1="77.08%" y1="150" x2="77.08%" y2="170" stroke="#000000" stroke-width="1.5" />
                                <line x1="66.67%" y1="170" x2="87.50%" y2="170" stroke="#000000" stroke-width="1.5" />
                                <line x1="66.67%" y1="170" x2="66.67%" y2="190" stroke="#000000" stroke-width="1.5" />
                                <line x1="87.50%" y1="170" x2="87.50%" y2="190" stroke="#000000" stroke-width="1.5" />

                                <!-- 4. JURU TULIS BRANCH (From central trunk left to Juru Tulis I, II, III) -->
                                <line x1="50%" y1="170" x2="8.33%" y2="170" stroke="#000000" stroke-width="1.5" />
                                <line x1="8.33%" y1="170" x2="8.33%" y2="190" stroke="#000000" stroke-width="1.5" />
                                <line x1="25.00%" y1="170" x2="25.00%" y2="190" stroke="#000000" stroke-width="1.5" />
                                <line x1="41.67%" y1="170" x2="41.67%" y2="190" stroke="#000000" stroke-width="1.5" />

                                <!-- 5. DUSUN BROAD BRANCH (Spanning Dusun 01, 02, 03) -->
                                <line x1="16.67%" y1="265" x2="83.33%" y2="265" stroke="#000000" stroke-width="1.5" />
                                <line x1="16.67%" y1="265" x2="16.67%" y2="285" stroke="#000000" stroke-width="1.5" />
                                <line x1="83.33%" y1="265" x2="83.33%" y2="285" stroke="#000000" stroke-width="1.5" />

                                <!-- 6. DUSUN TO RK LINES -->
                                <line x1="16.67%" y1="330" x2="16.67%" y2="350" stroke="#000000" stroke-width="1.5" />
                                <line x1="50.00%" y1="330" x2="50.00%" y2="350" stroke="#000000" stroke-width="1.5" />
                                <line x1="83.33%" y1="330" x2="83.33%" y2="350" stroke="#000000" stroke-width="1.5" />

                                <!-- 7. RK TO RT SPLIT LINES -->
                                <!-- Dusun 01 RT Split -->
                                <line x1="16.67%" y1="395" x2="16.67%" y2="410" stroke="#000000" stroke-width="1.5" />
                                <line x1="8.33%" y1="410" x2="25.00%" y2="410" stroke="#000000" stroke-width="1.5" />
                                <line x1="8.33%" y1="410" x2="8.33%" y2="425" stroke="#000000" stroke-width="1.5" />
                                <line x1="25.00%" y1="410" x2="25.00%" y2="425" stroke="#000000" stroke-width="1.5" />

                                <!-- Dusun 02 RT Split -->
                                <line x1="50.00%" y1="395" x2="50.00%" y2="410" stroke="#000000" stroke-width="1.5" />
                                <line x1="41.67%" y1="410" x2="58.33%" y2="410" stroke="#000000" stroke-width="1.5" />
                                <line x1="41.67%" y1="410" x2="41.67%" y2="425" stroke="#000000" stroke-width="1.5" />
                                <line x1="58.33%" y1="410" x2="58.33%" y2="425" stroke="#000000" stroke-width="1.5" />

                                <!-- Dusun 03 RT Split -->
                                <line x1="83.33%" y1="395" x2="83.33%" y2="410" stroke="#000000" stroke-width="1.5" />
                                <line x1="75.00%" y1="410" x2="91.67%" y2="410" stroke="#000000" stroke-width="1.5" />
                                <line x1="75.00%" y1="410" x2="75.00%" y2="425" stroke="#000000" stroke-width="1.5" />
                                <line x1="91.67%" y1="410" x2="91.67%" y2="425" stroke="#000000" stroke-width="1.5" />
                            </svg>

                            <!-- ROW 1: PENGHULU -->
                            <div class="org-box" style="top:10px; left:50%; width:160px;">
                                <div class="org-hd">{{ strtoupper($penghulu['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($penghulu['n']) }}</div>
                            </div>

                            <!-- ROW 2: KERANI -->
                            <div class="org-box" style="top:105px; left:77.08%; width:150px;">
                                <div class="org-hd">{{ strtoupper($kerani['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($kerani['n']) }}</div>
                            </div>

                            <!-- ROW 3: JURU TULIS 1, 2, 3 & KAUR KEUANGAN, KAUR PERENCANAAN -->
                            <div class="org-box" style="top:190px; left:8.33%; width:130px;">
                                <div class="org-hd">{{ strtoupper($jutuI['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($jutuI['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:190px; left:25.00%; width:130px;">
                                <div class="org-hd">{{ strtoupper($jutuII['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($jutuII['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:190px; left:41.67%; width:130px;">
                                <div class="org-hd">{{ strtoupper($jutuIII['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($jutuIII['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:190px; left:66.67%; width:140px;">
                                <div class="org-hd">{{ strtoupper($kaurKeu['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($kaurKeu['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:190px; left:87.50%; width:140px;">
                                <div class="org-hd">{{ strtoupper($kaurPer['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($kaurPer['n']) }}</div>
                            </div>

                            <!-- ROW 4: KEPALA DUSUN 01, 02, 03 -->
                            <div class="org-box" style="top:285px; left:16.67%; width:150px;">
                                <div class="org-hd">{{ strtoupper($kd01['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($kd01['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:285px; left:50.00%; width:150px;">
                                <div class="org-hd">{{ strtoupper($kd02['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($kd02['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:285px; left:83.33%; width:150px;">
                                <div class="org-hd">{{ strtoupper($kd03['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($kd03['n']) }}</div>
                            </div>

                            <!-- ROW 5: KETUA RK 01, 02, 03 -->
                            <div class="org-box" style="top:350px; left:16.67%; width:150px;">
                                <div class="org-hd">{{ strtoupper($rk01['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rk01['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:350px; left:50.00%; width:150px;">
                                <div class="org-hd">{{ strtoupper($rk02['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rk02['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:350px; left:83.33%; width:150px;">
                                <div class="org-hd">{{ strtoupper($rk03['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rk03['n']) }}</div>
                            </div>

                            <!-- ROW 6: KETUA RT 01 S/D 06 -->
                            <div class="org-box" style="top:425px; left:8.33%; width:130px;">
                                <div class="org-hd">{{ strtoupper($rt01['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rt01['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:425px; left:25.00%; width:130px;">
                                <div class="org-hd">{{ strtoupper($rt02['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rt02['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:425px; left:41.67%; width:130px;">
                                <div class="org-hd">{{ strtoupper($rt03['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rt03['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:425px; left:58.33%; width:130px;">
                                <div class="org-hd">{{ strtoupper($rt04['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rt04['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:425px; left:75.00%; width:130px;">
                                <div class="org-hd">{{ strtoupper($rt05['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rt05['n']) }}</div>
                            </div>
                            <div class="org-box" style="top:425px; left:91.67%; width:130px;">
                                <div class="org-hd">{{ strtoupper($rt06['j']) }}</div>
                                <div class="org-bd">{{ strtoupper($rt06['n']) }}</div>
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
