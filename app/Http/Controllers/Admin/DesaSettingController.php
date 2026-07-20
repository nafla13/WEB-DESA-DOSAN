<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DesaSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DesaSettingController extends Controller
{
    // ── Halaman Profil Desa ──────────────────────────────────
    public function profil()
    {
        $setting = [
            'nama_desa'      => DesaSetting::get('nama_desa', 'Desa Benayah'),
            'kecamatan'      => DesaSetting::get('kecamatan', 'Pusako'),
            'kabupaten'      => DesaSetting::get('kabupaten', 'Siak'),
            'provinsi'       => DesaSetting::get('provinsi', 'Riau'),
            'kode_pos'       => DesaSetting::get('kode_pos', ''),
            'telepon'        => DesaSetting::get('telepon', ''),
            'email'          => DesaSetting::get('email', ''),
            'website'        => DesaSetting::get('website', ''),
            'alamat_kantor'  => DesaSetting::get('alamat_kantor', ''),
            'sejarah'        => DesaSetting::get('sejarah', ''),
            'logo'           => DesaSetting::get('logo', ''),
        ];

        return view('admin.settings.profil', compact('setting'));
    }

    public function updateProfil(Request $request)
    {
        $validated = $request->validate([
            'nama_desa'     => 'required|string|max:100',
            'kecamatan'     => 'required|string|max:100',
            'kabupaten'     => 'required|string|max:100',
            'provinsi'      => 'required|string|max:100',
            'kode_pos'      => 'nullable|string|max:10',
            'telepon'       => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:100',
            'website'       => 'nullable|url|max:200',
            'alamat_kantor' => 'nullable|string|max:500',
            'sejarah'       => 'nullable|string',
            'logo'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle logo upload — hanya sekali, simpan path ke $data
        $data = $request->except(['_token', '_method', 'logo']);

        if ($request->hasFile('logo')) {
            $oldLogo = DesaSetting::get('logo');
            if ($oldLogo) Storage::disk('public')->delete($oldLogo);
            $data['logo'] = $request->file('logo')->store('desa', 'public');
        }

        DesaSetting::setMany($data);

        return redirect()->route('admin.settings.profil')
                         ->with('success', 'Profil desa berhasil diperbarui.');
    }

    // ── Visi & Misi ─────────────────────────────────────────
    public function visiMisi()
    {
        $visi = DesaSetting::get('visi', '"Terwujudnya Desa Benayah yang Maju, Mandiri, Sejahtera, dan Berkeadilan Berlandaskan Nilai-Nilai Agama dan Budaya Melayu"');
        $misi = DesaSetting::get('misi', [
            'Meningkatkan kualitas pelayanan pemerintahan yang bersih, transparan, dan akuntabel.',
            'Meningkatkan perekonomian masyarakat melalui pengembangan potensi desa.',
            'Membangun dan meningkatkan infrastruktur desa yang merata dan berkualitas.',
            'Meningkatkan kualitas sumber daya manusia melalui pendidikan dan kesehatan.',
            'Melestarikan nilai-nilai adat istiadat dan budaya Melayu.',
        ]);

        if (!is_array($misi)) $misi = [$misi];

        return view('admin.settings.visi-misi', compact('visi', 'misi'));
    }

    public function updateVisiMisi(Request $request)
    {
        $request->validate([
            'visi'   => 'required|string',
            'misi'   => 'required|array|min:1',
            'misi.*' => 'required|string|max:500',
        ]);

        // Filter misi kosong
        $misi = array_values(array_filter($request->misi, fn($m) => trim($m) !== ''));

        DesaSetting::set('visi', $request->visi);
        DesaSetting::set('misi', $misi);

        return redirect()->route('admin.settings.visi-misi')
                         ->with('success', 'Visi & Misi berhasil diperbarui.');
    }
}
