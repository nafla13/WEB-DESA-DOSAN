<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\KartuKeluarga;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PublicController extends Controller
{
    /* ── Shared data untuk semua halaman publik ── */
    private function sharedStats(): array
    {
        // Cache selama 10 menit — data populasi jarang berubah seketika
        return Cache::remember('public_desa_stats', now()->addMinutes(10), function () {
            $wargaStats = Warga::selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN jenis_kelamin = 'Laki-laki' THEN 1 ELSE 0 END) as laki_laki,
                SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) as perempuan
            ")->first();

            return [
                'total_warga' => $wargaStats->total ?? 0,
                'total_kk'    => KartuKeluarga::count(),
                'laki_laki'   => $wargaStats->laki_laki ?? 0,
                'perempuan'   => $wargaStats->perempuan ?? 0,
            ];
        });
    }

    /* ── BERANDA ── */
    public function index()
    {
        $latestBerita = Berita::published()
            ->with('user')
            ->latest('published_at')
            ->take(3)
            ->get();

        $stats = $this->sharedStats();

        return view('public.index', compact('latestBerita', 'stats'));
    }

    /* ── PROFIL DESA ── */
    public function profil()
    {
        $stats = $this->sharedStats();
        
        $sejarah = \App\Models\DesaSetting::get('sejarah', '');
        $visi = \App\Models\DesaSetting::get('visi', '');
        $misi = \App\Models\DesaSetting::get('misi', []);
        $logo = \App\Models\DesaSetting::get('logo', '');
        $strukturs = \App\Models\StrukturOrganisasi::ordered()->get();

        return view('public.profil', compact('stats', 'sejarah', 'visi', 'misi', 'logo', 'strukturs'));
    }

    /* ── BERITA (listing) ── */
    public function berita(Request $request)
    {
        $beritas = Berita::published()
            ->with('user')
            ->when($request->search, fn($q) =>
                $q->where('judul', 'like', '%'.$request->search.'%')
            )
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.berita', compact('beritas'));
    }

    /* ── DETAIL BERITA ── */
    public function showBerita(string $slug)
    {
        $berita = Berita::published()->where('slug', $slug)->firstOrFail();
        $berita->load('user');

        $relatedBerita = Berita::published()
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.berita-detail', compact('berita', 'relatedBerita'));
    }

    /* ── LAYANAN ── */
    public function layanan()
    {
        return view('public.layanan');
    }
}
