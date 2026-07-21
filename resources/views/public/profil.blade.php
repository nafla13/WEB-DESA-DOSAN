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

            {{-- LEFT: Sejarah + Visi Misi --}}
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
                        <h2 class="mb-0 fw-800" style="font-size:1rem;color:#0b192c;">Visi & Misi</h2>
                    </div>
                    <div class="p-4">
                        {{-- Visi --}}
                        <div class="mb-4 p-3 rounded-3"
                             style="background:linear-gradient(90deg,#eff6ff,#f8fafc);border-left:4px solid #1e3a8a;">
                            <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.8px;
                                        color:#64748b;margin-bottom:.4rem;">Visi</div>
                            <div style="font-size:.97rem;font-weight:700;color:#0b192c;line-height:1.6;">
                                {{ $visi ?: '"Terwujudnya Desa Dosan yang Maju, Mandiri, Sejahtera, dan Berkeadilan Berlandaskan Nilai-Nilai Agama dan Budaya Melayu"' }}
                            </div>
                        </div>

                        {{-- Misi --}}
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

                {{-- Struktur Pemerintahan --}}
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

                        @if(isset($strukturs) && $strukturs->isNotEmpty())
                            <div class="row g-4 justify-content-center">
                                @foreach($strukturs as $st)
                                    <div class="col-sm-6 col-md-4">
                                        <div class="text-center p-3 rounded-4 shadow-sm h-100" style="background:#fff; border: 1px solid #eff6ff; transition: transform .2s; border-radius:16px;">
                                            <div class="mb-3 position-relative d-inline-block">
                                                @if($st->foto)
                                                    <img src="{{ asset('storage/' . $st->foto) }}" alt="{{ $st->nama }}"
                                                         style="width:110px; height:110px; object-fit:cover; border-radius:50%; border: 3px solid #1e3a8a; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                                @else
                                                    <div style="width:110px; height:110px; background:linear-gradient(135deg,#eff6ff,#dbeafe); color:#1e3a8a; border-radius:50%; border:3px solid #1e3a8a;
                                                                display:flex; align-items:center; justify-content:center; font-size:2.5rem; margin:auto; box-shadow:0 4px 10px rgba(0,0,0,0.1);">👤</div>
                                                @endif
                                            </div>
                                            <h6 class="fw-800 text-dark mb-1" style="font-size: .95rem;">{{ $st->nama }}</h6>
                                            <div style="font-size: .75rem; font-weight:700; color:#1e3a8a; text-transform:uppercase; letter-spacing:.5px; margin-bottom:.5rem;">{{ $st->jabatan }}</div>
                                            @if($st->nip)
                                                <div class="text-muted" style="font-size: .75rem;">NIP. {{ $st->nip }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            {{-- EXACT OFFICIAL ORG CHART (BERDASARKAN BAGAN RESMI DESA DOSAN) --}}
                            <style>
                                .dosan-org-box {
                                    border: 1.5px solid #1e3a8a;
                                    background: #ffffff;
                                    text-align: center;
                                    border-radius: 4px;
                                    box-shadow: 0 2px 6px rgba(11,25,44,0.06);
                                    overflow: hidden;
                                    transition: transform 0.15s, box-shadow 0.15s;
                                }
                                .dosan-org-box:hover {
                                    transform: translateY(-2px);
                                    box-shadow: 0 4px 12px rgba(30,58,138,0.15);
                                }
                                .dosan-org-header {
                                    font-size: 0.65rem;
                                    font-weight: 800;
                                    text-transform: uppercase;
                                    letter-spacing: 0.5px;
                                    color: #1e3a8a;
                                    padding: 5px 6px;
                                    border-bottom: 1.5px solid #1e3a8a;
                                    background: #eff6ff;
                                    line-height: 1.2;
                                }
                                .dosan-org-body {
                                    font-size: 0.74rem;
                                    font-weight: 800;
                                    color: #0b192c;
                                    padding: 7px 8px;
                                    background: #ffffff;
                                    line-height: 1.25;
                                    min-height: 32px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                }
                                .v-line {
                                    width: 2px;
                                    background: #1e3a8a;
                                }
                            </style>

                            <div style="overflow-x: auto; padding: 10px 0;">
                                <div style="min-width: 820px; padding: 15px; background: #ffffff;">

                                    <!-- 1. PENGHULU -->
                                    <div style="display:flex; justify-content:center;">
                                        <div class="dosan-org-box" style="width: 200px;">
                                            <div class="dosan-org-header" style="background:#0b192c; color:#fff; border-bottom-color:#0b192c;">PENGHULU</div>
                                            <div class="dosan-org-body" style="font-size:.85rem; font-weight:800;">ZAMRI, S. Ag</div>
                                        </div>
                                    </div>

                                    <!-- Line down from Penghulu -->
                                    <div style="display:flex; justify-content:center;">
                                        <div class="v-line" style="height: 24px;"></div>
                                    </div>

                                    <!-- Top distribution bar: Left to Juru Tulis & Dusun, Right to Kerani -->
                                    <div style="display:flex; margin: 0 90px;">
                                        <div style="flex: 1.3; border-top: 2px solid #1e3a8a; border-left: 2px solid #1e3a8a; height: 20px;"></div>
                                        <div style="flex: 1; border-top: 2px solid #1e3a8a; border-right: 2px solid #1e3a8a; height: 20px;"></div>
                                    </div>

                                    <!-- Row: Left Juru Tulis group | Right Kerani group -->
                                    <div style="display:flex; gap: 20px; align-items: flex-start;">

                                        <!-- LEFT: Juru Tulis Group -->
                                        <div style="flex: 1.3; display:flex; flex-direction:column; align-items:center;">
                                            <!-- 3 Juru Tulis horizontal connector -->
                                            <div style="display:flex; width:100%; height:20px;">
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-left:2px solid #1e3a8a; height:100%;"></div>
                                                <div style="flex:1; border-top:2px solid #1e3a8a; height:100%;"></div>
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-right:2px solid #1e3a8a; height:100%;"></div>
                                            </div>
                                            <!-- 3 Juru Tulis Boxes -->
                                            <div style="display:flex; gap: 8px; width:100%;">
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">JURU TULIS I</div>
                                                    <div class="dosan-org-body">YUSMIDAR</div>
                                                </div>
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">JURU TULIS II</div>
                                                    <div class="dosan-org-body">JUFRIZAL</div>
                                                </div>
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">JURU TULIS III</div>
                                                    <div class="dosan-org-body">M. ANIZAR</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- RIGHT: Kerani & Kaur Group -->
                                        <div style="flex: 1; display:flex; flex-direction:column; align-items:center;">
                                            <!-- Kerani Box -->
                                            <div class="dosan-org-box" style="width: 170px;">
                                                <div class="dosan-org-header">KERANI</div>
                                                <div class="dosan-org-body">SYUFNO SUSILO. M</div>
                                            </div>
                                            <!-- Line down from Kerani -->
                                            <div class="v-line" style="height: 20px;"></div>
                                            <!-- 2 Kaur connector -->
                                            <div style="display:flex; width:80%; height:20px;">
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-left:2px solid #1e3a8a; height:100%;"></div>
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-right:2px solid #1e3a8a; height:100%;"></div>
                                            </div>
                                            <!-- 2 Kaur Boxes -->
                                            <div style="display:flex; gap: 8px; width:100%;">
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KAUR KEUANGAN</div>
                                                    <div class="dosan-org-body">NUR AFNI, S. I. P</div>
                                                </div>
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KAUR PERENCANAAN</div>
                                                    <div class="dosan-org-body">IRWAN SALEH, NST</div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Central Trunk Extension Down from Penghulu to Dusun Level -->
                                    <div style="display:flex; justify-content:center; margin-top: -15px;">
                                        <div class="v-line" style="height: 45px;"></div>
                                    </div>

                                    <!-- 3 Dusun Horizontal Distribution Line -->
                                    <div style="display:flex; margin: 0 110px;">
                                        <div style="flex:1; border-top:2px solid #1e3a8a; border-left:2px solid #1e3a8a; height:20px;"></div>
                                        <div style="flex:1; border-top:2px solid #1e3a8a; height:20px;"></div>
                                        <div style="flex:1; border-top:2px solid #1e3a8a; border-right:2px solid #1e3a8a; height:20px;"></div>
                                    </div>

                                    <!-- 3 Dusun Columns (Dusun 01, Dusun 02, Dusun 03) -->
                                    <div style="display:flex; gap: 15px;">

                                        <!-- DUSUN 01 COLUMN -->
                                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                                            <!-- Kadus 01 -->
                                            <div class="dosan-org-box" style="width: 150px;">
                                                <div class="dosan-org-header">KEPALA DUSUN 01</div>
                                                <div class="dosan-org-body">FITRAH</div>
                                            </div>
                                            <div class="v-line" style="height: 18px;"></div>
                                            <!-- RK 01 -->
                                            <div class="dosan-org-box" style="width: 150px;">
                                                <div class="dosan-org-header">KETUA RK 01</div>
                                                <div class="dosan-org-body">BURHAN</div>
                                            </div>
                                            <div class="v-line" style="height: 18px;"></div>
                                            <!-- RT 01 & RT 02 Split -->
                                            <div style="display:flex; width:80%; height:18px;">
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-left:2px solid #1e3a8a; height:100%;"></div>
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-right:2px solid #1e3a8a; height:100%;"></div>
                                            </div>
                                            <div style="display:flex; gap:6px; width:100%;">
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KETUA RT 01</div>
                                                    <div class="dosan-org-body">AFRIZON AZUAR</div>
                                                </div>
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KETUA RT 02</div>
                                                    <div class="dosan-org-body">DAHARI SIREGAR</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- DUSUN 02 COLUMN -->
                                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                                            <!-- Kadus 02 -->
                                            <div class="dosan-org-box" style="width: 150px;">
                                                <div class="dosan-org-header">KEPALA DUSUN 02</div>
                                                <div class="dosan-org-body">SUBRANTAS</div>
                                            </div>
                                            <div class="v-line" style="height: 18px;"></div>
                                            <!-- RK 02 -->
                                            <div class="dosan-org-box" style="width: 150px;">
                                                <div class="dosan-org-header">KETUA RK 02</div>
                                                <div class="dosan-org-body">ASRIL</div>
                                            </div>
                                            <div class="v-line" style="height: 18px;"></div>
                                            <!-- RT 03 & RT 04 Split -->
                                            <div style="display:flex; width:80%; height:18px;">
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-left:2px solid #1e3a8a; height:100%;"></div>
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-right:2px solid #1e3a8a; height:100%;"></div>
                                            </div>
                                            <div style="display:flex; gap:6px; width:100%;">
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KETUA RT 03</div>
                                                    <div class="dosan-org-body">HERMAWAN</div>
                                                </div>
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KETUA RT 04</div>
                                                    <div class="dosan-org-body">NASR HERU S</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- DUSUN 03 COLUMN -->
                                        <div style="flex:1; display:flex; flex-direction:column; align-items:center;">
                                            <!-- Kadus 03 -->
                                            <div class="dosan-org-box" style="width: 150px;">
                                                <div class="dosan-org-header">KEPALA DUSUN 03</div>
                                                <div class="dosan-org-body" style="font-size:.68rem;">SAMSUL BAHRI, S. Sos</div>
                                            </div>
                                            <div class="v-line" style="height: 18px;"></div>
                                            <!-- RK 03 -->
                                            <div class="dosan-org-box" style="width: 150px;">
                                                <div class="dosan-org-header">KETUA RK 03</div>
                                                <div class="dosan-org-body">SAMSUL BAHRI K</div>
                                            </div>
                                            <div class="v-line" style="height: 18px;"></div>
                                            <!-- RT 05 & RT 06 Split -->
                                            <div style="display:flex; width:80%; height:18px;">
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-left:2px solid #1e3a8a; height:100%;"></div>
                                                <div style="flex:1; border-top:2px solid #1e3a8a; border-right:2px solid #1e3a8a; height:100%;"></div>
                                            </div>
                                            <div style="display:flex; gap:6px; width:100%;">
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KETUA RT 05</div>
                                                    <div class="dosan-org-body">GUNANTA</div>
                                                </div>
                                                <div class="dosan-org-box" style="flex:1;">
                                                    <div class="dosan-org-header">KETUA RT 06</div>
                                                    <div class="dosan-org-body">SADIKIN</div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>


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
