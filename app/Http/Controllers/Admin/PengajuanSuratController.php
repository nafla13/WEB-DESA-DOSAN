<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use Illuminate\Http\Request;

class PengajuanSuratController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanSurat::with('warga.kartuKeluarga');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('warga', fn($q) => $q->where('nama_lengkap', 'like', "%{$search}%")
                                                   ->orWhere('nik', 'like', "%{$search}%"));
        }

        $pengajuans = $query->latest()->paginate(15)->withQueryString();
        $statuses   = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

        return view('admin.surat.index', compact('pengajuans', 'statuses'));
    }

    public function show(PengajuanSurat $pengajuanSurat)
    {
        $pengajuanSurat->load('warga.kartuKeluarga');
        return view('admin.surat.show', compact('pengajuanSurat'));
    }

    public function updateStatus(Request $request, PengajuanSurat $pengajuanSurat)
    {
        $validated = $request->validate([
            'status'             => 'required|in:Menunggu,Diproses,Selesai,Ditolak',
            'keterangan_admin'   => 'nullable|string|max:500',
        ]);

        $pengajuanSurat->update($validated);

        return redirect()->route('admin.surat.show', $pengajuanSurat)
                         ->with('success', 'Status pengajuan surat berhasil diperbarui.');
    }

    public function destroy(PengajuanSurat $pengajuanSurat)
    {
        $pengajuanSurat->delete();

        return redirect()->route('admin.surat.index')
                         ->with('success', 'Pengajuan surat berhasil dihapus.');
    }
}
