<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\KartuKeluarga;
use App\Models\PengajuanSurat;
use App\Models\Warga;

class DashboardController extends Controller
{
    public function index()
    {
        $wargaStats = Warga::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN jenis_kelamin = 'Laki-laki' THEN 1 ELSE 0 END) as laki_laki,
            SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) as perempuan
        ")->first();

        $suratStats = PengajuanSurat::selectRaw("
            SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'Diproses' THEN 1 ELSE 0 END) as diproses,
            SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) as selesai
        ")->first();

        $stats = [
            'total_warga'    => $wargaStats->total ?? 0,
            'total_kk'       => KartuKeluarga::count(),
            'laki_laki'      => $wargaStats->laki_laki ?? 0,
            'perempuan'      => $wargaStats->perempuan ?? 0,
            'surat_pending'  => $suratStats->pending ?? 0,
            'surat_diproses' => $suratStats->diproses ?? 0,
            'surat_selesai'  => $suratStats->selesai ?? 0,
            'total_berita'   => Berita::count(),
        ];

        // Demographic data for chart
        $agamaStats = Warga::select('agama')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('agama')
            ->pluck('total', 'agama');

        $pendidikanStats = Warga::select('pendidikan')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('pendidikan')
            ->pluck('total', 'pendidikan');

        $recentSurats = PengajuanSurat::with('warga')
            ->latest()
            ->take(5)
            ->get();

        // Tren surat 6 bulan terakhir — menggunakan PHP untuk kompatibilitas
        // SQLite dan MySQL (menghindari DATE_FORMAT / strftime incompatibility)
        $startDate = now()->subMonths(5)->startOfMonth();

        $allSurats = PengajuanSurat::where('created_at', '>=', $startDate)
            ->get(['created_at']);

        // Build trend by grouping in PHP (100% cross-database compatible)
        $trendLabels = [];
        $trendData   = [];
        $trendMap    = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i)->format('Y-m');
            $trendLabels[] = now()->subMonths($i)->isoFormat('MMM Y');
            $trendMap[$month] = 0;
        }

        foreach ($allSurats as $surat) {
            $month = $surat->created_at->format('Y-m');
            if (array_key_exists($month, $trendMap)) {
                $trendMap[$month]++;
            }
        }

        $trendData = array_values($trendMap);

        return view('admin.dashboard', compact(
            'stats',
            'agamaStats',
            'pendidikanStats',
            'recentSurats',
            'trendLabels',
            'trendData'
        ));
    }
}
