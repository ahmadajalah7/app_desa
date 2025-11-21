<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PendudukController;


// ================== LANDING PAGE ==================
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/struktur', [LandingController::class, 'struktur'])->name('landing.struktur');
Route::get('/profil', [LandingController::class, 'profil'])->name('landing.profil');
Route::get('/pengumuman', [LandingController::class, 'pengumuman'])->name('landing.pengumuman');
Route::get('/potensi', [LandingController::class, 'potensi'])->name('landing.potensi');
Route::get('/galeri', [LandingController::class, 'galeri'])->name('landing.galeri');
Route::get('/kontak', [LandingController::class, 'kontak'])->name('landing.kontak');


// ================== AUTH (Admin & Penduduk) ==================
Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AdminAuthController::class, 'register'])->name('register.store');



// ================== MENU ADMIN ==================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Penduduk
    Route::get('/admin/penduduk', [AdminController::class, 'dataPenduduk'])->name('admin.penduduk.index');
    Route::patch('/admin/penduduk/verify/{id}', [AdminController::class, 'verifyPenduduk'])->name('admin.penduduk.verify');

    // Daftar & filter surat

    Route::get('admin/surat', [AdminController::class, 'daftarSurat'])->name('admin.surat.index');
    Route::patch('admin/surat/{id}/status', [AdminController::class, 'updateStatusSurat'])->name('admin.surat.update_status');
    Route::get('admin/surat/{id}', [AdminController::class, 'showSurat'])->name('admin.surat.show');

    // Profil admin
    Route::get('/admin/profil', [AdminController::class, 'profil'])->name('admin.profil');
});


// ================== MENU PENDUDUK ==================
Route::middleware(['auth', 'role:penduduk'])->group(function () {
    Route::get('/penduduk/dashboard', [PendudukController::class, 'dashboard'])->name('penduduk.dashboard');

    // Form pengajuan surat baru
    Route::get('surat/request', [PendudukController::class, 'requestSuratForm'])->name('request_surat');

    // Simpan pengajuan surat
    Route::post('surat/request', [PendudukController::class, 'storeRequestSurat'])->name('store_request_surat');

    // Riwayat surat milik penduduk (list semua request)
    Route::get('surat', [PendudukController::class, 'riwayatSurat'])->name('riwayat_surat');

    // Detail surat tertentu (show)
    Route::get('/riwayat-surat/{id}', [PendudukController::class, 'showSurat'])->name('surat.show'); // Sesuaikan dengan nama route yang dipanggil di index

    // Ambil persyaratan surat berdasarkan jenis surat (AJAX)
    Route::get('/get-persyaratan/{id}', [PendudukController::class, 'getPersyaratan'])->name('get_persyaratan');

    // pdf
    Route::get('penduduk/surat/{id}/pdf', [PendudukController::class, 'downloadPdf'])->name('surat.pdf');

    // profil
    Route::get('/penduduk/profil', [PendudukController::class, 'profilIndex'])->name('penduduk.profil');
});
