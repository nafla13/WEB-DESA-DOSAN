<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $warga = $user->warga?->load('kartuKeluarga');

        $totalSurat   = 0;
        $suratPending = 0;
        $suratSelesai = 0;

        if ($warga) {
            $totalSurat   = $warga->pengajuanSurats()->count();
            $suratPending = $warga->pengajuanSurats()->pending()->count();
            $suratSelesai = $warga->pengajuanSurats()->where('status', 'Selesai')->count();
        }

        return view('warga.dashboard', compact(
            'user', 'warga', 'totalSurat', 'suratPending', 'suratSelesai'
        ));
    }
}
