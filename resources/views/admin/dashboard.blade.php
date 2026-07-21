@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .chart-container { position: relative; height: 200px; }
    .trend-chart-container { position: relative; height: 180px; }
</style>
@endpush

@section('content')
{{-- Stat Cards Row --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="icon-box" style="background: rgba(30,58,138,.1); color: #1e3a8a;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_warga']) }}</div>
            <div class="stat-label">Total Warga</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="icon-box" style="background: rgba(59,130,246,.1); color: #3b82f6;">
                <i class="bi bi-house-door-fill"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_kk']) }}</div>
            <div class="stat-label">Total KK</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="icon-box" style="background: rgba(245,158,11,.1); color: #f59e0b;">
                <i class="bi bi-envelope-paper-fill"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['surat_pending']) }}</div>
            <div class="stat-label">Surat Menunggu</div>
            @if($stats['surat_pending'] > 0)
                <a href="{{ route('admin.surat.index', ['status' => 'Menunggu']) }}"
                   class="btn btn-sm mt-2 w-100"
                   style="background:#fffbeb; color:#d97706; font-size:.75rem; font-weight:600; border-radius:6px;">
                    Proses Sekarang →
                </a>
            @endif
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="icon-box" style="background: rgba(99,102,241,.1); color: #6366f1;">
                <i class="bi bi-arrow-repeat"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['surat_diproses']) }}</div>
            <div class="stat-label">Surat Diproses</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="icon-box" style="background: rgba(16,185,129,.1); color: #10b981;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['surat_selesai']) }}</div>
            <div class="stat-label">Surat Selesai</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="icon-box" style="background: rgba(236,72,153,.1); color: #ec4899;">
                <i class="bi bi-newspaper"></i>
            </div>
            <div class="stat-value">{{ number_format($stats['total_berita']) }}</div>
            <div class="stat-label">Total Berita</div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    {{-- Gender Bar --}}
    <div class="col-md-3">
        <div class="stat-card h-100">
            <h6 class="fw-600 mb-3" style="font-size:.875rem; color:#374151;">
                <i class="bi bi-gender-ambiguous me-1 text-primary"></i>Jenis Kelamin
            </h6>
            @php
                $total = $stats['laki_laki'] + $stats['perempuan'];
                $pctLaki = $total > 0 ? round(($stats['laki_laki'] / $total) * 100) : 0;
                $pctPerempuan = $total > 0 ? 100 - $pctLaki : 0;
            @endphp
            <div class="d-flex justify-content-between mb-1" style="font-size:.82rem;">
                <span><i class="bi bi-gender-male text-primary"></i> Laki-laki</span>
                <strong>{{ number_format($stats['laki_laki']) }}</strong>
            </div>
            <div class="progress mb-3" style="height:8px; border-radius:4px;">
                <div class="progress-bar" style="width:{{ $pctLaki }}%; background:#3b82f6; border-radius:4px;"></div>
            </div>
            <div class="d-flex justify-content-between mb-1" style="font-size:.82rem;">
                <span><i class="bi bi-gender-female text-danger"></i> Perempuan</span>
                <strong>{{ number_format($stats['perempuan']) }}</strong>
            </div>
            <div class="progress" style="height:8px; border-radius:4px;">
                <div class="progress-bar bg-danger" style="width:{{ $pctPerempuan }}%; border-radius:4px;"></div>
            </div>
            <div class="d-flex justify-content-between mt-3 pt-2" style="border-top: 1px solid #f3f4f6; font-size:.78rem; color:#9ca3af;">
                <span>♂ {{ $pctLaki }}%</span>
                <span>♀ {{ $pctPerempuan }}%</span>
            </div>
        </div>
    </div>

    {{-- Agama Chart --}}
    <div class="col-md-3">
        <div class="stat-card h-100">
            <h6 class="fw-600 mb-3" style="font-size:.875rem; color:#374151;">
                <i class="bi bi-moon-stars me-1" style="color:#6366f1;"></i>Demografi Agama
            </h6>
            <div class="chart-container">
                <canvas id="agamaChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Pendidikan Chart --}}
    <div class="col-md-3">
        <div class="stat-card h-100">
            <h6 class="fw-600 mb-3" style="font-size:.875rem; color:#374151;">
                <i class="bi bi-mortarboard me-1 text-warning"></i>Demografi Pendidikan
            </h6>
            <div class="chart-container">
                <canvas id="pendidikanChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Tren Surat 6 Bulan --}}
    <div class="col-md-3">
        <div class="stat-card h-100">
            <h6 class="fw-600 mb-3" style="font-size:.875rem; color:#374151;">
                <i class="bi bi-graph-up me-1 text-primary"></i>Tren Surat (6 Bulan)
            </h6>
            <div class="trend-chart-container">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Recent Surat Requests --}}
<div class="table-card">
    <div class="d-flex align-items-center justify-content-between px-3 py-3"
         style="border-bottom: 1px solid #f3f4f6;">
        <h6 class="mb-0 fw-600" style="font-size:.9rem;">
            <i class="bi bi-clock-history me-2 text-warning"></i>Pengajuan Surat Terbaru
        </h6>
        <a href="{{ route('admin.surat.index') }}" class="btn btn-sm btn-primary-custom px-3">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Warga</th>
                    <th>Jenis Surat</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentSurats as $surat)
                    <tr class="{{ $surat->status === 'Menunggu' ? 'row-menunggu' : '' }}">
                        <td class="text-muted" style="font-size:.8rem;">{{ $surat->id }}</td>
                        <td>{{ $surat->warga->nama_lengkap ?? '-' }}</td>
                        <td style="max-width:180px; font-size:.85rem;">{{ $surat->jenis_surat }}</td>
                        <td>
                            <span class="badge bg-{{ $surat->status_color }}">{{ $surat->status }}</span>
                        </td>
                        <td class="text-muted" style="font-size:.8rem;">{{ $surat->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.surat.show', $surat) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                <h6>Belum ada pengajuan surat</h6>
                                <p>Pengajuan baru dari warga akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const agamaData      = @json($agamaStats);
    const pendidikanData = @json($pendidikanStats);
    const trendLabels    = @json($trendLabels);
    const trendData      = @json($trendData);

    const palette = ['#0b192c','#1e3a8a','#2563eb','#f59e0b','#8b5cf6','#ef4444','#3b82f6'];

    // Agama Doughnut
    new Chart(document.getElementById('agamaChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(agamaData),
            datasets: [{
                data: Object.values(agamaData),
                backgroundColor: palette,
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 10 }, boxWidth: 10, padding: 8 } }
            },
            cutout: '65%'
        }
    });

    // Pendidikan Bar
    new Chart(document.getElementById('pendidikanChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(pendidikanData).map(k => k.length > 10 ? k.slice(0,10)+'…' : k),
            datasets: [{
                data: Object.values(pendidikanData),
                backgroundColor: '#1e3a8a',
                borderRadius: 5,
                borderSkipped: false
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { font: { size: 10 } } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });

    // Tren Surat Line Chart
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Pengajuan Surat',
                data: trendData,
                borderColor: '#1e3a8a',
                backgroundColor: 'rgba(30,58,138,.1)',
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#1e3a8a',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { font: { size: 10 }, stepSize: 1 } },
                x: { grid: { display: false }, ticks: { font: { size: 10 } } }
            }
        }
    });
</script>
@endpush
