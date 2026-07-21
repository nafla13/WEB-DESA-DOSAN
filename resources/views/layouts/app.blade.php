<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Desa Dosan - Portal resmi Desa Dosan, Kecamatan Pusako, Kabupaten Siak">
    <title>@yield('title', 'Beranda') — SID Dosan</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary:       #1e3a8a;
            --primary-light: #2563eb;
            --primary-dark:  #0b192c;
            --accent:        #f59e0b;
            --sidebar-width: 260px;
        }
        * { font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-width); height: 100vh;
            background: linear-gradient(160deg, #070f1e 0%, #0b192c 45%, #1e3a8a 80%, #0f172a 100%);
            z-index: 1000; overflow-y: auto; transition: transform .3s ease;
            box-shadow: 4px 0 24px rgba(0,0,0,.25);
        }
        /* Subtle pattern overlay */
        .sidebar::before {
            content: '';
            position: absolute; inset: 0; pointer-events: none;
            background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M20 0L0 20h40L20 0zM0 20l20 20 20-20H0z'/%3E%3C/g%3E%3C/svg%3E");
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
            position: relative;
        }
        .sidebar-brand .village-name {
            font-size: .85rem; font-weight: 700; color: #fff;
            letter-spacing: .5px; text-transform: uppercase;
        }
        .sidebar-brand .village-sub { font-size: .72rem; color: rgba(255,255,255,.6); }
        .sidebar-brand .logo-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, rgba(255,255,255,.2), rgba(255,255,255,.08));
            border-radius: 12px; display: flex; align-items: center;
            justify-content: center; font-size: 1.4rem; margin-bottom: .6rem;
            border: 1px solid rgba(255,255,255,.25);
            box-shadow: 0 4px 12px rgba(0,0,0,.2);
        }
        .nav-section-label {
            font-size: .62rem; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase; color: rgba(255,255,255,.35);
            padding: .75rem 1.25rem .25rem;
            position: relative;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.72); padding: .55rem 1.25rem;
            border-radius: 8px; margin: 2px .5rem;
            font-size: .875rem; font-weight: 500;
            display: flex; align-items: center; gap: .6rem;
            transition: all .2s; position: relative;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,.1);
            color: #fff;
            transform: translateX(2px);
        }
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(37,99,235,.35), rgba(255,255,255,.08));
            color: #fff; font-weight: 600;
            border-left: 3px solid #60a5fa;
            box-shadow: inset 0 1px 0 rgba(255,255,255,.1);
        }
        .sidebar .nav-link i { font-size: 1rem; width: 20px; text-align: center; }

        /* Animated badge counter */
        .sidebar-badge {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
            font-size: .65rem; font-weight: 700;
            padding: .15rem .5rem;
            border-radius: 100px;
            min-width: 20px; text-align: center; line-height: 1.4;
            animation: badge-pulse 2s infinite;
        }
        @keyframes badge-pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(239,68,68,.4); }
            50%       { box-shadow: 0 0 0 5px rgba(239,68,68,0); }
        }

        /* ── Main ── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }
        .topbar {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(12px);
            padding: .65rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .topbar-title { font-size: 1rem; font-weight: 700; color: #0b192c; }
        .page-content { padding: 1.5rem; flex: 1; }

        /* Avatar inisial */
        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: .8rem; font-weight: 700; color: #fff;
            flex-shrink: 0;
            background: linear-gradient(135deg, #0b192c, #1e3a8a);
            box-shadow: 0 2px 8px rgba(11,25,44,.25);
        }

        /* ── Gradient Stat Cards ── */
        .stat-card {
            border-radius: 16px; border: none; padding: 1.25rem;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,.06), 0 0 0 1px rgba(0,0,0,.04);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,.12); }
        .stat-card .icon-box {
            width: 50px; height: 50px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; margin-bottom: .75rem;
        }
        .stat-card .stat-value { font-size: 1.75rem; font-weight: 900; color: #0f172a; line-height: 1; }
        .stat-card .stat-label { font-size: .8rem; color: #64748b; margin-top: .3rem; font-weight: 500; }

        /* Gradient stat cards variants */
        .stat-card-green {
            background: linear-gradient(135deg, #0b192c 0%, #1e3a8a 100%);
            color: #fff;
        }
        .stat-card-green .stat-value, .stat-card-green .stat-label { color: #fff; }
        .stat-card-green .stat-label { opacity: .85; }
        .stat-card-blue {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: #fff;
        }
        .stat-card-blue .stat-value, .stat-card-blue .stat-label { color: #fff; }
        .stat-card-blue .stat-label { opacity: .85; }
        .stat-card-amber {
            background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
            color: #fff;
        }
        .stat-card-amber .stat-value, .stat-card-amber .stat-label { color: #fff; }
        .stat-card-amber .stat-label { opacity: .85; }

        /* ── Table ── */
        .table-card {
            background: #fff; border-radius: 16px; border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.06); overflow: hidden;
        }
        .table-card .table { margin-bottom: 0; font-size: .875rem; }
        .table-card .table th {
            background: #f8fafc; color: #64748b;
            font-size: .72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .6px;
            padding: .75rem 1rem; border-bottom: 1px solid #e2e8f0;
        }
        .table-card .table td {
            padding: .75rem 1rem; vertical-align: middle;
            border-bottom: 1px solid #f1f5f9; color: #334155;
            transition: background .15s;
        }
        .table-card .table tbody tr:hover td { background: #f8fafc; }

        /* Row highlight for Menunggu status */
        .table-card .table tbody tr.row-menunggu td { background: #fffbeb; }
        .table-card .table tbody tr.row-menunggu:hover td { background: #fef9c3; }

        /* ── Forms ── */
        .form-card { background: #fff; border-radius: 16px; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,.07); }
        .form-label { font-weight: 500; font-size: .875rem; color: #334155; }
        .form-control, .form-select {
            border-radius: 8px; border: 1.5px solid #e2e8f0;
            font-size: .9rem; transition: border-color .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30,58,138,.15);
        }
        /* Textarea char counter */
        .char-counter { font-size: .75rem; color: #94a3b8; text-align: right; margin-top: .25rem; }
        .char-counter.near-limit { color: #f59e0b; }
        .char-counter.at-limit { color: #ef4444; }

        /* ── Misc ── */
        .badge { font-weight: 500; padding: .35em .75em; border-radius: 6px; }
        .alert { border-radius: 12px; border: none; }
        .btn-primary-custom {
            background: var(--primary); color: #fff; border: none;
            border-radius: 8px; font-weight: 500; transition: background .2s;
        }
        .btn-primary-custom:hover { background: var(--primary-light); color: #fff; }

        /* Empty state */
        .empty-state {
            text-align: center; padding: 3.5rem 1rem;
        }
        .empty-state-icon {
            width: 80px; height: 80px; border-radius: 20px;
            background: #f1f5f9;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin: 0 auto 1rem; color: #cbd5e1;
        }
        .empty-state h6 { font-weight: 600; color: #334155; margin-bottom: .4rem; }
        .empty-state p { color: #94a3b8; font-size: .875rem; }

        /* Notification Dropdown Styling */
        .notification-dropdown {
            min-width: 340px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .notification-header {
            background: #f8fafc;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            font-size: 0.85rem;
            color: #0b192c;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .notification-item {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.2s;
            display: block;
            text-decoration: none;
            color: inherit;
        }
        .notification-item:hover {
            background: #eff6ff;
            color: inherit;
        }
        .notification-item-title {
            font-weight: 650;
            font-size: 0.82rem;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .notification-item-desc {
            font-size: 0.75rem;
            color: #475569;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .notification-item-time {
            font-size: 0.68rem;
            color: #94a3b8;
            margin-top: 4px;
            text-align: right;
        }
        .notification-footer {
            display: block;
            text-align: center;
            padding: 11px;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            transition: background 0.2s;
        }
        .notification-footer:hover {
            background: #eff6ff;
            color: var(--primary-dark);
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('img/logo-inti.png') }}" alt="Logo Desa Dosan" style="height: 42px; width: auto; object-fit: contain; margin-bottom: 4px;">
        <div class="village-name">Desa Dosan</div>
        <div class="village-sub">Kec. Pusako, Kab. Siak</div>
    </div>

    @if(auth()->user()->isAdmin())
        @php $pendingCount = \App\Models\PengajuanSurat::pending()->count(); @endphp

        <div class="nav-section-label">Dashboard</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section-label">Kependudukan</div>
        <a href="{{ route('admin.kk.index') }}"
           class="nav-link {{ request()->routeIs('admin.kk.*') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i> Kartu Keluarga
        </a>
        <a href="{{ route('admin.warga.index') }}"
           class="nav-link {{ request()->routeIs('admin.warga.index') || request()->routeIs('admin.warga.show') || request()->routeIs('admin.warga.edit') || request()->routeIs('admin.warga.create') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Data Warga
        </a>
        <a href="{{ route('admin.warga.import') }}"
           class="nav-link {{ request()->routeIs('admin.warga.import') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-arrow-up"></i> Import Warga
        </a>

        <div class="nav-section-label">Konten</div>
        <a href="{{ route('admin.berita.index') }}"
           class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i> Manajemen Berita
        </a>

        <div class="nav-section-label">Layanan</div>
        <a href="{{ route('admin.surat.index') }}"
           class="nav-link {{ request()->routeIs('admin.surat.*') ? 'active' : '' }}">
            <i class="bi bi-envelope-paper"></i> Pengajuan Surat
            @if($pendingCount > 0)
                <span class="sidebar-badge">{{ $pendingCount }}</span>
            @endif
        </a>

        <div class="nav-section-label">Pengaturan</div>
        <a href="{{ route('admin.settings.profil') }}"
           class="nav-link {{ request()->routeIs('admin.settings.profil*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Profil Desa
        </a>
        <a href="{{ route('admin.settings.visi-misi') }}"
           class="nav-link {{ request()->routeIs('admin.settings.visi-misi*') ? 'active' : '' }}">
            <i class="bi bi-bullseye"></i> Visi &amp; Misi
        </a>
        <a href="{{ route('admin.settings.struktur') }}"
           class="nav-link {{ request()->routeIs('admin.settings.struktur*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i> Struktur Organisasi
        </a>

        <div class="nav-section-label">Akun</div>
        <a href="{{ route('admin.users.index') }}"
           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Manajemen User
        </a>
        <a href="{{ route('admin.profile') }}"
           class="nav-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Profil Saya
        </a>
    @else
        <div class="nav-section-label">Menu Utama</div>
        <a href="{{ route('warga.dashboard') }}"
           class="nav-link {{ request()->routeIs('warga.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house"></i> Dashboard
        </a>
        <a href="{{ route('warga.profile') }}"
           class="nav-link {{ request()->routeIs('warga.profile*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Profil Saya
        </a>

        <div class="nav-section-label">Layanan</div>
        <a href="{{ route('warga.surat.index') }}"
           class="nav-link {{ request()->routeIs('warga.surat.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Pengajuan Surat
        </a>
    @endif

    <div class="nav-section-label">Navigasi</div>
    <a href="{{ route('home') }}" class="nav-link" target="_blank">
        <i class="bi bi-globe"></i> Beranda Publik
    </a>

    <div class="mt-3 px-3 pb-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm w-100 text-start nav-link"
                    style="background: rgba(239,68,68,.15); color: #fca5a5;">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</nav>

<div class="main-wrapper">
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            @php
                $userName = auth()->user()->name;
                $initials = collect(explode(' ', $userName))->take(2)->map(fn($w) => strtoupper($w[0]))->implode('');
                $avatarColors = ['#0b192c','#1565c0','#6a1b9a','#e65100','#00695c','#4527a0','#283593'];
                $avatarColor  = $avatarColors[crc32($userName) % count($avatarColors)];
            @endphp
            <div class="user-avatar" style="background: {{ $avatarColor }};" title="{{ $userName }}">
                {{ $initials }}
            </div>
            <div class="d-none d-sm-block">
                <div style="font-size: .85rem; font-weight: 600; color: #111827; line-height: 1.1;">{{ $userName }}</div>
                <div style="font-size: .72rem; color: #6b7280;">
                    {{ auth()->user()->isAdmin() ? 'Administrator' : 'Warga' }}
                </div>
            </div>
            @if(auth()->user()->isAdmin())
                @php
                    $pendingSurats = \App\Models\PengajuanSurat::pending()->with('warga')->latest()->take(5)->get();
                    $pc = \App\Models\PengajuanSurat::pending()->count();
                @endphp
                <div class="dropdown">
                    <button class="position-relative btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ $pc }} surat menunggu">
                        <i class="bi bi-bell-fill text-warning"></i>
                        @if($pc > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;">{{ $pc }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notification-dropdown shadow">
                        <div class="notification-header">
                            <span>Pemberitahuan</span>
                            @if($pc > 0)
                                <span class="badge bg-danger rounded-pill" style="font-size: 0.65rem;">{{ $pc }} Baru</span>
                            @endif
                        </div>
                        <div style="max-height: 280px; overflow-y: auto;">
                            @forelse($pendingSurats as $surat)
                                <a href="{{ route('admin.surat.show', $surat) }}" class="notification-item">
                                    <div class="notification-item-title">{{ $surat->warga->nama_lengkap ?? 'Warga' }}</div>
                                    <div class="notification-item-desc">Mengajukan <strong>{{ $surat->jenis_surat }}</strong>: "{{ Str::limit($surat->keperluan, 60) }}"</div>
                                    <div class="notification-item-time">{{ $surat->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="text-center py-4 text-muted" style="font-size: 0.82rem;">
                                    <i class="bi bi-bell fs-3 d-block text-gray-300 mb-1"></i>
                                    Tidak ada pengajuan surat baru
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ route('admin.surat.index') }}" class="notification-footer">
                            Lihat Semua Pengajuan
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-3 alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning d-flex align-items-center gap-2 mb-3 alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3 alert-dismissible fade show">
                <i class="bi bi-x-circle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="text-center py-3" style="font-size:.75rem; color:#9ca3af; border-top: 1px solid #e5e7eb;">
        &copy; {{ date('Y') }} Sistem Informasi Desa Dosan &mdash; Kecamatan Pusako, Kabupaten Siak
    </footer>
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
            <div class="modal-body text-center py-4 px-4">
                <div class="mb-3" style="width:64px; height:64px; background:#fee2e2; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:auto; font-size:1.8rem;">
                    🗑️
                </div>
                <h5 class="fw-700 mb-2" id="deleteModalTitle">Hapus Data?</h5>
                <p class="text-muted mb-4" id="deleteModalMessage" style="font-size:.9rem;">
                    Tindakan ini tidak dapat dibatalkan. Data akan dihapus secara permanen.
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteForm" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="bi bi-trash me-1"></i>Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar toggle mobile
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('show');
    });

    // Delete modal handler — gunakan data-action="delete-modal" pada tombol hapus
    document.addEventListener('DOMContentLoaded', () => {
        const deleteModal = document.getElementById('deleteModal');
        if (!deleteModal) return;
        const modal = new bootstrap.Modal(deleteModal);

        document.querySelectorAll('[data-delete-url]').forEach(btn => {
            btn.addEventListener('click', () => {
                const url   = btn.dataset.deleteUrl;
                const title = btn.dataset.deleteTitle || 'Hapus Data?';
                const msg   = btn.dataset.deleteMsg   || 'Data akan dihapus secara permanen.';
                document.getElementById('deleteModalTitle').textContent   = title;
                document.getElementById('deleteModalMessage').textContent = msg;
                document.getElementById('deleteForm').action              = url;
                modal.show();
            });
        });

        // Char counter untuk textarea
        document.querySelectorAll('textarea[maxlength], textarea[data-maxlength]').forEach(ta => {
            const max = parseInt(ta.getAttribute('maxlength') || ta.dataset.maxlength);
            if (!max) return;
            const counter = document.createElement('div');
            counter.className = 'char-counter';
            ta.parentNode.insertBefore(counter, ta.nextSibling);
            const update = () => {
                const len = ta.value.length;
                counter.textContent = `${len} / ${max} karakter`;
                counter.className = 'char-counter' + (len >= max ? ' at-limit' : len >= max * .8 ? ' near-limit' : '');
            };
            ta.addEventListener('input', update);
            update();
        });
    });
</script>
@stack('scripts')
</body>
</html>
