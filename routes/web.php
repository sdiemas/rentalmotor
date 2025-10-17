<?php

use Illuminate\Support\Facades\Route;

// ========== Auth Controllers ==========
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ========== Admin Controllers ==========
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\MotorController as AdminMotorController;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\PenyewaanController as AdminPenyewaanController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;

// ========== Pemilik Controllers ==========
use App\Http\Controllers\Pemilik\DashboardController as PemilikDashboardController;
use App\Http\Controllers\Pemilik\MotorController as PemilikMotorController;
use App\Http\Controllers\Pemilik\ReportController as PemilikReportController;

// ========== Penyewa Controllers ==========
use App\Http\Controllers\Penyewa\DashboardController as PenyewaDashboardController;
use App\Http\Controllers\Penyewa\PenyewaanController as PenyewaPenyewaanController;
use App\Http\Controllers\Penyewa\PembayaranController as PenyewaPembayaranController;
use App\Http\Controllers\Penyewa\MotorController as PenyewaMotorController;

// ========== Landing ==========
Route::view('/', 'home')->name('home');

// ========== Auth ==========
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// ========== Admin ==========
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    // /admin -> /admin/reports
    Route::get('/', fn () => redirect()->route('admin.reports.index'));

    // Dashboard (kalau tetap mau pakai controller dashboard)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Reports (index + export + data chart)
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/export/penyewaan', [ReportsController::class, 'exportPenyewaan'])->name('penyewaan.export');
        Route::get('/export/pembayaran', [ReportsController::class, 'exportPembayaran'])->name('pembayaran.export');
        Route::get('/export/pendapatan', [ReportsController::class, 'exportPendapatan'])->name('pendapatan.export');
        Route::get('/chart/penyewaan', [ReportsController::class, 'chartPenyewaan'])->name('chart.penyewaan');
    });

    // Users
    Route::resource('users', UserController::class)->except(['show']);

    // Motors + verifikasi/reject motor dari pemilik
    Route::resource('motors', AdminMotorController::class)->except(['show']);
    Route::post('motors/{motor}/verify', [AdminMotorController::class, 'verify'])->name('motors.verify');
    Route::post('motors/{motor}/reject', [AdminMotorController::class, 'reject'])->name('motors.reject');

    // === Export Motor ===
    Route::get('motors-export/csv', [\App\Http\Controllers\Admin\MotorController::class, 'exportCsv'])->name('motors.export.csv');
    Route::get('motors-export/pdf', [\App\Http\Controllers\Admin\MotorController::class, 'exportPdf'])->name('motors.export.pdf');


    // Tarif
    Route::resource('tarif', TarifController::class)->except(['show']);

    // Penyewaan (admin) + aksi
    Route::resource('penyewaan', AdminPenyewaanController::class)->except(['show']);
    Route::post('penyewaan/{penyewaan}/verifikasi', [AdminPenyewaanController::class, 'verifikasi'])->name('penyewaan.verifikasi');
    Route::post('penyewaan/{penyewaan}/tolak', [AdminPenyewaanController::class, 'tolak'])->name('penyewaan.tolak');
    Route::post('penyewaan/{penyewaan}/selesai-manual', [AdminPenyewaanController::class, 'selesaiManual'])->name('penyewaan.selesai.manual');

    // Pembayaran (admin) 
    Route::resource('pembayaran', AdminPembayaranController::class)->except(['show']);
    Route::post('pembayaran/{pembayaran}/verifikasi', [AdminPembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
    Route::post('pembayaran/{pembayaran}/tolak', [AdminPembayaranController::class, 'tolak'])->name('pembayaran.tolak');
    Route::get('pembayaran/{pembayaran}/receipt', [AdminPembayaranController::class, 'receipt'])->name('pembayaran.receipt');
    Route::get('pembayaran/{pembayaran}/receipt/pdf', [AdminPembayaranController::class, 'receiptPdf'])->name('pembayaran.receipt.pdf');


      // Riwayat Bagi Hasil
    Route::get('reports/bagi-hasil', [\App\Http\Controllers\Admin\ReportsController::class, 'bagiHasil'])
        ->name('reports.bagi-hasil');
    Route::get('reports/bagi-hasil/export/csv', [\App\Http\Controllers\Admin\ReportsController::class, 'exportBagiHasilCsv'])
        ->name('reports.bagi-hasil.csv');
    Route::get('reports/bagi-hasil/export/pdf', [\App\Http\Controllers\Admin\ReportsController::class, 'exportBagiHasilPdf'])
        ->name('reports.bagi-hasil.pdf');
});

// ========== Pemilik ==========
Route::middleware(['auth','pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/', [PemilikDashboardController::class, 'index'])->name('dashboard');

    // CRUD motor milik pemilik (menunggu verifikasi admin)
    Route::resource('motors', PemilikMotorController::class)->except(['show']);

 // Riwayat Bagi Hasil + Export
Route::get('reports/bagi-hasil', [\App\Http\Controllers\Pemilik\ReportController::class, 'bagiHasil'])
    ->name('reports.bagi-hasil');

Route::get('reports/bagi-hasil/export/excel', [\App\Http\Controllers\Pemilik\ReportController::class, 'exportExcel'])
    ->name('reports.bagi-hasil.excel');

Route::get('reports/bagi-hasil/export/pdf', [\App\Http\Controllers\Pemilik\ReportController::class, 'exportPdf'])
    ->name('reports.bagi-hasil.pdf');
});

// ========== Penyewa ==========
Route::middleware(['auth','penyewa'])->prefix('penyewa')->name('penyewa.')->group(function () {
    Route::get('/', [PenyewaDashboardController::class, 'index'])->name('dashboard');

    Route::get('/motor', [PenyewaMotorController::class, 'index'])->name('motor.index');



     // Riwayat 
    Route::get('penyewaan/riwayat', [\App\Http\Controllers\Penyewa\PenyewaanController::class, 'history'])
        ->name('penyewaan.history');

    // Export Riwayat -> CSV & PDF
    Route::get('penyewaan/riwayat/export/csv', [\App\Http\Controllers\Penyewa\PenyewaanController::class, 'exportHistoryCsv'])
        ->name('penyewaan.history.export.csv');
    Route::get('penyewaan/riwayat/export/pdf', [\App\Http\Controllers\Penyewa\PenyewaanController::class, 'exportHistoryPdf'])
        ->name('penyewaan.history.export.pdf');

    // Bayar 
    Route::get('penyewaan/{penyewaan}/bayar', [PenyewaPembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('penyewaan/{penyewaan}/bayar', [PenyewaPembayaranController::class, 'store'])->name('pembayaran.store');

    // Struk penyewa
    Route::get('pembayaran/{pembayaran}/receipt', [PenyewaPembayaranController::class,'receipt'])->name('pembayaran.receipt');
    Route::get('pembayaran/{pembayaran}/receipt.pdf', [PenyewaPembayaranController::class,'receiptPdf'])->name('pembayaran.receipt.pdf');

    // Resource penyewaan 
    Route::resource('penyewaan', PenyewaPenyewaanController::class)->except(['show']);
});
