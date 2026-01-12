<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AbsensiController; // DARI ANDA (Absensi)
use App\Http\Controllers\CheckoutController; // DARI TEMAN ANDA (Checkout/Keranjang)
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AboutController;

// --- Cart Routes ---
Route::resource('cart', CartController::class)->middleware(['auth', 'verified']);
Route::patch('/cart/{id}/update', [CartController::class, 'update'])->middleware(['auth', 'verified'])->name('cart.update');

// --- Checkout Routes (DARI TEMAN ANDA) ---
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index')->middleware(['auth','verified']);
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process')->middleware(['auth','verified']);
Route::get('/checkout/{order}/pay', [CheckoutController::class, 'pay'])->name('checkout.pay')->middleware(['auth','verified']);
Route::post('/checkout/{order}/payment-callback', [CheckoutController::class, 'paymentCallback'])->name('checkout.callback')->middleware(['auth','verified']);
Route::get('/checkout/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success')->middleware(['auth','verified']);

// Print nota (clean print page)
Route::get('/checkout/{order}/print-nota', [CheckoutController::class, 'printNota'])->name('checkout.print-nota')->middleware(['auth','verified']);

// API Endpoint untuk Update Delivery Status
Route::put('/api/orders/{order}/delivery-status', [CheckoutController::class, 'updateDeliveryStatus'])->middleware(['auth','verified']);


// --- Standard Laravel Routes ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// --- Absensi Routes (DARI ANDA) ---
Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
Route::match(['POST', 'PATCH'], '/absensi/update', [AbsensiController::class, 'updateAbsensi'])->name('absensi.update');
Route::post('/absensi/semua', [AbsensiController::class, 'absenSemua'])->name('absensi.semua');
Route::delete('/absensi/reset', [AbsensiController::class, 'resetAbsensi'])->name('absensi.reset');
Route::post('/karyawan/tambah', [AbsensiController::class, 'tambahKaryawan'])->name('karyawan.tambah');
Route::put('/absensi/karyawan/update', [AbsensiController::class, 'updateKaryawan'])->name('absensi.update-karyawan');
Route::get('/absensi/get-karyawan/{id}', [AbsensiController::class, 'getKaryawan'])->name('absensi.get-karyawan');
Route::delete('/absensi/karyawan/{id}', [AbsensiController::class, 'hapusKaryawan'])->name('absensi.hapus-karyawan');
Route::get('/absensi/cetak-slip/{id}', [AbsensiController::class, 'cetakSlipGaji'])->name('absensi.cetak-slip');


// URL-nya nanti: http://localhost:8000/riwayat-transaksi
Route::get('/riwayat-transaksi', [OrderController::class, 'index'])->name('orders.history');

// --- Report Routes ---
Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index')->middleware(['auth', 'verified']);
Route::get('/laporan/print', [ReportController::class, 'print'])->name('reports.print')->middleware(['auth', 'verified']);


// --- Produk Resource Route (Existing) ---
Route::resource('produk', ProdukController::class)
    ->middleware(['auth', 'verified']);

// Inline threshold update (AJAX)
Route::patch('/produk/{produk}/threshold', [ProdukController::class, 'updateThreshold'])
    ->name('produk.update-threshold')
    ->middleware(['auth', 'verified']);

// --- About Route ---
Route::get('/about', [AboutController::class, 'index'])->name('about')->middleware(['auth', 'verified']);

// --- Profile Routes (Existing) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';