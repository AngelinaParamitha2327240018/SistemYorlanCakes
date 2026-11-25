<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Customer\OrderWizardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminQuotaController;
use App\Http\Controllers\Admin\AdminRecapController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\PrivateFileController;

/*
|--------------------------------------------------------------------------
| Web Routes - Yorlan Cakes Order
|--------------------------------------------------------------------------
*/

// Halaman Beranda Publik
Route::get('/', function () {
    return view('welcome-yorlan');
})->name('home');

// Autentikasi Publik
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Berkas Privat Terproteksi (Hanya pemilik atau Admin/Pemilik)
Route::middleware('auth')->group(function () {
    Route::get('/private/references/{reference}', [PrivateFileController::class, 'showReference'])->name('private.reference');
    Route::get('/private/proofs/{payment}', [PrivateFileController::class, 'showDpPayment'])->name('private.proof');
});

// ROUTE PELANGGAN
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('customer.')->group(function () {
    // Pesan Kue (Wizard)
    Route::get('/pesan-kue', [OrderWizardController::class, 'create'])->name('orders.create');
    Route::post('/pesan-kue', [OrderWizardController::class, 'store'])->name('orders.store');

    // Pesanan Saya
    Route::get('/pesanan-saya', [OrderWizardController::class, 'index'])->name('orders.index');
    Route::get('/pesanan-saya/{order}', [OrderWizardController::class, 'show'])->name('orders.show');
    Route::post('/pesanan-saya/{order}/setuju-harga', [OrderWizardController::class, 'acceptPrice'])->name('orders.accept-price');
    Route::post('/pesanan-saya/{order}/tolak-harga', [OrderWizardController::class, 'rejectPrice'])->name('orders.reject-price');
    Route::post('/pesanan-saya/{order}/unggah-dp', [OrderWizardController::class, 'uploadDp'])->name('orders.upload-dp');
});

// Shortcut URL /pesan-kue & /pesanan-saya untuk kemudahan navigasi
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesan-kue', fn() => redirect()->route('customer.orders.create'));
    Route::get('/pesanan-saya', fn() => redirect()->route('customer.orders.index'));
});

// ROUTE ADMIN & PEMILIK
Route::middleware(['auth', 'role:admin,pemilik'])->prefix('admin')->name('admin.')->group(function () {
    // Dasbor Pesanan
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/dashboard', fn() => redirect()->route('admin.orders.index'))->name('dashboard');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/kirim-harga', [AdminOrderController::class, 'setPrice'])->name('orders.set-price');
    Route::post('/pesanan/{order}/verifikasi-dp', [AdminOrderController::class, 'verifyDp'])->name('orders.verify-dp');
    Route::post('/pesanan/{order}/tolak-dp', [AdminOrderController::class, 'rejectDp'])->name('orders.reject-dp');
    Route::post('/pesanan/{order}/dekorasi-akhir', [AdminOrderController::class, 'markDecorFinal'])->name('orders.decor-final');
    Route::post('/pesanan/{order}/ubah-pesanan', [AdminOrderController::class, 'updateAfterDp'])->name('orders.update-after-dp');
    Route::post('/pesanan/{order}/siap-diambil', [AdminOrderController::class, 'markReady'])->name('orders.mark-ready');

    // Manajemen Kuota
    Route::get('/kuota', [AdminQuotaController::class, 'index'])->name('quota.index');
    Route::post('/kuota/{date}/kapasitas', [AdminQuotaController::class, 'updateCapacity'])->name('quota.update-capacity');

    // Rekapitulasi Produksi Dapur
    Route::get('/rekap-produksi', [AdminRecapController::class, 'index'])->name('recap.index');
    Route::post('/rekap-produksi/{order}/ornamen', [AdminRecapController::class, 'saveOrnament'])->name('recap.save-ornament');
    Route::delete('/rekap-produksi/ornamen/{ornament}', [AdminRecapController::class, 'deleteOrnament'])->name('recap.delete-ornament');
    Route::get('/rekap-produksi/pdf/{date}', [AdminRecapController::class, 'exportPdf'])->name('recap.pdf');
    Route::get('/rekap-produksi/cetak/{date}', [AdminRecapController::class, 'printView'])->name('recap.print');

    // Laporan Penjualan
    Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf', [AdminReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/laporan/csv', [AdminReportController::class, 'exportCsv'])->name('reports.csv');

    // Pengaturan Toko & Akun (Khusus Pemilik kelola admin)
    Route::get('/pengaturan', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::post('/pengaturan/toko', [AdminSettingsController::class, 'updateStoreSettings'])->name('settings.store');
    Route::post('/pengaturan/admin/{user}/toggle', [AdminSettingsController::class, 'toggleAdminStatus'])->name('settings.toggle-admin');
});
