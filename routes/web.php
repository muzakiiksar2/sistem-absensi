<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\IzinController;
use App\Http\Controllers\JadwalController;

// ── Redirect root → login ────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

// ── Guest only ───────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

// ── Auth required ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ── Dashboard ───────────────────────────────────────────────
    // admin  → views/dashboard/admin.blade.php
    // user   → views/dashboard/user.blade.php
    Route::get('/dashboard',      [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/user', [DashboardController::class, 'index'])->name('dashboard.user');

    // ── Profil ──────────────────────────────────────────────────
    Route::get('/profile/edit',   [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');

    // ── Absensi (Anggota) ───────────────────────────────────────
    // views: absensi/create.blade.php, absensi/riwayat.blade.php
    Route::prefix('absensi')->name('absensi.')->group(function () {
        Route::get('/piket',   [AbsensiController::class, 'create'])->name('create');   // UC-02
        Route::post('/piket',  [AbsensiController::class, 'store'])->name('store');
        Route::get('/riwayat', [AbsensiController::class, 'riwayat'])->name('riwayat'); // UC-05
    });

    // ── Jadwal (semua role bisa lihat) ──────────────────────────
    // views: jadwal/index.blade.php
    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/', [JadwalController::class, 'index'])->name('index');             // UC-07
    });

    // ── Izin (Anggota) ──────────────────────────────────────────
    // views: izin/create.blade.php, izin/riwayat.blade.php
    Route::prefix('izin')->name('izin.')->group(function () {
        Route::get('/buat',  [IzinController::class, 'create'])->name('create');        // UC-06
        Route::post('/',     [IzinController::class, 'store'])->name('store');
        Route::get('/saya',  [IzinController::class, 'riwayat'])->name('riwayat');
    });

    // ── Admin Only ──────────────────────────────────────────────
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        // Rekap absensi — views: absensi/index.blade.php
        Route::get('/absensi',                  [AbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/absensi/export',           [AbsensiController::class, 'export'])->name('absensi.export');
        Route::get('/absensi/anggota/{userId}', [AbsensiController::class, 'showAnggota'])->name('absensi.anggota');

        // Kelola jadwal — views: jadwal/index.blade.php
        Route::post('/jadwal',         [JadwalController::class, 'store'])->name('jadwal.store');
        Route::delete('/jadwal/{id}',  [JadwalController::class, 'destroy'])->name('jadwal.destroy');

        // Validasi izin — views: izin/index.blade.php
        Route::get('/izin',                [IzinController::class, 'index'])->name('izin.index');
        Route::patch('/izin/{id}/setujui', [IzinController::class, 'approve'])->name('izin.approve');
        Route::patch('/izin/{id}/tolak',   [IzinController::class, 'reject'])->name('izin.reject');

        // Data anggota
        Route::get('/anggota',         [UserController::class, 'index'])->name('anggota.index');
        Route::post('/anggota',        [UserController::class, 'store'])->name('users.store');
        Route::put('/anggota/{id}',    [UserController::class, 'update'])->name('users.update');
        Route::delete('/anggota/{id}', [UserController::class, 'destroy'])->name('anggota.destroy');
    });

});