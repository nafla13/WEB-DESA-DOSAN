<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StrukturController extends Controller
{
    public function index()
    {
        $strukturs = StrukturOrganisasi::ordered()->get();
        return view('admin.settings.struktur', compact('strukturs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'nip'     => 'nullable|string|max:30',
            'urutan'  => 'nullable|integer|min:0',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama', 'jabatan', 'nip', 'urutan']);
        $data['urutan'] = $data['urutan'] ?? 0;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('struktur', 'public');
        }

        StrukturOrganisasi::create($data);

        return redirect()->route('admin.settings.struktur')
                         ->with('success', 'Anggota struktur berhasil ditambahkan.');
    }

    public function update(Request $request, StrukturOrganisasi $struktur)
    {
        $request->validate([
            'nama'    => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'nip'     => 'nullable|string|max:30',
            'urutan'  => 'nullable|integer|min:0',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama', 'jabatan', 'nip', 'urutan']);
        $data['urutan'] = $data['urutan'] ?? 0; // Konsisten dengan store()

        if ($request->hasFile('foto')) {
            if ($struktur->foto) Storage::disk('public')->delete($struktur->foto);
            $data['foto'] = $request->file('foto')->store('struktur', 'public');
        }

        $struktur->update($data);

        return redirect()->route('admin.settings.struktur')
                         ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(StrukturOrganisasi $struktur)
    {
        if ($struktur->foto) Storage::disk('public')->delete($struktur->foto);
        $struktur->delete();

        return redirect()->route('admin.settings.struktur')
                         ->with('success', 'Anggota berhasil dihapus.');
    }
}
