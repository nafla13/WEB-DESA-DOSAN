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
                            {{-- ORG CHART — solid border connectors --}}
                            <div style="overflow-x:auto;">
                            <div style="min-width:560px;">

                            {{-- Level 0: PENGHULU --}}
                            <div style="display:flex;justify-content:center;">
                                <div style="background:linear-gradient(135deg,#070f1e,#0b192c,#1e3a8a);border-radius:14px;
                                            padding:1rem 2.5rem;text-align:center;color:#fff;min-width:210px;
                                            box-shadow:0 4px 15px rgba(11,25,44,.25);">
                                    <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;
                                                letter-spacing:1px;opacity:.8;margin-bottom:.3rem;">Penghulu</div>
                                    <div style="font-size:1rem;font-weight:800;">ZAMRI, S. Ag</div>
                                </div>
                            </div>

                            {{-- Garis turun dari Penghulu --}}
                            <div style="display:flex;justify-content:center;height:28px;">
                                <div style="width:3px;background:#1e3a8a;height:100%;"></div>
                            </div>

                            {{-- Cabang horizontal: kiri menuju JT group, kanan menuju Kerani --}}
                            <div style="display:flex;height:28px;margin:0 12px;">
                                <div style="flex:58;border-top:3px solid #1e3a8a;border-left:3px solid #1e3a8a;height:100%;"></div>
                                <div style="flex:42;border-top:3px solid #1e3a8a;border-right:3px solid #1e3a8a;height:100%;"></div>
                            </div>

                            {{-- Level 1: [Juru Tulis I II III] | [Kerani + Kaur] --}}
                            <div style="display:flex;gap:16px;align-items:flex-start;padding:0 8px;">

                                {{-- KIRI: Juru Tulis group --}}
                                <div style="flex:58;display:flex;flex-direction:column;align-items:center;">
                                    {{-- Horizontal + drop untuk 3 JT --}}
                                    <div style="display:flex;width:90%;height:28px;">
                                        <div style="flex:1;border-top:3px solid #1e3a8a;border-left:3px solid #1e3a8a;height:100%;"></div>
                                        <div style="flex:1;border-top:3px solid #1e3a8a;height:100%;"></div>
                                        <div style="flex:1;border-top:3px solid #1e3a8a;border-right:3px solid #1e3a8a;height:100%;"></div>
                                    </div>

                                    {{-- Juru Tulis boxes --}}
                                    @php
                                        $juruTulis = [
                                            ['no' => 'I',   'nama' => 'YUSMIDAR'],
                                            ['no' => 'II',  'nama' => 'JUFRIZAL'],
                                            ['no' => 'III', 'nama' => 'M. ANIZAR'],
                                        ];
                                    @endphp
                                    <div style="display:flex;gap:8px;width:100%;">
                                        @foreach($juruTulis as $jt)
                                        <div style="flex:1;background:#eff6ff;border-radius:10px;padding:.75rem .5rem;
                                                    text-align:center;border:2px solid #bfdbfe;">
                                            <div style="font-size:.63rem;color:#1e3a8a;font-weight:700;
                                                        text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">
                                                Juru Tulis {{ $jt['no'] }}
                                            </div>
                                            <div style="font-size:.78rem;font-weight:800;color:#0b192c;">{{ $jt['nama'] }}</div>
                                        </div>
                                        @endforeach
                                    </div>

                                    {{-- Garis turun ke Kepala Dusun --}}
                                    <div style="display:flex;justify-content:center;height:28px;width:100%;">
                                        <div style="width:3px;background:#1e3a8a;height:100%;"></div>
                                    </div>

                                    {{-- Horizontal + drop untuk 3 Kadus --}}
                                    <div style="display:flex;width:90%;height:28px;">
                                        <div style="flex:1;border-top:3px solid #1e3a8a;border-left:3px solid #1e3a8a;height:100%;"></div>
                                        <div style="flex:1;border-top:3px solid #1e3a8a;height:100%;"></div>
                                        <div style="flex:1;border-top:3px solid #1e3a8a;border-right:3px solid #1e3a8a;height:100%;"></div>
                                    </div>

                                    {{-- Kepala Dusun boxes --}}
                                    @php
                                        $kadus = [
                                            ['no' => '01',  'nama' => 'FITRAH'],
                                            ['no' => '02',  'nama' => 'SUBRANTAS'],
                                            ['no' => '03',  'nama' => 'SAMSUL BAHRI, S. Sos'],
                                        ];
                                    @endphp
                                    <div style="display:flex;gap:8px;width:100%;">
                                        @foreach($kadus as $kd)
                                        <div style="flex:1;background:linear-gradient(135deg,#e3f2fd,#f0f8ff);border-radius:10px;
                                                    padding:.75rem .5rem;text-align:center;border:2px solid #90caf9;">
                                            <div style="font-size:1.1rem;margin-bottom:.3rem;">🏘️</div>
                                            <div style="font-size:.63rem;color:#1565c0;font-weight:700;
                                                        text-transform:uppercase;letter-spacing:.5px;margin-bottom:.25rem;">
                                                Kepala Dusun {{ $kd['no'] }}
                                            </div>
                                            <div style="font-size:.76rem;font-weight:800;color:#0b192c;">{{ $kd['nama'] }}</div>
                                        </div>
                                        @endforeach
                                    </div>

                                </div>

                                {{-- KANAN: Kerani + Kaur --}}
                                <div style="flex:42;display:flex;flex-direction:column;align-items:center;">

                                    {{-- Kerani box --}}
                                    <div style="width:100%;background:linear-gradient(135deg,#eff6ff,#f8fafc);border-radius:12px;
                                                padding:.85rem 1rem;text-align:center;border:2px solid #bfdbfe;">
                                        <div style="font-size:.65rem;color:#1e3a8a;font-weight:700;
                                                    text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Kerani</div>
                                        <div style="font-size:.92rem;font-weight:800;color:#0b192c;">SYUFNO SUSILO. M</div>
                                    </div>

                                    {{-- Garis turun dari Kerani --}}
                                    <div style="width:3px;height:28px;background:#1e3a8a;"></div>

                                    {{-- Horizontal + drop untuk 2 Kaur --}}
                                    <div style="display:flex;width:80%;height:28px;">
                                        <div style="flex:1;border-top:3px solid #1e3a8a;border-left:3px solid #1e3a8a;height:100%;"></div>
                                        <div style="flex:1;border-top:3px solid #1e3a8a;border-right:3px solid #1e3a8a;height:100%;"></div>
                                    </div>

                                     {{-- Kaur boxes --}}
                                     @php
                                         $kaur = [
                                             ['jabatan' => 'Kaur Keuangan',    'nama' => 'NUR AFNI, S. I. P', 'icon' => '💰'],
                                             ['jabatan' => 'Kaur Perencanaan', 'nama' => 'IRWAN SALEH, NST',   'icon' => '📊'],
                                         ];
                                     @endphp
                                     <div style="display:flex;gap:8px;width:100%;">
                                         @foreach($kaur as $k)
                                         <div style="flex:1;background:#fff8e1;border-radius:10px;padding:.75rem .4rem;
                                                     text-align:center;border:2px solid #ffe082;">
                                             <div style="font-size:.95rem;margin-bottom:.2rem;">{{ $k['icon'] }}</div>
                                             <div style="font-size:.58rem;color:#f57f17;font-weight:700;
                                                         text-transform:uppercase;letter-spacing:.4px;margin-bottom:.2rem;">
                                                 {{ $k['jabatan'] }}
                                             </div>
                                             <div style="font-size:.74rem;font-weight:800;color:#1a2e1a;">{{ $k['nama'] }}</div>
                                         </div>
                                         @endforeach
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
