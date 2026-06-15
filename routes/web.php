<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\IndustriController;
use App\Http\Controllers\SiswaController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Root redirect
Route::get('/', [AuthController::class, 'showLogin']);

// Admin Dashboard & Management Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // CRUD Kelas PKL
    Route::get('/kelas', [AdminController::class, 'kelasIndex'])->name('kelas.index');
    Route::post('/kelas', [AdminController::class, 'kelasStore'])->name('kelas.store');
    Route::put('/kelas/{id}', [AdminController::class, 'kelasUpdate'])->name('kelas.update');
    Route::delete('/kelas/{id}', [AdminController::class, 'kelasDestroy'])->name('kelas.destroy');
    
    // CRUD Periode PKL
    Route::get('/periode', [AdminController::class, 'periodeIndex'])->name('periode.index');
    Route::post('/periode', [AdminController::class, 'periodeStore'])->name('periode.store');
    Route::put('/periode/{id}', [AdminController::class, 'periodeUpdate'])->name('periode.update');
    Route::delete('/periode/{id}', [AdminController::class, 'periodeDestroy'])->name('periode.destroy');
    
    // CRUD Lokasi PKL
    Route::get('/lokasi', [AdminController::class, 'lokasiIndex'])->name('lokasi.index');
    Route::post('/lokasi', [AdminController::class, 'lokasiStore'])->name('lokasi.store');
    Route::put('/lokasi/{id}', [AdminController::class, 'lokasiUpdate'])->name('lokasi.update');
    Route::delete('/lokasi/{id}', [AdminController::class, 'lokasiDestroy'])->name('lokasi.destroy');
    
    // CRUD Guru
    Route::get('/guru', [AdminController::class, 'guruIndex'])->name('guru.index');
    Route::post('/guru', [AdminController::class, 'guruStore'])->name('guru.store');
    Route::put('/guru/{id}', [AdminController::class, 'guruUpdate'])->name('guru.update');
    Route::delete('/guru/{id}', [AdminController::class, 'guruDestroy'])->name('guru.destroy');
    
    // CRUD Industri
    Route::get('/industri', [AdminController::class, 'industriIndex'])->name('industri.index');
    Route::post('/industri', [AdminController::class, 'industriStore'])->name('industri.store');
    Route::put('/industri/{id}', [AdminController::class, 'industriUpdate'])->name('industri.update');
    Route::delete('/industri/{id}', [AdminController::class, 'industriDestroy'])->name('industri.destroy');
    
    // CRUD Siswa
    Route::get('/siswa', [AdminController::class, 'siswaIndex'])->name('siswa.index');
    Route::post('/siswa', [AdminController::class, 'siswaStore'])->name('siswa.store');
    Route::put('/siswa/{id}', [AdminController::class, 'siswaUpdate'])->name('siswa.update');
    Route::delete('/siswa/{id}', [AdminController::class, 'siswaDestroy'])->name('siswa.destroy');
    
    // Assignments & Scheduling
    Route::get('/assignments', [AdminController::class, 'assignments'])->name('assignments.index');
    Route::post('/assignments/{id}', [AdminController::class, 'updateAssignment'])->name('assignments.update');
});

// Guru Routes
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
    Route::get('/kelas/{id}', [GuruController::class, 'showKelas'])->name('kelas.show');
    Route::get('/siswa/{id}', [GuruController::class, 'showSiswa'])->name('siswa.show');
    Route::post('/siswa/{id}/nilai', [GuruController::class, 'submitPenilaian'])->name('siswa.nilai');
    Route::get('/profil', [GuruController::class, 'profil'])->name('profil');
});

// Industri Routes
Route::middleware(['auth', 'role:industri'])->prefix('industri')->name('industri.')->group(function () {
    Route::get('/dashboard', [IndustriController::class, 'dashboard'])->name('dashboard');
    Route::get('/siswa/{id}', [IndustriController::class, 'showSiswa'])->name('siswa.show');
    Route::post('/siswa/{id}/nilai', [IndustriController::class, 'submitPenilaian'])->name('siswa.nilai');
    Route::post('/siswa/{id}/laporan', [IndustriController::class, 'submitLaporan'])->name('siswa.laporan');
    Route::post('/izin/{id}/setujui', [IndustriController::class, 'setujuiIzin'])->name('izin.setujui');
    Route::post('/izin/{id}/tolak', [IndustriController::class, 'tolakIzin'])->name('izin.tolak');
    Route::get('/profil', [IndustriController::class, 'profil'])->name('profil');
});

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::post('/absensi/masuk', [SiswaController::class, 'absensiMasuk'])->name('absensi.masuk');
    Route::post('/absensi/pulang', [SiswaController::class, 'absensiPulang'])->name('absensi.pulang');
    Route::get('/jurnal', [SiswaController::class, 'jurnal'])->name('jurnal.index');
    Route::post('/jurnal', [SiswaController::class, 'submitJurnal'])->name('jurnal.store');
    Route::get('/izin', [SiswaController::class, 'izin'])->name('izin.index');
    Route::post('/izin', [SiswaController::class, 'submitIzin'])->name('izin.store');
    Route::get('/profil', [SiswaController::class, 'profil'])->name('profil');
});
