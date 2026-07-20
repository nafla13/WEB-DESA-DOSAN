@extends('layouts.app')
@section('title', 'Riwayat Pengajuan Surat')
@section('page-title', 'Riwayat Pengajuan Surat')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Pengajuan Surat Saya</h5>
        <small class="text-muted">Total: {{ $pengajuans->total() }} pengajuan</small>
    </div>
    <a href="{{ route('warga.surat.create') }}" class="btn btn-primary-custom d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Ajukan Surat Baru
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jenis Surat</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuans as $p)
                    <tr class="{{ $p->status === 'Menunggu' ? 'row-menunggu' : '' }}">
                        <td class="text-muted" style="font-size:.8rem;">{{ $p->id }}</td>
                        <td style="font-size:.875rem; max-width:160px;">{{ $p->jenis_surat }}</td>
                        <td style="font-size:.82rem; color:#6b7280; max-width:200px;">
                            {{ Str::limit($p->keperluan, 60) }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $p->status_color }}">{{ $p->status }}</span>
                        </td>
                        <td style="font-size:.78rem; color:#9ca3af;">{{ $p->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('warga.surat.show', $p) }}"
                               class="btn btn-sm btn-outline-secondary" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-file-earmark-text"></i></div>
                                <h6>Belum ada pengajuan surat</h6>
                                <p>Anda belum pernah mengajukan surat. Klik tombol di bawah untuk mulai.</p>
                                <a href="{{ route('warga.surat.create') }}" class="btn btn-sm btn-primary-custom mt-1">
                                    <i class="bi bi-plus-lg me-1"></i>Ajukan Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pengajuans->hasPages())
        <div class="px-3 py-2 border-top">{{ $pengajuans->links() }}</div>
    @endif
</div>
@endsection
