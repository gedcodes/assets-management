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
use App\Http\Controllers\Admin\SettingController;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::get('/aset-info/{kode}', [AsetController::class, 'publicShow'])->name('aset.public');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated
Route::middleware('auth')->group(function () {

    Route::get('/', fn() => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/modal-data', [App\Http\Controllers\DashboardController::class, 'getModalData'])->name('dashboard.modal_data');

    // Aset
    Route::get('/aset/qr-bulk', [AsetController::class, 'qrBulk'])->name('aset.qr-bulk');
    Route::resource('aset', AsetController::class); // Ini sudah ada
    Route::get('/aset/{aset}/qr',         [AsetController::class, 'qr'])->name('aset.qr');
    Route::get('/aset/qr-lookup',          [AsetController::class, 'qrLookup'])->name('aset.qr-lookup');

    // Mutasi
    Route::resource('mutasi', MutasiAsetController::class)->except(['edit', 'update']);
    Route::get('/mutasi/{mutasi}/print', [MutasiAsetController::class, 'print'])->name('mutasi.print');

    // Maintenance
    Route::resource('maintenance', MaintenanceController::class);
    Route::patch('/maintenance/{maintenance}/status', [MaintenanceController::class, 'updateStatus'])->name('maintenance.status');

    // Depresiasi
    Route::get('/depresiasi',                [DepresiasiController::class, 'index'])->name('depresiasi.index');
    Route::get('/depresiasi/{aset}',         [DepresiasiController::class, 'show'])->name('depresiasi.show');
    Route::post('/depresiasi/{aset}/hitung', [DepresiasiController::class, 'hitung'])->name('depresiasi.hitung');

    // Laporan
    Route::get('/laporan',                        [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/export',                [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan/{laporan}/download',     [LaporanController::class, 'download'])->name('laporan.download');

    // SuperAdmin only
    Route::middleware('role:superadmin')->group(function () {

        Route::prefix('master')->name('master.')->group(function () {
            Route::resource('kategori', KategoriAsetController::class);
            Route::resource('lokasi',   LokasiController::class);
            Route::resource('kondisi',  KondisiController::class);
        });

        Route::resource('users', UserController::class);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Pengaturan situs: identitas, data perusahaan, logo.
        Route::get('/settings',       [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings',       [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/logo', [SettingController::class, 'updateLogo'])->name('settings.logo.update');
        Route::post('/settings/login-background', [SettingController::class, 'updateLoginBackground'])->name('settings.login-background.update');
    });
});
