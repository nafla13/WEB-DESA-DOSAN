@extends('layouts.app')
@section('title', 'Manajemen Struktur Organisasi')
@section('page-title', 'Struktur Organisasi')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Struktur Organisasi Desa</h5>
        <small class="text-muted">Kelola aparatur pemerintahan desa, jabatan, dan urutan tampil</small>
    </div>
    <a href="{{ route('publik.profil') }}" target="_blank"
       class="btn btn-sm d-flex align-items-center gap-2"
       style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;border-radius:8px;font-weight:600;">
        <i class="bi bi-eye"></i> Lihat Publik
    </a>
</div>

<div class="row g-4">
    {{-- Form Tambah Anggota --}}
    <div class="col-lg-4">
        <div class="form-card">
            <h6 class="fw-700 mb-3 text-primary" style="font-size:.95rem; border-bottom: 2px solid #eff6ff; padding-bottom: .5rem;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Aparatur
            </h6>
            <form action="{{ route('admin.settings.struktur.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap & Gelar" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                    <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Penghulu, Kerani, Kaur" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">NIP / NIPD</label>
                    <input type="text" name="nip" class="form-control" placeholder="Boleh dikosongkan">
                </div>
                <div class="mb-3">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="urutan" class="form-control" value="0" min="0">
                    <small class="text-muted">Angka lebih kecil tampil di atas (Penghulu: 1, Kerani: 2, dst)</small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Profil</label>
                    <input type="file" name="foto" accept="image/*" class="form-control" id="fotoInput">
                    <small class="text-muted">Maks. 2MB. Format: JPG, PNG, WebP.</small>
                    <div id="fotoPreview" class="mt-2 text-center" style="display:none;">
                        <img id="fotoPreviewImg" src="" alt="Preview" style="max-height:120px; border-radius:8px; border:1px solid #ddd;">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-save me-1"></i> Simpan Aparatur
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Anggota Struktur --}}
    <div class="col-lg-8">
        <div class="table-card">
            <div class="px-3 py-3" style="border-bottom: 1px solid #f3f4f6;">
                <h6 class="mb-0 fw-600" style="font-size:.9rem;">
                    <i class="bi bi-diagram-3-fill me-2 text-primary"></i>Daftar Aparatur Desa
                </h6>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Urutan</th>
                            <th style="width: 80px;">Foto</th>
                            <th>Nama / NIP</th>
                            <th>Jabatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($strukturs as $st)
                            <tr>
                                <td class="text-center fw-600">{{ $st->urutan }}</td>
                                <td>
                                     @if($st->foto)
                                         <img src="{{ asset('storage/' . $st->foto) }}" alt="Foto"
                                              style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid #eff6ff;">
                                     @else
                                         <div style="width:48px;height:48px;background:#eff6ff;color:#1e3a8a;border-radius:8px;
                                                     display:flex;align-items:center;justify-content:center;font-size:1.2rem;">👤</div>
                                     @endif
                                 </td>
                                 <td>
                                     <div class="fw-600">{{ $st->nama }}</div>
                                     @if($st->nip)
                                         <small class="text-muted">NIP. {{ $st->nip }}</small>
                                     @else
                                         <small class="text-muted">-</small>
                                     @endif
                                 </td>
                                 <td>
                                     <span class="badge" style="background:#eff6ff; color:#1e3a8a;">{{ $st->jabatan }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $st->id }}"
                                                title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                                data-delete-url="{{ route('admin.settings.struktur.destroy', $st) }}"
                                                data-delete-title="Hapus Aparatur?"
                                                data-delete-msg="Data aparatur {{ $st->nama }} (Jabatan: {{ $st->jabatan }}) akan dihapus secara permanen.">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal Edit --}}
                            <div class="modal fade" id="editModal{{ $st->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title fw-600">Edit Aparatur</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.settings.struktur.update', $st) }}" method="POST" enctype="multipart/form-data">
                                            @csrf @method('PUT')
                                            <div class="modal-body py-3 px-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                                    <input type="text" name="nama" class="form-control" value="{{ $st->nama }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                                                    <input type="text" name="jabatan" class="form-control" value="{{ $st->jabatan }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">NIP / NIPD</label>
                                                    <input type="text" name="nip" class="form-control" value="{{ $st->nip }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Urutan Tampil</label>
                                                    <input type="number" name="urutan" class="form-control" value="{{ $st->urutan }}" min="0">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Foto Profil Baru (Opsional)</label>
                                                    <input type="file" name="foto" accept="image/*" class="form-control">
                                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon"><i class="bi bi-diagram-3"></i></div>
                                        <h6>Belum ada data aparatur</h6>
                                        <p>Silakan tambahkan anggota struktur organisasi desa menggunakan form di sebelah kiri.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('fotoInput')?.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('fotoPreviewImg').src = e.target.result;
            document.getElementById('fotoPreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
