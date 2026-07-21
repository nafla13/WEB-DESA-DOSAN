<?php

use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DesaSettingController;
use App\Http\Controllers\Admin\KartuKeluargaController;
use App\Http\Controllers\Admin\PengajuanSuratController as AdminPengajuanSuratController;
use App\Http\Controllers\Admin\StrukturController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\WargaController as AdminWargaController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\PengajuanSuratController as WargaPengajuanSuratController;
use App\Http\Controllers\Warga\ProfileController as WargaProfileController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────────────
// PUBLIC ROUTES — No authentication required
// ─────────────────────────────────────────────────────────────
Route::get('/',          [PublicController::class, 'index'])->name('home');
Route::get('/profil',    [PublicController::class, 'profil'])->name('publik.profil');
Route::get('/berita',    [PublicController::class, 'berita'])->name('publik.berita');
Route::get('/layanan',   [PublicController::class, 'layanan'])->name('publik.layanan');
Route::get('/berita/{slug}', [PublicController::class, 'showBerita'])->name('berita.show');

// ─────────────────────────────────────────────────────────────
// AUTH ROUTES — Laravel Breeze provides login/register/etc.
// ─────────────────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ─────────────────────────────────────────────────────────────
// REDIRECT after login based on role
// ─────────────────────────────────────────────────────────────
Route::middleware('auth')->get('/dashboard', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('warga.dashboard');
})->name('dashboard');

// ─────────────────────────────────────────────────────────────
// ADMIN ROUTES — requires auth + admin role
// ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Admin Profile
    Route::get('/profile',          [AdminProfileController::class, 'show'])->name('profile');
    Route::put('/profile',          [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');

    // User Management
    Route::resource('users', UserManagementController::class)->except(['show']);

    // Module B: Data Kependudukan — Kartu Keluarga
    Route::resource('kk', KartuKeluargaController::class)->except(['show']);
    Route::get('kk/{kk}/detail', [KartuKeluargaController::class, 'show'])->name('kk.show');

    // Module B: Data Kependudukan — Warga
    Route::resource('warga', AdminWargaController::class);
    Route::get('warga-export',           [AdminWargaController::class, 'export'])->name('warga.export');
    Route::get('warga-import',           [AdminWargaController::class, 'importForm'])->name('warga.import');
    Route::post('warga-import',          [AdminWargaController::class, 'import'])->name('warga.import.process');
    Route::get('warga-template',         [AdminWargaController::class, 'downloadTemplate'])->name('warga.template');

    // Module C: Manajemen Berita
    Route::resource('berita', AdminBeritaController::class)->parameters(['berita' => 'berita']);

    // Module D: Layanan Administrasi — Admin manages letter requests
    Route::prefix('surat')->name('surat.')->group(function () {
        Route::get('/', [AdminPengajuanSuratController::class, 'index'])->name('index');
        Route::get('/{pengajuanSurat}', [AdminPengajuanSuratController::class, 'show'])->name('show');
        Route::patch('/{pengajuanSurat}/status', [AdminPengajuanSuratController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{pengajuanSurat}', [AdminPengajuanSuratController::class, 'destroy'])->name('destroy');
    });

    // Module E: Pengaturan Konten Desa
    Route::prefix('settings')->name('settings.')->group(function () {
        // Profil Desa
        Route::get('/profil',      [DesaSettingController::class, 'profil'])->name('profil');
        Route::put('/profil',      [DesaSettingController::class, 'updateProfil'])->name('profil.update');

        // Visi & Misi
        Route::get('/visi-misi',   [DesaSettingController::class, 'visiMisi'])->name('visi-misi');
        Route::put('/visi-misi',   [DesaSettingController::class, 'updateVisiMisi'])->name('visi-misi.update');

        // Struktur Organisasi
        Route::get('/struktur',    [StrukturController::class, 'index'])->name('struktur');
        Route::post('/struktur',   [StrukturController::class, 'store'])->name('struktur.store');
        Route::put('/struktur/{struktur}',    [StrukturController::class, 'update'])->name('struktur.update');
        Route::delete('/struktur/{struktur}', [StrukturController::class, 'destroy'])->name('struktur.destroy');
    });
});

// ─────────────────────────────────────────────────────────────
// WARGA ROUTES — requires auth + warga role
// ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'warga'])->prefix('warga')->name('warga.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [WargaProfileController::class, 'index'])->name('profile');
    Route::patch('/profile/password', [WargaProfileController::class, 'updatePassword'])->name('profile.update-password');

    // Module D: Layanan Administrasi — Warga submits and views letter requests
    Route::prefix('surat')->name('surat.')->group(function () {
        Route::get('/', [WargaPengajuanSuratController::class, 'index'])->name('index');
        Route::get('/buat', [WargaPengajuanSuratController::class, 'create'])->name('create');
        Route::post('/', [WargaPengajuanSuratController::class, 'store'])->name('store');
        Route::get('/{pengajuanSurat}', [WargaPengajuanSuratController::class, 'show'])->name('show');
    });
});
