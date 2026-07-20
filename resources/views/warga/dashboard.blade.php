@extends('layouts.app')
@section('title', 'Dashboard Warga')
@section('page-title', 'Dashboard')

@section('content')

{{-- Welcome Banner Glassmorphism --}}
<div class="mb-4 rounded-4 overflow-hidden position-relative"
     style="background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 50%, #43a047 100%);
            min-height: 140px; padding: 2rem;">
    {{-- Decoration circles --}}
    <div style="position:absolute;width:200px;height:200px;border-radius:50%;
                background:rgba(255,255,255,.06);top:-50px;right:60px;"></div>
    <div style="position:absolute;width:120px;height:120px;border-radius:50%;
                background:rgba(255,255,255,.05);bottom:-40px;right:20px;"></div>

    <div class="position-relative" style="z-index:2;">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width:52px;height:52px;border-radius:14px;
                        background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);
                        display:flex;align-items:center;justify-content:center;
                        font-size:1.6rem; backdrop-filter:blur(8px);">
                👋
            </div>
            <div>
                <h4 class="mb-0 fw-800 text-white">Selamat Datang, {{ $user->name }}!</h4>
                @if($warga)
                    <div class="text-white opacity-75" style="font-size:.85rem;">
                        <i class="bi bi-person-badge me-1"></i>NIK: {{ $warga->nik }}
                        &nbsp;·&nbsp;
                        <i class="bi bi-geo-alt me-1"></i>{{ $warga->kartuKeluarga?->dusun ?? 'Desa Benayah' }}
                    </div>
                @else
                    <div class="text-white opacity-75" style="font-size:.85rem;">
                        <i class="bi bi-exclamation-circle me-1"></i>Akun belum terhubung data kependudukan
                    </div>
                @endif
            </div>
        </div>

        {{-- Stats inside banner --}}
        @if($warga)
        <div class="row g-2">
            <div class="col-4">
                <div style="background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);
                            border-radius:12px;padding:.75rem;text-align:center;backdrop-filter:blur(8px);">
                    <div style="font-size:1.5rem;font-weight:900;color:#fff;line-height:1;">{{ $totalSurat }}</div>
                    <div style="font-size:.72rem;color:rgba(255,255,255,.75);margin-top:.2rem;">Total Pengajuan</div>
                </div>
            </div>
            <div class="col-4">
                <div style="background:rgba(245,158,11,.2);border:1px solid rgba(245,158,11,.3);
                            border-radius:12px;padding:.75rem;text-align:center;backdrop-filter:blur(8px);">
                    <div style="font-size:1.5rem;font-weight:900;color:#fde68a;line-height:1;">{{ $suratPending }}</div>
                    <div style="font-size:.72rem;color:rgba(255,255,255,.75);margin-top:.2rem;">Menunggu Proses</div>
                </div>
            </div>
            <div class="col-4">
                <div style="background:rgba(16,185,129,.2);border:1px solid rgba(16,185,129,.3);
                            border-radius:12px;padding:.75rem;text-align:center;backdrop-filter:blur(8px);">
                    <div style="font-size:1.5rem;font-weight:900;color:#6ee7b7;line-height:1;">{{ $suratSelesai }}</div>
                    <div style="font-size:.72rem;color:rgba(255,255,255,.75);margin-top:.2rem;">Selesai</div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Quick Action Cards --}}
@if($warga)
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <a href="{{ route('warga.surat.create') }}" class="text-decoration-none">
            <div class="stat-card d-flex align-items-center gap-3"
                 style="border-left: 4px solid #2e7d32; transition: all .25s;">
                <div class="icon-box"
                     style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9); color:#1b5e20; flex-shrink:0;">
                    <i class="bi bi-file-earmark-plus"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-700" style="color:#1a2e1a;">Ajukan Surat Baru</div>
                    <small class="text-muted">SKTM, Domisili, KTP, dan lainnya</small>
                </div>
                <div style="width:32px;height:32px;background:#e8f5e9;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-arrow-right text-success"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('warga.surat.index') }}" class="text-decoration-none">
            <div class="stat-card d-flex align-items-center gap-3"
                 style="border-left: 4px solid #3b82f6; transition: all .25s;">
                <div class="icon-box"
                     style="background:linear-gradient(135deg,#dbeafe,#bfdbfe); color:#1e40af; flex-shrink:0;">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-700" style="color:#1a2e1a;">Riwayat Pengajuan</div>
                    <small class="text-muted">Cek status surat yang diajukan</small>
                </div>
                @if($suratPending > 0)
                <span class="badge" style="background:#ef4444;color:#fff;font-size:.7rem;animation:badge-pulse 2s infinite;">
                    {{ $suratPending }} Pending
                </span>
                @else
                <div style="width:32px;height:32px;background:#dbeafe;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-arrow-right" style="color:#3b82f6;"></i>
                </div>
                @endif
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('warga.profile') }}" class="text-decoration-none">
            <div class="stat-card d-flex align-items-center gap-3"
                 style="border-left: 4px solid #8b5cf6; transition: all .25s;">
                <div class="icon-box"
                     style="background:linear-gradient(135deg,#ede9fe,#ddd6fe); color:#5b21b6; flex-shrink:0;">
                    <i class="bi bi-person-circle"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-700" style="color:#1a2e1a;">Profil Saya</div>
                    <small class="text-muted">Data kependudukan & password</small>
                </div>
                <div style="width:32px;height:32px;background:#ede9fe;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-arrow-right" style="color:#8b5cf6;"></i>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('home') }}" target="_blank" class="text-decoration-none">
            <div class="stat-card d-flex align-items-center gap-3"
                 style="border-left: 4px solid #f59e0b; transition: all .25s;">
                <div class="icon-box"
                     style="background:linear-gradient(135deg,#fef3c7,#fde68a); color:#92400e; flex-shrink:0;">
                    <i class="bi bi-newspaper"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-700" style="color:#1a2e1a;">Berita Desa</div>
                    <small class="text-muted">Informasi terkini Desa Benayah</small>
                </div>
                <div style="width:32px;height:32px;background:#fef3c7;border-radius:50%;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-box-arrow-up-right" style="color:#f59e0b;font-size:.8rem;"></i>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- Data Kependudukan Preview --}}
<div class="form-card" style="border: 1px solid #e8f5e9;">
    <div class="d-flex align-items-center gap-3 mb-3">
        <div style="width:36px;height:36px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
                    border-radius:10px;display:flex;align-items:center;justify-content:center;color:#1b5e20;">
            <i class="bi bi-person-badge"></i>
        </div>
        <h6 class="mb-0 fw-700" style="color:#1a2e1a;">Data Kependudukan</h6>
        <a href="{{ route('warga.profile') }}" class="btn btn-sm ms-auto"
           style="background:#e8f5e9;color:#2e7d32;border-radius:8px;font-weight:600;font-size:.8rem;">
            Lihat Selengkapnya <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="row g-3" style="font-size:.875rem;">
        <div class="col-sm-6">
            <div style="background:#f8faf8;border-radius:10px;padding:.75rem;">
                <div style="font-size:.7rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">Nama Lengkap</div>
                <div class="fw-600">{{ $warga->nama_lengkap }}</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div style="background:#f8faf8;border-radius:10px;padding:.75rem;">
                <div style="font-size:.7rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">NIK</div>
                <div class="fw-600" style="font-family:monospace;letter-spacing:.5px;">{{ $warga->nik }}</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div style="background:#f8faf8;border-radius:10px;padding:.75rem;">
                <div style="font-size:.7rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">Tempat, Tanggal Lahir</div>
                <div class="fw-600">{{ $warga->tempat_lahir }}, {{ $warga->tanggal_lahir->format('d M Y') }}</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div style="background:#f8faf8;border-radius:10px;padding:.75rem;">
                <div style="font-size:.7rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.2rem;">No. Kartu Keluarga</div>
                <div class="fw-600" style="font-family:monospace;letter-spacing:.5px;">{{ $warga->kartuKeluarga?->no_kk ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>

@else
{{-- Warga belum terhubung --}}
<div class="form-card text-center py-5">
    <div style="width:80px;height:80px;background:#fef3c7;border-radius:20px;
                display:flex;align-items:center;justify-content:center;
                font-size:2.2rem;margin:0 auto 1.25rem;">⚠️</div>
    <h5 class="fw-700 mb-2" style="color:#92400e;">Data Kependudukan Belum Terhubung</h5>
    <p class="text-muted mb-0" style="font-size:.875rem; max-width:380px; margin:0 auto;">
        Akun Anda belum terhubung dengan data kependudukan desa.
        Silakan hubungi kantor desa atau admin untuk melakukan pendaftaran.
    </p>
    <div class="mt-3 p-3 rounded-3 d-inline-block"
         style="background:#fffbeb;border:1px solid #fed7aa;font-size:.82rem;color:#92400e;">
        <i class="bi bi-telephone-fill me-1"></i>Kantor Desa Benayah: (0761) 123-456
    </div>
</div>
@endif

@endsection
