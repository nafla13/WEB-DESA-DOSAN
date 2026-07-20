@extends('layouts.app')

@section('title', 'Data Warga')
@section('page-title', 'Data Warga')

@section('content')
{{-- Page Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Data Warga</h5>
        <small class="text-muted">Total: {{ $wargas->total() }} warga terdaftar</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.warga.export') }}"
           class="btn btn-sm d-flex align-items-center gap-2"
           style="background:linear-gradient(135deg,#065f46,#059669);color:#fff;border:none;border-radius:8px;font-weight:600;">
            <i class="bi bi-download"></i> Export CSV
        </a>
        <a href="{{ route('admin.warga.create') }}" class="btn btn-primary-custom d-flex align-items-center gap-2">
            <i class="bi bi-plus-lg"></i> Tambah Warga
        </a>
    </div>
</div>

{{-- Filter Bar --}}
<div class="form-card mb-3 p-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label mb-1">Cari Nama / NIK</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Nama lengkap atau NIK..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select">
                <option value="">Semua</option>
                <option value="Laki-laki" {{ request('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ request('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label mb-1">Dusun</label>
            <select name="dusun" class="form-select">
                <option value="">Semua Dusun</option>
                @foreach($dusuns as $dusun)
                    <option value="{{ $dusun }}" {{ request('dusun') === $dusun ? 'selected' : '' }}>{{ $dusun }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-fill">Filter</button>
            <a href="{{ route('admin.warga.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>TTL</th>
                    <th>JK</th>
                    <th>Kartu Keluarga</th>
                    <th>Pekerjaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wargas as $warga)
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">{{ $wargas->firstItem() + $loop->index }}</td>
                        <td><code style="font-size:.8rem; color:#1a6b3c;">{{ $warga->nik }}</code></td>
                        <td>
                            <div class="fw-500">{{ $warga->nama_lengkap }}</div>
                            <small class="text-muted">{{ $warga->agama }}</small>
                        </td>
                        <td style="font-size:.82rem;">
                            {{ $warga->tempat_lahir }},<br>
                            {{ $warga->tanggal_lahir->format('d/m/Y') }}
                            <small class="text-muted d-block">({{ $warga->umur }} thn)</small>
                        </td>
                        <td>
                            @if($warga->jenis_kelamin === 'Laki-laki')
                                <span class="badge" style="background:#dbeafe; color:#1d4ed8;">
                                    <i class="bi bi-gender-male"></i> L
                                </span>
                            @else
                                <span class="badge" style="background:#fce7f3; color:#be185d;">
                                    <i class="bi bi-gender-female"></i> P
                                </span>
                            @endif
                        </td>
                        <td style="font-size:.82rem;">
                            @if($warga->kartuKeluarga)
                                <div>{{ $warga->kartuKeluarga->kepala_keluarga }}</div>
                                <small class="text-muted">{{ $warga->kartuKeluarga->no_kk }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td style="font-size:.82rem;">{{ $warga->pekerjaan }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.warga.show', $warga) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.warga.edit', $warga) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                    data-delete-url="{{ route('admin.warga.destroy', $warga) }}"
                                    data-delete-title="Hapus Data Warga?"
                                    data-delete-msg="Data warga {{ $warga->nama_lengkap }} (NIK: {{ $warga->nik }}) akan dihapus secara permanen.">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                <h6>Tidak ada data warga</h6>
                                <p>Coba ubah filter pencarian atau tambahkan data warga baru.</p>
                                <a href="{{ route('admin.warga.create') }}" class="btn btn-sm btn-primary-custom mt-1">
                                    <i class="bi bi-plus-lg me-1"></i>Tambah Warga
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($wargas->hasPages())
        <div class="px-3 py-2 border-top">
            {{ $wargas->links() }}
        </div>
    @endif
</div>
@endsection
