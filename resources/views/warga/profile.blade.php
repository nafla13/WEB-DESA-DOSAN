@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row g-4">

    {{-- LEFT: Profile Card --}}
    <div class="col-md-4">
        {{-- Gradient Avatar Card --}}
        <div class="form-card p-0 overflow-hidden mb-3">
            {{-- Gradient Header --}}
            <div class="text-center py-4 px-3 position-relative"
                 style="background: linear-gradient(135deg, #1b5e20, #2e7d32, #43a047);">
                <div style="position:absolute;width:150px;height:150px;border-radius:50%;
                            background:rgba(255,255,255,.05);top:-40px;right:-20px;"></div>
                {{-- Avatar --}}
                @php
                    $name = $user->name;
                    $initials = collect(explode(' ', $name))->take(2)->map(fn($w) => strtoupper($w[0]))->implode('');
                    $colors = ['#ef4444','#3b82f6','#8b5cf6','#f59e0b','#10b981','#ec4899'];
                    $color  = $colors[crc32($name) % count($colors)];
                @endphp
                <div class="mx-auto mb-3 position-relative" style="width:fit-content;">
                    <div style="width:84px;height:84px;border-radius:50%;
                                background:{{ $color }};
                                display:flex;align-items:center;justify-content:center;
                                font-size:2rem;color:#fff;font-weight:800;
                                border:4px solid rgba(255,255,255,.3);
                                box-shadow:0 8px 24px rgba(0,0,0,.3);">
                        {{ $initials }}
                    </div>
                    <div style="position:absolute;bottom:2px;right:2px;
                                width:18px;height:18px;background:#10b981;
                                border:2px solid #fff;border-radius:50%;" title="Aktif"></div>
                </div>
                <h5 class="fw-800 mb-1 text-white">{{ $user->name }}</h5>
                <div class="text-white opacity-75" style="font-size:.82rem;">{{ $user->email }}</div>
            </div>
            {{-- Info Below --}}
            <div class="p-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge" style="background:#e8f5e9;color:#2e7d32;font-size:.8rem;padding:.4rem .8rem;">
                        <i class="bi bi-person-check me-1"></i>Warga Terdaftar
                    </span>
                </div>
                @if($warga)
                <div style="font-size:.82rem;color:#6b7280;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-fingerprint text-success"></i>
                        <span><strong>NIK:</strong> {{ $warga->nik }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-geo-alt text-success"></i>
                        <span>{{ $warga->kartuKeluarga?->dusun ?? 'Desa Benayah' }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-cake text-success"></i>
                        <span>{{ $warga->umur }} tahun</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="form-card p-0 overflow-hidden">
            <div class="px-3 py-2" style="background:#f8faf8;border-bottom:1px solid #e9ede9;">
                <span style="font-size:.75rem;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:.5px;">Navigasi Cepat</span>
            </div>
            <div class="p-2">
                <a href="{{ route('warga.dashboard') }}"
                   class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none"
                   style="transition:background .15s;color:#374151;"
                   onmouseover="this.style.background='#f8faf8'" onmouseout="this.style.background=''">
                    <i class="bi bi-house text-success" style="width:20px;text-align:center;"></i>
                    <span style="font-size:.875rem;">Dashboard</span>
                </a>
                <a href="{{ route('warga.surat.index') }}"
                   class="d-flex align-items-center gap-3 p-2 rounded-3 text-decoration-none"
                   style="transition:background .15s;color:#374151;"
                   onmouseover="this.style.background='#f8faf8'" onmouseout="this.style.background=''">
                    <i class="bi bi-file-earmark-text text-primary" style="width:20px;text-align:center;"></i>
                    <span style="font-size:.875rem;">Pengajuan Surat</span>
                </a>
            </div>
        </div>
    </div>

    {{-- RIGHT --}}
    <div class="col-md-8">
        {{-- Data Kependudukan --}}
        @if($warga)
        <div class="form-card mb-4 p-0 overflow-hidden">
            {{-- Card Header --}}
            <div class="d-flex align-items-center gap-3 px-4 py-3"
                 style="background:linear-gradient(90deg,#f8faf8,#fff);border-bottom:2px solid #e8f5e9;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;color:#1b5e20;">
                    <i class="bi bi-person-badge"></i>
                </div>
                <h6 class="mb-0 fw-700" style="color:#1a2e1a;">Data Kependudukan</h6>
                <span class="badge ms-auto" style="background:#e8f5e9;color:#2e7d32;font-size:.75rem;">
                    <i class="bi bi-check-circle me-1"></i>Terverifikasi
                </span>
            </div>

            <div class="p-4">
                <div class="row g-3">
                    @php
                        $fields = [
                            ['label' => 'NIK', 'value' => $warga->nik, 'icon' => 'bi-fingerprint', 'mono' => true],
                            ['label' => 'Nama Lengkap', 'value' => $warga->nama_lengkap, 'icon' => 'bi-person'],
                            ['label' => 'Tempat, Tanggal Lahir', 'value' => $warga->tempat_lahir . ', ' . $warga->tanggal_lahir->format('d M Y'), 'icon' => 'bi-calendar3'],
                            ['label' => 'Jenis Kelamin', 'value' => $warga->jenis_kelamin, 'icon' => 'bi-gender-ambiguous'],
                            ['label' => 'Agama', 'value' => $warga->agama, 'icon' => 'bi-moon-stars'],
                            ['label' => 'Pendidikan', 'value' => $warga->pendidikan, 'icon' => 'bi-mortarboard'],
                            ['label' => 'Pekerjaan', 'value' => $warga->pekerjaan, 'icon' => 'bi-briefcase'],
                            ['label' => 'Status Perkawinan', 'value' => $warga->status_perkawinan, 'icon' => 'bi-heart'],
                        ];
                    @endphp

                    @foreach($fields as $field)
                    <div class="col-sm-6">
                        <div style="background:#f8faf8;border-radius:10px;padding:.8rem;border:1px solid #eef2ee;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;
                                        letter-spacing:.6px;margin-bottom:.3rem;display:flex;align-items:center;gap:.35rem;">
                                <i class="bi {{ $field['icon'] }}" style="color:#43a047;"></i>
                                {{ $field['label'] }}
                            </div>
                            <div class="fw-600" style="color:#111827;font-size:.9rem;{{ ($field['mono'] ?? false) ? 'font-family:monospace;letter-spacing:.5px;' : '' }}">
                                {{ $field['value'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach

                    {{-- KK Section --}}
                    @if($warga->kartuKeluarga)
                    <div class="col-12">
                        <div style="background:linear-gradient(90deg,#e8f5e9,#f1f8f1);
                                    border-radius:10px;padding:.9rem;border:1px solid #c8e6c9;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;
                                        letter-spacing:.6px;margin-bottom:.5rem;display:flex;align-items:center;gap:.35rem;">
                                <i class="bi bi-house-door" style="color:#2e7d32;"></i>Kartu Keluarga
                            </div>
                            <div class="row g-2">
                                <div class="col-sm-4">
                                    <div style="font-size:.7rem;color:#6b7280;">No. KK</div>
                                    <div class="fw-700" style="font-family:monospace;font-size:.85rem;color:#1b5e20;">{{ $warga->kartuKeluarga->no_kk }}</div>
                                </div>
                                <div class="col-sm-4">
                                    <div style="font-size:.7rem;color:#6b7280;">Kepala Keluarga</div>
                                    <div class="fw-600" style="font-size:.85rem;">{{ $warga->kartuKeluarga->kepala_keluarga }}</div>
                                </div>
                                <div class="col-sm-4">
                                    <div style="font-size:.7rem;color:#6b7280;">Alamat</div>
                                    <div class="fw-600" style="font-size:.85rem;">
                                        RT {{ $warga->kartuKeluarga->rt }}/RW {{ $warga->kartuKeluarga->rw }},
                                        Dusun {{ $warga->kartuKeluarga->dusun }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @else
        <div class="alert d-flex align-items-center gap-3 mb-4"
             style="background:#fffbeb;border:1px solid #fed7aa;border-radius:12px;color:#92400e;">
            <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
            <div>Data kependudukan Anda belum terhubung. Silakan hubungi Admin Desa.</div>
        </div>
        @endif

        {{-- Change Password --}}
        <div class="form-card p-0 overflow-hidden">
            <div class="d-flex align-items-center gap-3 px-4 py-3"
                 style="background:linear-gradient(90deg,#f8faf8,#fff);border-bottom:2px solid #e5e7eb;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#fef3c7,#fde68a);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;color:#92400e;">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h6 class="mb-0 fw-700" style="color:#1a2e1a;">Keamanan Akun</h6>
            </div>
            <div class="p-4">
                <form method="POST" action="{{ route('warga.profile.update-password') }}">
                    @csrf @method('PATCH')

                    @if($errors->any())
                        <div class="alert mb-3"
                             style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;color:#991b1b;font-size:.875rem;">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            @foreach($errors->all() as $error){{ $error }}<br>@endforeach
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Password Saat Ini</label>
                            <input type="password" name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   placeholder="Password lama">
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 karakter">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control" placeholder="Ulangi password baru">
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-shield-check me-1"></i>Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
