@extends('layouts.app')
@section('title', 'Pengajuan Surat')
@section('page-title', 'Pengajuan Surat')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h5 class="mb-0 fw-700">Daftar Pengajuan Surat</h5>
    <span class="badge bg-warning text-dark fs-6">
        <i class="bi bi-clock me-1"></i>{{ \App\Models\PengajuanSurat::pending()->count() }} Menunggu
    </span>
</div>

<div class="form-card mb-3 p-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau NIK warga..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-fill">Filter</button>
            <a href="{{ route('admin.surat.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Warga</th>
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
                        <td>
                            <div class="fw-500" style="font-size:.875rem;">{{ $p->warga->nama_lengkap ?? '-' }}</div>
                            <small class="text-muted">{{ $p->warga->nik ?? '' }}</small>
                        </td>
                        <td style="font-size:.82rem; max-width:180px;">{{ $p->jenis_surat }}</td>
                        <td style="font-size:.82rem; max-width:200px; color:#6b7280;">
                            {{ Str::limit($p->keperluan, 60) }}
                        </td>
                        <td><span class="badge bg-{{ $p->status_color }}">{{ $p->status }}</span></td>
                        <td style="font-size:.78rem; color:#9ca3af;">{{ $p->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.surat.show', $p) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-envelope-paper"></i></div>
                                <h6>Belum ada pengajuan surat</h6>
                                <p>Pengajuan surat dari warga akan muncul di sini.</p>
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
