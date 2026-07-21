@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')

{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Daftar Akun Pengguna</h5>
        <small class="text-muted">Kelola akun admin dan warga yang dapat mengakses sistem</small>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary-custom d-flex align-items-center gap-2">
        <i class="bi bi-person-plus-fill"></i> Tambah User Baru
    </a>
</div>

{{-- Filter & Search --}}
<div class="form-card mb-4 py-3">
    <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label" style="font-size:.8rem;">Cari Nama / Email</label>
            <div class="position-relative">
                <i class="bi bi-search position-absolute" style="left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.9rem;"></i>
                <input type="text" name="search" class="form-control ps-4" placeholder="Ketik nama atau email..."
                       value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label" style="font-size:.8rem;">Filter Role</label>
            <select name="role" class="form-select">
                <option value="">Semua Role</option>
                <option value="admin"  {{ request('role') === 'admin'  ? 'selected' : '' }}>Admin</option>
                <option value="warga"  {{ request('role') === 'warga'  ? 'selected' : '' }}>Warga</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary-custom w-100">Filter</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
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
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="text-muted" style="font-size:.8rem;">{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @php
                                    $c = ['#0b192c','#1e3a8a','#0d9488','#7c3aed','#c2410c'];
                                    $col = $c[crc32($user->name) % count($c)];
                                @endphp
                                <div style="width:36px;height:36px;border-radius:50%;background:{{ $col }};
                                            display:flex;align-items:center;justify-content:center;
                                            font-size:.75rem;font-weight:700;color:#fff;flex-shrink:0;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-600" style="font-size:.875rem;">{{ $user->name }}</div>
                                    @if($user->id === auth()->id())
                                        <small class="text-primary" style="font-size:.7rem;">(Anda)</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td style="font-size:.85rem;">{{ $user->email }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge" style="background:#1e3a8a;font-size:.72rem;"><i class="bi bi-shield-check me-1"></i>Admin</span>
                            @else
                                <span class="badge" style="background:#0d9488;font-size:.72rem;"><i class="bi bi-person me-1"></i>Warga</span>
                            @endif
                        </td>
                        <td class="text-muted" style="font-size:.8rem;">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                            data-delete-url="{{ route('admin.users.destroy', $user) }}"
                                            data-delete-title="Hapus Akun?"
                                            data-delete-msg="Akun {{ $user->name }} ({{ $user->email }}) akan dihapus secara permanen.">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Tidak bisa hapus akun sendiri">
                                        <i class="bi bi-lock"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-people"></i></div>
                                <h6>Belum ada user</h6>
                                <p>Tambahkan akun pengguna baru menggunakan tombol di atas.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div class="px-3 py-3 border-top">
            {{ $users->links() }}
        </div>
    @endif
</div>

@endsection
