@extends('layouts.app')
@section('title', 'Visi & Misi')
@section('page-title', 'Visi & Misi Desa')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-700">Visi &amp; Misi Desa</h5>
        <small class="text-muted">Kelola visi dan poin-poin misi desa</small>
    </div>
    <a href="{{ route('publik.profil') }}" target="_blank"
       class="btn btn-sm d-flex align-items-center gap-2"
       style="background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0;border-radius:8px;font-weight:600;">
        <i class="bi bi-eye"></i> Lihat Publik
    </a>
</div>

<form method="POST" action="{{ route('admin.settings.visi-misi.update') }}" id="visiMisiForm">
    @csrf @method('PUT')

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">

            {{-- Visi --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-4" style="font-size:.95rem;color:var(--primary);border-bottom:2px solid #e8f5e9;padding-bottom:.75rem;">
                    <i class="bi bi-eye-fill me-2"></i>Visi Desa
                </h6>
                <div class="mb-2 p-3 rounded-3" style="background:linear-gradient(90deg,#e8f5e9,#f1f8f1);border-left:4px solid #2e7d32;">
                    <small class="text-muted">Visi adalah cita-cita jangka panjang yang ingin dicapai desa.</small>
                </div>
                <textarea name="visi" class="form-control mt-3" rows="4"
                          placeholder="Tulis visi desa di sini...">{{ old('visi', $visi) }}</textarea>
                <small class="text-muted">Biasanya dimulai dengan tanda petik. Contoh: "Terwujudnya Desa yang..."</small>
            </div>

            {{-- Misi --}}
            <div class="form-card">
                <div class="d-flex align-items-center justify-content-between mb-4"
                     style="border-bottom:2px solid #e8f5e9;padding-bottom:.75rem;">
                    <h6 class="fw-700 mb-0" style="font-size:.95rem;color:var(--primary);">
                        <i class="bi bi-list-check me-2"></i>Poin-Poin Misi
                    </h6>
                    <button type="button" id="addMisi"
                            class="btn btn-sm d-flex align-items-center gap-1"
                            style="background:#e8f5e9;color:#2e7d32;border:none;border-radius:8px;font-weight:600;">
                        <i class="bi bi-plus-lg"></i> Tambah Poin
                    </button>
                </div>

                <div id="misiContainer">
                    @foreach($misi as $idx => $m)
                    <div class="misi-item d-flex gap-3 mb-3 align-items-start" data-index="{{ $idx }}">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:32px;height:32px;background:linear-gradient(135deg,#2e7d32,#43a047);
                                    border-radius:8px;color:#fff;font-size:.8rem;font-weight:800;margin-top:6px;">
                            {{ $idx + 1 }}
                        </div>
                        <div class="flex-grow-1">
                            <textarea name="misi[]" class="form-control" rows="2"
                                      placeholder="Tulis poin misi...">{{ $m }}</textarea>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-misi flex-shrink-0"
                                style="margin-top:6px;border-radius:8px;" title="Hapus poin ini">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    @endforeach
                </div>

                <small class="text-muted">Drag untuk mengurutkan. Klik Hapus untuk menghapus poin.</small>
            </div>

        </div>

        {{-- Sidebar Aksi --}}
        <div class="col-lg-4">
            <div class="form-card mb-4"
                 style="background:linear-gradient(135deg,#f8faf8,#f0fdf4);border:1px solid #e8f5e9;">
                <h6 class="fw-700 mb-3" style="font-size:.9rem;color:#1b5e20;">
                    <i class="bi bi-eye me-2"></i>Preview Visi
                </h6>
                <div class="p-3 rounded-3" style="background:#fff;border-left:3px solid #2e7d32;font-size:.85rem;font-style:italic;color:#374151;">
                    <div id="visiPreview">{{ $visi }}</div>
                </div>
            </div>

            <div class="form-card mb-4">
                <h6 class="fw-700 mb-2" style="font-size:.9rem;">Jumlah Poin Misi</h6>
                <div class="d-flex align-items-center gap-2">
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#2e7d32,#43a047);border-radius:12px;
                                display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.4rem;font-weight:900;">
                        <span id="misiCount">{{ count($misi) }}</span>
                    </div>
                    <div class="text-muted" style="font-size:.85rem;">poin misi terdaftar</div>
                </div>
            </div>

            <div class="form-card">
                <h6 class="fw-700 mb-3" style="font-size:.95rem;">Navigasi</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.settings.profil') }}"
                       class="btn btn-outline-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-building"></i> Profil Desa
                    </a>
                    <a href="{{ route('admin.settings.struktur') }}"
                       class="btn btn-outline-secondary d-flex align-items-center gap-2">
                        <i class="bi bi-diagram-3"></i> Struktur Organisasi
                    </a>
                </div>
                <hr>
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="bi bi-save me-1"></i> Simpan Visi &amp; Misi
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
let misiIndex = {{ count($misi) }};

// Update visi preview real-time
document.querySelector('[name="visi"]')?.addEventListener('input', function() {
    document.getElementById('visiPreview').textContent = this.value || '(Kosong)';
});

// Tambah poin misi
document.getElementById('addMisi')?.addEventListener('click', () => {
    misiIndex++;
    const container = document.getElementById('misiContainer');
    const div = document.createElement('div');
    div.className = 'misi-item d-flex gap-3 mb-3 align-items-start';
    div.innerHTML = `
        <div class="d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:32px;height:32px;background:linear-gradient(135deg,#2e7d32,#43a047);
                    border-radius:8px;color:#fff;font-size:.8rem;font-weight:800;margin-top:6px;">
            ${document.querySelectorAll('.misi-item').length + 1}
        </div>
        <div class="flex-grow-1">
            <textarea name="misi[]" class="form-control" rows="2" placeholder="Tulis poin misi..."></textarea>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger remove-misi flex-shrink-0"
                style="margin-top:6px;border-radius:8px;" title="Hapus">
            <i class="bi bi-trash"></i>
        </button>`;
    container.appendChild(div);
    updateNumbers();
    div.querySelector('textarea')?.focus();
});

// Hapus poin misi
document.getElementById('misiContainer')?.addEventListener('click', e => {
    if (e.target.closest('.remove-misi')) {
        const items = document.querySelectorAll('.misi-item');
        if (items.length <= 1) {
            alert('Minimal harus ada 1 poin misi.');
            return;
        }
        e.target.closest('.misi-item').remove();
        updateNumbers();
    }
});

function updateNumbers() {
    document.querySelectorAll('.misi-item').forEach((item, i) => {
        const numEl = item.querySelector('div:first-child');
        if (numEl) numEl.textContent = i + 1;
    });
    document.getElementById('misiCount').textContent = document.querySelectorAll('.misi-item').length;
}
</script>
@endpush
