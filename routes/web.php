<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\MutasiAsetController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\DepresiasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Master\KategoriAsetController;
use App\Http\Controllers\Master\LokasiController;
use App\Http\Controllers\Master\KondisiController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',          [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',         [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/', fn() => redirect()->route('dashboard'));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Aset ──────────────────────────────────────────────
    Route::resource('aset', AsetController::class);
    Route::get('/aset/{aset}/qr', [AsetController::class, 'qr'])->name('aset.qr');

    // ── Mutasi ────────────────────────────────────────────
    Route::resource('mutasi', MutasiAsetController::class)->except(['edit', 'update']);

    // ── Maintenance ───────────────────────────────────────
    Route::resource('maintenance', MaintenanceController::class);
    Route::patch('/maintenance/{maintenance}/status', [MaintenanceController::class, 'updateStatus'])
         ->name('maintenance.status');

    // ── Depresiasi ────────────────────────────────────────
    Route::get('/depresiasi',               [DepresiasiController::class, 'index'])->name('depresiasi.index');
    Route::get('/depresiasi/{aset}',        [DepresiasiController::class, 'show'])->name('depresiasi.show');
    Route::post('/depresiasi/{aset}/hitung',[DepresiasiController::class, 'hitung'])->name('depresiasi.hitung');

    // ── Laporan ───────────────────────────────────────────
    Route::get('/laporan',          [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/export',  [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan/{laporan}/download', [LaporanController::class, 'download'])->name('laporan.download');

    /*
    |----------------------------------------------------------------------
    | SuperAdmin Only Routes
    |----------------------------------------------------------------------
    */
    Route::middleware('role:superadmin')->group(function () {

        // ── Master Data ───────────────────────────────────
        Route::prefix('master')->name('master.')->group(function () {
            Route::resource('kategori',  KategoriAsetController::class);
            Route::resource('lokasi',    LokasiController::class);
            Route::resource('kondisi',   KondisiController::class);
        });

        // ── User Management ───────────────────────────────
        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
             ->name('users.toggle-status');
    });
});
