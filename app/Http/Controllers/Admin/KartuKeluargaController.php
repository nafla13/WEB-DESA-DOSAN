<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;

class KartuKeluargaController extends Controller
{
    public function index(Request $request)
    {
        $query = KartuKeluarga::withCount('wargas');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('no_kk', 'like', "%{$search}%")
                  ->orWhere('kepala_keluarga', 'like', "%{$search}%")
                  ->orWhere('dusun', 'like', "%{$search}%");
            });
        }

        $kartuKeluargas = $query->latest()->paginate(15)->withQueryString();

        return view('admin.kk.index', compact('kartuKeluargas'));
    }

    public function create()
    {
        return view('admin.kk.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_kk'           => 'required|digits:16|unique:kartu_keluargas,no_kk',
            'kepala_keluarga' => 'required|string|max:255',
            'alamat'          => 'required|string|max:500',
            'rt'              => 'required|string|max:5',
            'rw'              => 'required|string|max:5',
            'dusun'           => 'required|string|max:100',
        ], [
            'no_kk.digits'    => 'Nomor KK harus tepat 16 digit angka.',
            'no_kk.unique'    => 'Nomor KK sudah terdaftar di sistem.',
        ]);

        KartuKeluarga::create($validated);

        return redirect()->route('admin.kk.index')
                         ->with('success', 'Kartu Keluarga berhasil ditambahkan.');
    }

    public function show(KartuKeluarga $kk)
    {
        $kk->load('wargas');
        return view('admin.kk.show', compact('kk'));
    }

    public function edit(KartuKeluarga $kk)
    {
        return view('admin.kk.edit', compact('kk'));
    }

    public function update(Request $request, KartuKeluarga $kk)
    {
        $validated = $request->validate([
            'no_kk'           => "required|digits:16|unique:kartu_keluargas,no_kk,{$kk->id}",
            'kepala_keluarga' => 'required|string|max:255',
            'alamat'          => 'required|string|max:500',
            'rt'              => 'required|string|max:5',
            'rw'              => 'required|string|max:5',
            'dusun'           => 'required|string|max:100',
        ], [
            'no_kk.digits' => 'Nomor KK harus tepat 16 digit angka.',
            'no_kk.unique' => 'Nomor KK sudah terdaftar di sistem.',
        ]);

        $kk->update($validated);

        return redirect()->route('admin.kk.index')
                         ->with('success', 'Data Kartu Keluarga berhasil diperbarui.');
    }

    public function destroy(KartuKeluarga $kk)
    {
        // Tolak penghapusan jika KK masih memiliki anggota warga
        // (mencegah cascade delete yang tidak disengaja)
        $jumlahAnggota = $kk->wargas()->count();
        if ($jumlahAnggota > 0) {
            return redirect()->route('admin.kk.index')
                             ->with('error', "KK No. {$kk->no_kk} tidak dapat dihapus karena masih memiliki {$jumlahAnggota} anggota. Hapus atau pindahkan seluruh anggota terlebih dahulu.");
        }

        $kk->delete();

        return redirect()->route('admin.kk.index')
                         ->with('success', 'Data Kartu Keluarga berhasil dihapus.');
    }
}
