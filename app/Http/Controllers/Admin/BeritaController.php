<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::with('user');

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $beritas = $query->latest()->paginate(10)->withQueryString();

        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'konten'       => 'required|string',
            'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'published_at' => 'nullable|date',
        ], [
            'thumbnail.image' => 'File thumbnail harus berupa gambar.',
            'thumbnail.max'   => 'Ukuran thumbnail maksimal 2MB.',
        ]);

        // Handle thumbnail upload to public storage disk
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('berita/thumbnails', 'public');
        }

        $validated['user_id'] = Auth::id();
        // published_at: if not given, treat as draft (null)
        if (empty($validated['published_at'])) {
            $validated['published_at'] = null;
        }

        Berita::create($validated);

        $message = empty($validated['published_at'])
            ? 'Berita berhasil disimpan sebagai draft.'
            : 'Berita berhasil diterbitkan.';

        return redirect()->route('admin.berita.index')
                         ->with('success', $message);
    }

    public function show(Berita $berita)
    {
        return view('admin.berita.show', compact('berita'));
    }

    public function edit(Berita $berita)
    {
        return view('admin.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'konten'       => 'required|string',
            'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        // Replace thumbnail if new file uploaded
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail from storage
            if ($berita->thumbnail) {
                Storage::disk('public')->delete($berita->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('berita/thumbnails', 'public');
        }

        if (empty($validated['published_at'])) {
            $validated['published_at'] = null;
        }

        $berita->update($validated);

        $message = empty($validated['published_at'])
            ? 'Berita berhasil diperbarui dan disimpan sebagai draft.'
            : 'Berita berhasil diperbarui dan diterbitkan.';

        return redirect()->route('admin.berita.index')
                         ->with('success', $message);
    }

    public function destroy(Berita $berita)
    {
        // Clean up thumbnail from storage
        if ($berita->thumbnail) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        $berita->delete();

        return redirect()->route('admin.berita.index')
                         ->with('success', 'Berita berhasil dihapus.');
    }
}
