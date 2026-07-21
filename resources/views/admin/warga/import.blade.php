@extends('layouts.app')
@section('title', 'Import Data Warga')
@section('page-title', 'Import Warga')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.warga.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="mb-0 fw-700">Import Data Warga</h5>
</div>

@if(session('import_errors') && count(session('import_errors')) > 0)
    <div class="alert alert-danger mb-4 shadow-sm" style="border-radius:12px;">
        <h6 class="fw-700 mb-2"><i class="bi bi-exclamation-octagon-fill me-2"></i>Terdapat kesalahan pada file yang diimpor:</h6>
        <div style="max-height: 200px; overflow-y: auto;">
            <ul class="mb-0 ps-3" style="font-size: .85rem;">
                @foreach(session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <small class="text-danger d-block mt-2">Pemberitahuan: Baris-baris di atas telah dilewati atau gagal dimasukkan. Mohon perbaiki dan unggah kembali.</small>
    </div>
@endif

<div class="row g-4">
    {{-- Upload Card --}}
    <div class="col-lg-7">
        <div class="form-card mb-4">
            <h6 class="fw-700 mb-3" style="font-size:.95rem; color:var(--primary); border-bottom: 2px solid #eff6ff; padding-bottom:.5rem;">
                <i class="bi bi-file-earmark-arrow-up me-1"></i> Unggah File Excel / CSV
            </h6>
            <form action="{{ route('admin.warga.import.process') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-600">Pilih File (.xlsx, .xls, .csv)</label>
                    <div class="border rounded-3 p-4 text-center bg-light position-relative" style="border-style: dashed !important; border-width: 2px !important; border-color: #cbd5e1 !important;">
                        <i class="bi bi-file-earmark-excel-fill text-primary fs-1 mb-2 d-block"></i>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" class="form-control" required style="cursor: pointer;">
                        <span class="text-muted d-block mt-2" style="font-size: .8rem;">Ukuran file maksimal 5MB. Pastikan file menggunakan template resmi.</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.warga.template') }}" class="btn btn-outline-primary d-flex align-items-center gap-2" style="border-radius: 8px;">
                        <i class="bi bi-download"></i> Unduh Template Excel (.xlsx)
                    </a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="bi bi-check-circle me-1"></i> Mulai Import
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Panduan Card --}}
    <div class="col-lg-5">
        <div class="form-card" style="background: #fafafa;">
            <h6 class="fw-700 mb-3 text-warning" style="font-size:.95rem; border-bottom: 2px solid #fef08a; padding-bottom:.5rem;">
                <i class="bi bi-info-circle-fill me-1"></i> Panduan Pengisian Template
            </h6>
            <ol class="ps-3 mb-0" style="font-size: .85rem; line-height: 1.7; color: #475569;">
                <li class="mb-2"><strong>Nomor KK & NIK:</strong> Harus berupa angka 16 digit. Pastikan tidak ada spasi di awal/akhir atau terpotong oleh Excel (disarankan memformat kolom sebagai <i>Text</i>).</li>
                <li class="mb-2"><strong>Kepala Keluarga & Dusun:</strong> Jika nomor KK sudah ada di sistem, data alamat/dusun akan merujuk ke KK yang sudah ada. Jika KK baru, system otomatis membuat KK baru dengan nama kepala keluarga & alamat yang diisi di baris tersebut.</li>
                <li class="mb-2"><strong>Tanggal Lahir:</strong> Gunakan format standard <code>YYYY-MM-DD</code> (contoh: <code>1990-05-15</code>).</li>
                <li class="mb-2"><strong>Jenis Kelamin:</strong> Harus diisi <code>Laki-laki</code> atau <code>Perempuan</code>.</li>
                <li class="mb-2"><strong>Agama:</strong> Pilihan valid: <code>Islam</code>, <code>Kristen</code>, <code>Katolik</code>, <code>Hindu</code>, <code>Buddha</code>, <code>Konghucu</code>.</li>
                <li class="mb-2"><strong>Pendidikan:</strong> Pilihan valid: <code>Tidak/Belum Sekolah</code>, <code>SD/Sederajat</code>, <code>SMP/Sederajat</code>, <code>SMA/Sederajat</code>, <code>Diploma</code>, <code>Sarjana</code>, <code>Pascasarjana</code>.</li>
                <li class="mb-2"><strong>Status Perkawinan:</strong> Pilihan valid: <code>Belum Kawin</code>, <code>Kawin</code>, <code>Cerai Hidup</code>, <code>Cerai Mati</code>.</li>
            </ol>
        </div>
    </div>
</div>
@endsection
