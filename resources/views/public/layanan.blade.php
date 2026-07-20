@extends('public.layout')
@section('title', 'Layanan Desa')
@section('meta-desc', 'Layanan administrasi Desa Benayah: pengajuan surat keterangan, domisili, SKTM, dan lainnya.')

@section('content')

{{-- Banner --}}
<div class="page-banner">
    <div class="container position-relative" style="z-index:2;">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:rgba(255,255,255,.65);text-decoration:none;">Beranda</a></li>
                <li class="breadcrumb-item active">Layanan</li>
            </ol>
        </nav>
        <h1 class="mb-1">Layanan Administrasi</h1>
        <p style="color:rgba(255,255,255,.75);margin:0;font-size:.92rem;">
            Berbagai layanan desa yang dapat diakses oleh seluruh warga Benayah
        </p>
    </div>
</div>

{{-- Surat Keterangan --}}
<section class="section" id="surat">
    <div class="container">
        <div class="text-center mb-5">
            <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill"
                 style="background:#e8f5e9;font-size:.78rem;color:#2e7d32;font-weight:700;">
                <i class="bi bi-file-earmark-text"></i> Surat Keterangan
            </div>
            <h2 class="section-title">Jenis Surat yang Tersedia</h2>
            <div class="section-underline mx-auto mb-0"></div>
        </div>
        <div class="row g-3 mb-5">
            @php
                $suratList = [
                    ['icon' => '📄', 'nama' => 'Surat Keterangan Tidak Mampu (SKTM)',
                     'desc' => 'Digunakan untuk pengajuan beasiswa, keringanan biaya pendidikan atau layanan kesehatan.',
                     'syarat' => ['KTP/KK asli', 'Surat permohonan', 'Foto 3x4 (2 lembar)']],
                    ['icon' => '🏠', 'nama' => 'Surat Keterangan Domisili',
                     'desc' => 'Keterangan bahwa seseorang bertempat tinggal di wilayah Desa Benayah.',
                     'syarat' => ['KTP asli', 'Surat permohonan', 'KK asli']],
                    ['icon' => '📋', 'nama' => 'Surat Pengantar KTP/KK',
                     'desc' => 'Surat pengantar dari desa untuk pengurusan KTP atau Kartu Keluarga.',
                     'syarat' => ['Formulir F-1.01', 'KK lama', 'Surat pernyataan']],
                    ['icon' => '⚖️', 'nama' => 'Surat Keterangan Kelakuan Baik',
                     'desc' => 'Keterangan bahwa pemohon berkelakuan baik selama berdomisili di desa.',
                     'syarat' => ['KTP asli', 'Surat permohonan', 'Foto 4x6 (2 lembar)']],
                    ['icon' => '💼', 'nama' => 'Surat Keterangan Usaha',
                     'desc' => 'Keterangan bahwa pemohon menjalankan usaha di wilayah Desa Benayah.',
                     'syarat' => ['KTP asli', 'Surat permohonan', 'Bukti usaha']],
                    ['icon' => '🎓', 'nama' => 'Surat Keterangan Belum Bekerja',
                     'desc' => 'Keterangan bahwa pemohon belum memiliki pekerjaan tetap.',
                     'syarat' => ['KTP asli', 'Surat permohonan', 'KK asli']],
                ];
            @endphp
            @foreach($suratList as $surat)
            <div class="col-md-6 col-lg-4">
                <div class="content-card h-100">
                    <div class="p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:48px;height:48px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
                                        border-radius:14px;display:flex;align-items:center;justify-content:center;
                                        font-size:1.5rem;flex-shrink:0;">{{ $surat['icon'] }}</div>
                            <div style="font-weight:700;color:#1a2e1a;font-size:.92rem;line-height:1.3;">{{ $surat['nama'] }}</div>
                        </div>
                        <p style="font-size:.83rem;color:#6b7280;line-height:1.65;margin-bottom:1rem;">
                            {{ $surat['desc'] }}
                        </p>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;
                                    letter-spacing:.5px;color:#9ca3af;margin-bottom:.5rem;">Persyaratan:</div>
                        <ul style="font-size:.82rem;color:#374151;padding-left:1.1rem;margin:0;line-height:1.8;">
                            @foreach($surat['syarat'] as $s)
                            <li>{{ $s }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Cara Pengajuan --}}
        <div class="content-card mb-5">
            <div class="d-flex align-items-center gap-3 px-4 py-3"
                 style="border-bottom:2px solid #e8f5e9;background:#f8faf8;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">🔄</div>
                <h2 class="mb-0 fw-800" style="font-size:1rem;color:#1a2e1a;">Cara Pengajuan Surat</h2>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    @php
                        $steps = [
                            ['num' => '1', 'icon' => 'bi-person-plus', 'title' => 'Daftar / Masuk',
                             'desc' => 'Buat akun warga atau masuk menggunakan akun yang sudah ada.'],
                            ['num' => '2', 'icon' => 'bi-file-earmark-plus', 'title' => 'Isi Formulir',
                             'desc' => 'Pilih jenis surat dan isi formulir pengajuan dengan lengkap dan benar.'],
                            ['num' => '3', 'icon' => 'bi-clock-history', 'title' => 'Tunggu Proses',
                             'desc' => 'Admin desa akan memproses pengajuan Anda dalam 1–3 hari kerja.'],
                            ['num' => '4', 'icon' => 'bi-check-circle', 'title' => 'Ambil Surat',
                             'desc' => 'Setelah selesai, ambil surat di kantor desa sesuai keterangan admin.'],
                        ];
                    @endphp
                    @foreach($steps as $step)
                    <div class="col-sm-6 col-lg-3">
                        <div style="text-align:center;padding:1rem;">
                            <div style="width:52px;height:52px;border-radius:50%;
                                        background:linear-gradient(135deg,#1b5e20,#43a047);
                                        display:flex;align-items:center;justify-content:center;
                                        margin:0 auto .85rem;
                                        box-shadow:0 4px 14px rgba(46,125,50,.3);">
                                <i class="bi {{ $step['icon'] }}" style="color:#fff;font-size:1.2rem;"></i>
                            </div>
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;
                                        letter-spacing:.5px;color:#9ca3af;margin-bottom:.25rem;">Langkah {{ $step['num'] }}</div>
                            <div style="font-weight:700;color:#1a2e1a;font-size:.9rem;margin-bottom:.4rem;">{{ $step['title'] }}</div>
                            <div style="font-size:.8rem;color:#6b7280;line-height:1.6;">{{ $step['desc'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- CTA --}}
        <div class="row g-3">
            <div class="col-md-6">
                <div class="content-card h-100 d-flex align-items-center gap-4 p-4"
                     style="border-left:4px solid #2e7d32;">
                    <div style="font-size:2.5rem;flex-shrink:0;">💻</div>
                    <div>
                        <div style="font-weight:800;font-size:1rem;color:#1a2e1a;margin-bottom:.35rem;">Ajukan Secara Online</div>
                        <div style="font-size:.83rem;color:#6b7280;margin-bottom:.85rem;line-height:1.6;">
                            Masuk ke portal warga dan ajukan surat keterangan kapan saja, dari mana saja.
                        </div>
                        <a href="{{ route('login') }}"
                           style="background:linear-gradient(135deg,#1b5e20,#2e7d32);color:#fff;
                                  padding:.55rem 1.25rem;border-radius:8px;font-weight:700;
                                  font-size:.85rem;text-decoration:none;display:inline-block;">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Portal
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="content-card h-100 d-flex align-items-center gap-4 p-4"
                     style="border-left:4px solid #f59e0b;">
                    <div style="font-size:2.5rem;flex-shrink:0;">🏢</div>
                    <div>
                        <div style="font-weight:800;font-size:1rem;color:#1a2e1a;margin-bottom:.35rem;">Datang Langsung</div>
                        <div style="font-size:.83rem;color:#6b7280;line-height:1.6;">
                            <div class="mb-1"><i class="bi bi-geo-alt text-success me-1"></i>Kantor Desa Benayah, Kec. Pusako</div>
                            <div class="mb-1"><i class="bi bi-clock text-success me-1"></i>Senin–Jumat, 08.00–15.00 WIB</div>
                            <div><i class="bi bi-telephone text-success me-1"></i>(0761) 123-456</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
