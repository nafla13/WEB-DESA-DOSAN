@extends('layouts.app')
@section('title', 'Kartu Keluarga')
@section('page-title', 'Data Kartu Keluarga')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Daftar Kartu Keluarga</h5>
        <small class="text-muted">Total: {{ $kartuKeluargas->total() }} KK terdaftar</small>
    </div>
    <a href="{{ route('admin.kk.create') }}" class="btn btn-primary-custom d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i> Tambah KK
    </a>
</div>

<div class="form-card mb-3 p-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-7">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari No. KK, Kepala Keluarga, atau Dusun..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-5 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-fill">Cari</button>
            <a href="{{ route('admin.kk.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. KK</th>
                    <th>Kepala Keluarga</th>
                    <th>Alamat</th>
                    <th>RT/RW</th>
                    <th>Dusun</th>
                    <th>Anggota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kartuKeluargas as $kk)
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">{{ $kartuKeluargas->firstItem() + $loop->index }}</td>
                        <td><code style="font-size:.8rem; color:#1a6b3c;">{{ $kk->no_kk }}</code></td>
                        <td class="fw-500">{{ $kk->kepala_keluarga }}</td>
                        <td style="font-size:.82rem; max-width:200px;">{{ Str::limit($kk->alamat, 50) }}</td>
                        <td style="font-size:.82rem;">{{ $kk->rt }} / {{ $kk->rw }}</td>
                        <td style="font-size:.82rem;">{{ $kk->dusun }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-people me-1"></i>{{ $kk->wargas_count }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.kk.show', $kk) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.kk.edit', $kk) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.kk.destroy', $kk) }}" onsubmit="return confirm('Hapus KK ini? Semua data warga dalam KK juga akan terhapus!')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="bi bi-house fs-2 d-block mb-2"></i>
                            Tidak ada data Kartu Keluarga.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kartuKeluargas->hasPages())
        <div class="px-3 py-2 border-top">{{ $kartuKeluargas->links() }}</div>
    @endif
</div>
@endsection
