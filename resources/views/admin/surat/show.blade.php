@extends('layouts.app')
@section('title', 'Detail Pengajuan #' . $pengajuanSurat->id)
@section('page-title', 'Detail Pengajuan Surat')

@push('styles')
<style>
    @media print {
        .sidebar, .topbar, .no-print, nav, footer, .btn, form { display: none !important; }
        .main-wrapper { margin-left: 0 !important; }
        .page-content { padding: 0 !important; }
        .print-only { display: block !important; }
        body { background: #fff !important; }
        .form-card { box-shadow: none !important; border: 1px solid #ccc !important; }
    }
    .print-only { display: none; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center gap-2 mb-4 no-print">
    <a href="{{ route('admin.surat.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <div class="ms-1">
        <h5 class="mb-0 fw-700">Pengajuan #{{ str_pad($pengajuanSurat->id, 5, '0', STR_PAD_LEFT) }}</h5>
    </div>
    <span class="badge bg-{{ $pengajuanSurat->status_color }} ms-1" style="font-size:.85rem;">
        {{ $pengajuanSurat->status }}
    </span>
    <div class="ms-auto d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm no-print"
                style="background:linear-gradient(135deg,#1565c0,#1976d2);color:#fff;border:none;border-radius:8px;font-weight:600;">
            <i class="bi bi-printer me-1"></i>Cetak Surat
        </button>
        <button class="btn btn-sm btn-outline-danger no-print"
                data-delete-url="{{ route('admin.surat.destroy', $pengajuanSurat) }}"
                data-delete-title="Hapus Pengajuan?"
                data-delete-msg="Pengajuan #{{ str_pad($pengajuanSurat->id, 5, '0', STR_PAD_LEFT) }} dari {{ $pengajuanSurat->warga?->nama_lengkap }} akan dihapus permanen.">
            <i class="bi bi-trash me-1"></i>Hapus
        </button>
    </div>
</div>

{{-- Print Header (hanya tampil saat print) --}}
<div class="print-only text-center mb-4" style="border-bottom:2px solid #2e7d32;padding-bottom:1rem;">
    <h3 style="color:#1b5e20;font-weight:800;">PEMERINTAH DESA BENAYAH</h3>
    <p style="margin:0;font-size:.9rem;">Kecamatan Pusako · Kabupaten Siak · Provinsi Riau</p>
    <h4 class="mt-3" style="text-transform:uppercase;letter-spacing:2px;">Surat Pengajuan: {{ $pengajuanSurat->jenis_surat }}</h4>
    <p style="color:#666;font-size:.85rem;">No. {{ str_pad($pengajuanSurat->id, 5, '0', STR_PAD_LEFT) }} / SID / {{ $pengajuanSurat->created_at->format('Y') }}</p>
</div>

<div class="row g-3">
    <div class="col-md-7">
        {{-- Info Pengajuan --}}
        <div class="form-card mb-3 p-0 overflow-hidden">
            <div class="px-4 py-3 d-flex align-items-center gap-3"
                 style="background:linear-gradient(90deg,#f8faf8,#fff);border-bottom:2px solid #e8f5e9;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#e8f5e9,#c8e6c9);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;color:#1b5e20;">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <h6 class="mb-0 fw-700" style="color:#1a2e1a;">Info Pengajuan</h6>
                <span class="badge ms-auto bg-{{ $pengajuanSurat->status_color }}">{{ $pengajuanSurat->status }}</span>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div style="background:#f8faf8;border-radius:10px;padding:.8rem;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Jenis Surat</div>
                            <div class="fw-600" style="color:#111827;">{{ $pengajuanSurat->jenis_surat }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="background:#f8faf8;border-radius:10px;padding:.8rem;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Tanggal Pengajuan</div>
                            <div class="fw-600" style="color:#111827;">{{ $pengajuanSurat->created_at->isoFormat('D MMMM YYYY, HH:mm') }} WIB</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#f8faf8;border-radius:10px;padding:.8rem;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Keperluan / Keterangan</div>
                            <div style="color:#374151;line-height:1.7;">{{ $pengajuanSurat->keperluan }}</div>
                        </div>
                    </div>
                    @if($pengajuanSurat->keterangan_admin)
                    <div class="col-12">
                        <div style="background:{{ $pengajuanSurat->status==='Ditolak' ? '#fef2f2' : '#f0fdf4' }};
                                    border:1px solid {{ $pengajuanSurat->status==='Ditolak' ? '#fecaca' : '#bbf7d0' }};
                                    border-radius:10px;padding:.8rem;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">
                                <i class="bi bi-chat-left-text me-1"></i>Keterangan Admin
                            </div>
                            <div style="color:{{ $pengajuanSurat->status==='Ditolak' ? '#991b1b' : '#166534' }};line-height:1.7;">
                                {{ $pengajuanSurat->keterangan_admin }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Data Pemohon --}}
        @if($pengajuanSurat->warga)
        <div class="form-card p-0 overflow-hidden">
            <div class="px-4 py-3 d-flex align-items-center gap-3"
                 style="background:linear-gradient(90deg,#f8faf8,#fff);border-bottom:2px solid #e8f5e9;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;color:#1e40af;">
                    <i class="bi bi-person"></i>
                </div>
                <h6 class="mb-0 fw-700" style="color:#1a2e1a;">Data Pemohon</h6>
                <a href="{{ route('admin.warga.show', $pengajuanSurat->warga) }}"
                   class="btn btn-sm ms-auto no-print"
                   style="background:#dbeafe;color:#1e40af;border-radius:8px;font-weight:600;font-size:.78rem;">
                    Lihat Profil <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    @php
                        $warga = $pengajuanSurat->warga;
                        $pemohon = [
                            ['label' => 'Nama Lengkap', 'value' => $warga->nama_lengkap],
                            ['label' => 'NIK', 'value' => $warga->nik, 'mono' => true],
                            ['label' => 'Tempat, Tgl Lahir', 'value' => $warga->tempat_lahir . ', ' . $warga->tanggal_lahir->format('d M Y')],
                            ['label' => 'Pekerjaan', 'value' => $warga->pekerjaan],
                        ];
                    @endphp
                    @foreach($pemohon as $f)
                    <div class="col-sm-6">
                        <div style="background:#f8faf8;border-radius:10px;padding:.8rem;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">{{ $f['label'] }}</div>
                            <div class="fw-600" style="color:#111827;{{ ($f['mono'] ?? false) ? 'font-family:monospace;letter-spacing:.5px;' : '' }}">{{ $f['value'] }}</div>
                        </div>
                    </div>
                    @endforeach
                    @if($warga->kartuKeluarga)
                    <div class="col-12">
                        <div style="background:linear-gradient(90deg,#e8f5e9,#f1f8f1);border:1px solid #c8e6c9;border-radius:10px;padding:.8rem;">
                            <div style="font-size:.68rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;">Alamat</div>
                            <div class="fw-600" style="color:#111827;">
                                {{ $warga->kartuKeluarga->alamat }},
                                RT {{ $warga->kartuKeluarga->rt }}/RW {{ $warga->kartuKeluarga->rw }},
                                Dusun {{ $warga->kartuKeluarga->dusun }}, Desa Benayah
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- RIGHT: Update Status --}}
    <div class="col-md-5 no-print">
        {{-- Status Update Form --}}
        <div class="form-card mb-3 p-0 overflow-hidden">
            <div class="px-4 py-3 d-flex align-items-center gap-3"
                 style="background:linear-gradient(90deg,#f8faf8,#fff);border-bottom:2px solid #fde68a;">
                <div style="width:36px;height:36px;background:linear-gradient(135deg,#fef3c7,#fde68a);
                            border-radius:10px;display:flex;align-items:center;justify-content:center;color:#92400e;">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
                <h6 class="mb-0 fw-700" style="color:#1a2e1a;">Update Status</h6>
            </div>
            <div class="p-4">
                <form method="POST" action="{{ route('admin.surat.update-status', $pengajuanSurat) }}">
                    @csrf @method('PATCH')

                    {{-- Status Selector Visual --}}
                    <div class="mb-3">
                        <label class="form-label">Status Pengajuan</label>
                        <div class="row g-2">
                            @foreach(['Menunggu' => 'warning', 'Diproses' => 'info', 'Selesai' => 'success', 'Ditolak' => 'danger'] as $s => $c)
                            <div class="col-6">
                                <label style="cursor:pointer;display:block;">
                                    <input type="radio" name="status" value="{{ $s }}"
                                           {{ $pengajuanSurat->status === $s ? 'checked' : '' }}
                                           class="d-none status-radio" id="status_{{ $s }}">
                                    <div class="status-option p-2 text-center rounded-3 border"
                                         style="font-size:.82rem;font-weight:600;transition:all .15s;
                                                border-color: {{ $pengajuanSurat->status === $s ? 'var(--primary)' : '#e5e7eb' }};
                                                background: {{ $pengajuanSurat->status === $s ? '#e8f5e9' : '#fff' }};
                                                color: {{ $pengajuanSurat->status === $s ? '#1b5e20' : '#6b7280' }};">
                                        <span class="badge bg-{{ $c }} d-block mb-1">{{ $s }}</span>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan untuk Warga</label>
                        <textarea name="keterangan_admin" rows="4"
                                  class="form-control @error('keterangan_admin') is-invalid @enderror"
                                  placeholder="Contoh: Dokumen dapat diambil Senin, 9 Juni 2025..."
                                  maxlength="500">{{ old('keterangan_admin', $pengajuanSurat->keterangan_admin) }}</textarea>
                        @error('keterangan_admin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- Timeline Status --}}
        <div class="form-card p-0 overflow-hidden">
            <div class="px-4 py-3"
                 style="background:linear-gradient(90deg,#f8faf8,#fff);border-bottom:1px solid #e5e7eb;">
                <span class="fw-700" style="font-size:.875rem;color:#1a2e1a;">
                    <i class="bi bi-clock-history me-2 text-muted"></i>Riwayat Status
                </span>
            </div>
            <div class="p-4">
                @php
                    $statuses = [
                        ['Diajukan', $pengajuanSurat->created_at, '#f59e0b', true],
                        ['Diproses', in_array($pengajuanSurat->status, ['Diproses','Selesai','Ditolak']) ? $pengajuanSurat->updated_at : null, '#3b82f6', in_array($pengajuanSurat->status, ['Diproses','Selesai','Ditolak'])],
                        [$pengajuanSurat->status === 'Ditolak' ? 'Ditolak' : 'Selesai', $pengajuanSurat->status === 'Selesai' || $pengajuanSurat->status === 'Ditolak' ? $pengajuanSurat->updated_at : null, $pengajuanSurat->status === 'Ditolak' ? '#ef4444' : '#10b981', $pengajuanSurat->status === 'Selesai' || $pengajuanSurat->status === 'Ditolak'],
                    ];
                @endphp
                <div style="padding-left:1.5rem; position:relative;">
                    <div style="position:absolute;left:.45rem;top:.5rem;bottom:.5rem;width:2px;background:#e5e7eb;"></div>
                    @foreach($statuses as [$label, $date, $color, $done])
                    <div class="d-flex gap-2 mb-3 position-relative {{ !$done ? 'opacity-40' : '' }}">
                        <div style="width:12px;height:12px;border-radius:50%;
                                    background:{{ $done ? $color : '#e5e7eb' }};
                                    border:2px solid #fff;
                                    box-shadow:{{ $done ? '0 0 0 2px '.$color : 'none' }};
                                    position:absolute;left:-1.55rem;top:.15rem;flex-shrink:0;"></div>
                        <div>
                            <div style="font-size:.82rem;font-weight:600;color:#374151;">{{ $label }}</div>
                            <div style="font-size:.73rem;color:#9ca3af;">
                                {{ $date ? $date->format('d M Y, H:i') . ' WIB' : 'Menunggu...' }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Visual radio status selector
    document.querySelectorAll('.status-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.status-option').forEach(el => {
                el.style.borderColor = '#e5e7eb';
                el.style.background  = '#fff';
                el.style.color       = '#6b7280';
            });
            const opt = radio.nextElementSibling;
            opt.style.borderColor = '#2e7d32';
            opt.style.background  = '#e8f5e9';
            opt.style.color       = '#1b5e20';
        });
    });
</script>
@endpush
