<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanSuratController extends Controller
{
    public function index()
    {
        $warga = Auth::user()->warga;

        if (! $warga) {
            return redirect()->route('warga.dashboard')
                             ->with('warning', 'Akun Anda belum terhubung dengan data warga. Hubungi admin.');
        }

        $pengajuans = $warga->pengajuanSurats()->latest()->paginate(10);

        return view('warga.surat.index', compact('pengajuans'));
    }

    public function create()
    {
        $warga = Auth::user()->warga;

        if (! $warga) {
            return redirect()->route('warga.dashboard')
                             ->with('warning', 'Akun Anda belum terhubung dengan data warga. Hubungi admin.');
        }

        $jenisSurats = PengajuanSurat::JENIS_SURAT;

        return view('warga.surat.create', compact('warga', 'jenisSurats'));
    }

    public function store(Request $request)
    {
        $warga = Auth::user()->warga;

        if (! $warga) {
            abort(403, 'Akun Anda tidak terhubung dengan data warga.');
        }

        $validated = $request->validate([
            'jenis_surat' => ['required', 'string', \Illuminate\Validation\Rule::in(PengajuanSurat::JENIS_SURAT)],
            'keperluan'   => 'required|string|max:1000',
        ], [
            'jenis_surat.required' => 'Jenis surat harus dipilih.',
            'jenis_surat.in'       => 'Jenis surat yang dipilih tidak valid.',
            'keperluan.required'   => 'Keperluan surat harus diisi.',
            'keperluan.max'        => 'Keperluan maksimal 1000 karakter.',
        ]);

        $validated['warga_id'] = $warga->id;
        $validated['status']   = 'Menunggu';

        PengajuanSurat::create($validated);

        return redirect()->route('warga.surat.index')
                         ->with('success', 'Pengajuan surat berhasil dikirim. Silakan tunggu konfirmasi dari admin.');
    }

    public function show(PengajuanSurat $pengajuanSurat)
    {
        $warga = Auth::user()->warga;

        // Pastikan warga hanya bisa lihat suratnya sendiri
        if (! $warga || $pengajuanSurat->warga_id !== $warga->id) {
            abort(403, 'Anda tidak memiliki akses ke pengajuan ini.');
        }

        return view('warga.surat.show', compact('pengajuanSurat'));
    }
}
