<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\KartuKeluarga;
use App\Models\PengajuanSurat;
use App\Models\Warga;
use Illuminate\Support\Facades\DB;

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

        // Tren surat 6 bulan terakhir
        // Gunakan format tanggal yang kompatibel dengan MySQL dan SQLite
        $driver     = DB::getDriverName();
        $dateFormat = $driver === 'sqlite'
            ? "strftime('%Y-%m', created_at) as bulan"
            : "DATE_FORMAT(created_at, '%Y-%m') as bulan";

        $suratTrend = PengajuanSurat::selectRaw("{$dateFormat}, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        // Isi bulan yang kosong
        $trendLabels = [];
        $trendData   = [];
        for ($i = 5; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $trendLabels[] = now()->subMonths($i)->isoFormat('MMM Y');
            $trendData[]   = $suratTrend[$key] ?? 0;
        }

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

