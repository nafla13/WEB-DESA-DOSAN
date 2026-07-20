@extends('layouts.app')

@section('title', 'Detail Pengajuan Surat')
@section('page-title', 'Detail Pengajuan Surat')

@section('content')
<div class="mb-3">
    <a href="{{ route('warga.surat.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
    </a>
</div>

<div class="row g-4">
    {{-- Detail Utama --}}
    <div class="col-lg-8">
        <div class="form-card">
            <div class="d-flex align-items-start justify-content-between mb-4">
                <div>
                    <h5 class="fw-700 mb-1">{{ $pengajuanSurat->jenis_surat }}</h5>
                    <small class="text-muted">
                        Diajukan pada {{ $pengajuanSurat->created_at->isoFormat('dddd, D MMMM YYYY [pukul] HH:mm') }} WIB
                    </small>
                </div>
                <span class="badge bg-{{ $pengajuanSurat->status_color }} fs-6">
                    {{ $pengajuanSurat->status }}
                </span>
            </div>

            {{-- Keperluan --}}
            <div class="mb-4">
                <label class="form-label text-muted" style="font-size:.8rem; text-transform:uppercase; letter-spacing:.5px;">
                    Keperluan Surat
                </label>
                <div style="background: #f9fafb; border-radius: 10px; padding: 1rem; font-size:.95rem; line-height:1.7; color:#374151; border: 1px solid #e5e7eb;">
                    {{ $pengajuanSurat->keperluan }}
                </div>
            </div>

            {{-- Keterangan Admin (jika ada) --}}
            @if($pengajuanSurat->keterangan_admin)
            <div class="mb-4">
                <label class="form-label text-muted" style="font-size:.8rem; text-transform:uppercase; letter-spacing:.5px;">
                    Keterangan dari Admin
                </label>
                <div style="background: {{ $pengajuanSurat->status === 'Ditolak' ? '#fef2f2' : '#f0fdf4' }}; border-radius: 10px; padding: 1rem; font-size:.95rem; line-height:1.7; border: 1px solid {{ $pengajuanSurat->status === 'Ditolak' ? '#fecaca' : '#bbf7d0' }}; color: {{ $pengajuanSurat->status === 'Ditolak' ? '#991b1b' : '#166534' }};">
                    <i class="bi bi-{{ $pengajuanSurat->status === 'Ditolak' ? 'x-circle-fill' : 'info-circle-fill' }} me-2"></i>
                    {{ $pengajuanSurat->keterangan_admin }}
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Sidebar Info --}}
    <div class="col-lg-4">
        {{-- Status Timeline --}}
        <div class="form-card mb-3">
            <h6 class="fw-600 mb-3" style="font-size:.875rem;">
                <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Status
            </h6>
            <div class="position-relative" style="padding-left: 1.5rem;">
                {{-- Garis vertikal --}}
                <div style="position:absolute; left:.45rem; top:.5rem; bottom:.5rem; width:2px; background:#e5e7eb;"></div>

                {{-- Status: Menunggu --}}
                <div class="d-flex gap-2 mb-3 position-relative">
                    <div style="width:12px; height:12px; border-radius:50%; background: #f59e0b; border:2px solid #fff; box-shadow:0 0 0 2px #f59e0b; position:absolute; left:-1.5rem; top:.15rem; flex-shrink:0;"></div>
                    <div>
                        <div style="font-size:.82rem; font-weight:600; color:#374151;">Pengajuan Dikirim</div>
                        <div style="font-size:.75rem; color:#9ca3af;">{{ $pengajuanSurat->created_at->format('d M Y, H:i') }} WIB</div>
                    </div>
                </div>

                {{-- Status: Diproses --}}
                @if(in_array($pengajuanSurat->status, ['Diproses','Selesai','Ditolak']))
                <div class="d-flex gap-2 mb-3 position-relative">
                    <div style="width:12px; height:12px; border-radius:50%; background:#3b82f6; border:2px solid #fff; box-shadow:0 0 0 2px #3b82f6; position:absolute; left:-1.5rem; top:.15rem; flex-shrink:0;"></div>
                    <div>
                        <div style="font-size:.82rem; font-weight:600; color:#374151;">Sedang Diproses Admin</div>
                        <div style="font-size:.75rem; color:#9ca3af;">{{ $pengajuanSurat->updated_at->format('d M Y, H:i') }} WIB</div>
                    </div>
                </div>
                @else
                <div class="d-flex gap-2 mb-3 position-relative" style="opacity:.4;">
                    <div style="width:12px; height:12px; border-radius:50%; background:#e5e7eb; border:2px solid #fff; position:absolute; left:-1.5rem; top:.15rem; flex-shrink:0;"></div>
                    <div>
                        <div style="font-size:.82rem; color:#9ca3af;">Menunggu diproses admin...</div>
                    </div>
                </div>
                @endif

                {{-- Status: Selesai / Ditolak --}}
                @if($pengajuanSurat->status === 'Selesai')
                <div class="d-flex gap-2 position-relative">
                    <div style="width:12px; height:12px; border-radius:50%; background:#10b981; border:2px solid #fff; box-shadow:0 0 0 2px #10b981; position:absolute; left:-1.5rem; top:.15rem; flex-shrink:0;"></div>
                    <div>
                        <div style="font-size:.82rem; font-weight:600; color:#059669;">Selesai ✓</div>
                        <div style="font-size:.75rem; color:#9ca3af;">{{ $pengajuanSurat->updated_at->format('d M Y, H:i') }} WIB</div>
                    </div>
                </div>
                @elseif($pengajuanSurat->status === 'Ditolak')
                <div class="d-flex gap-2 position-relative">
                    <div style="width:12px; height:12px; border-radius:50%; background:#ef4444; border:2px solid #fff; box-shadow:0 0 0 2px #ef4444; position:absolute; left:-1.5rem; top:.15rem; flex-shrink:0;"></div>
                    <div>
                        <div style="font-size:.82rem; font-weight:600; color:#dc2626;">Ditolak ✗</div>
                        <div style="font-size:.75rem; color:#9ca3af;">{{ $pengajuanSurat->updated_at->format('d M Y, H:i') }} WIB</div>
                    </div>
                </div>
                @else
                <div class="d-flex gap-2 position-relative" style="opacity:.4;">
                    <div style="width:12px; height:12px; border-radius:50%; background:#e5e7eb; border:2px solid #fff; position:absolute; left:-1.5rem; top:.15rem; flex-shrink:0;"></div>
                    <div>
                        <div style="font-size:.82rem; color:#9ca3af;">Menunggu keputusan...</div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Info Pengajuan --}}
        <div class="form-card">
            <h6 class="fw-600 mb-3" style="font-size:.875rem;">
                <i class="bi bi-info-circle me-2 text-primary"></i>Informasi Pengajuan
            </h6>
            <table style="width:100%; font-size:.85rem;">
                <tr>
                    <td style="color:#6b7280; padding:.4rem 0; width:40%;">No. Pengajuan</td>
                    <td style="font-weight:600; color:#111827;">#{{ str_pad($pengajuanSurat->id, 5, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr>
                    <td style="color:#6b7280; padding:.4rem 0;">Jenis Surat</td>
                    <td style="font-weight:600; color:#111827;">{{ $pengajuanSurat->jenis_surat }}</td>
                </tr>
                <tr>
                    <td style="color:#6b7280; padding:.4rem 0;">Status</td>
                    <td>
                        <span class="badge bg-{{ $pengajuanSurat->status_color }}">{{ $pengajuanSurat->status }}</span>
                    </td>
                </tr>
                <tr>
                    <td style="color:#6b7280; padding:.4rem 0;">Tanggal Ajuan</td>
                    <td style="color:#374151;">{{ $pengajuanSurat->created_at->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td style="color:#6b7280; padding:.4rem 0;">Terakhir Update</td>
                    <td style="color:#374151;">{{ $pengajuanSurat->updated_at->diffForHumans() }}</td>
                </tr>
            </table>

            @if($pengajuanSurat->status === 'Menunggu')
            <div class="mt-3 p-2" style="background:#fffbeb; border-radius:8px; border:1px solid #fed7aa; font-size:.8rem; color:#92400e;">
                <i class="bi bi-hourglass-split me-1"></i>
                Pengajuan Anda sedang menunggu proses dari admin desa. Mohon bersabar.
            </div>
            @elseif($pengajuanSurat->status === 'Selesai')
            <div class="mt-3 p-2" style="background:#f0fdf4; border-radius:8px; border:1px solid #bbf7d0; font-size:.8rem; color:#166534;">
                <i class="bi bi-check-circle-fill me-1"></i>
                Surat Anda telah selesai diproses. Silakan ambil ke kantor desa.
            </div>
            @endif
        </div>

        <div class="mt-3 text-center">
            <a href="{{ route('warga.surat.create') }}" class="btn btn-primary-custom w-100">
                <i class="bi bi-plus-lg me-1"></i>Ajukan Surat Baru
            </a>
        </div>
    </div>
</div>
@endsection
