<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\MutasiBarangController;
use App\Http\Controllers\TokoPembeliController;
use App\Http\Controllers\PengaturanTokoController;

// Halaman utama -> Etalase Toko Hijab (gaya Daissy)
Route::get('/', [TokoPembeliController::class, 'etalase'])
    ->name('toko.etalase');
Route::post('/asisten-belanja', [TokoPembeliController::class, 'asistenBelanja'])
    ->name('toko.asisten');
Route::get('/produk-detail/{produk}', [TokoPembeliController::class, 'detail'])
    ->name('toko.detail');

// Keranjang Belanja (Publik & Pembeli)
Route::post('/keranjang/tambah/{id}', [TokoPembeliController::class, 'tambahKeranjang'])
    ->name('toko.keranjang.tambah');

Route::patch('/keranjang/update/{id}', [TokoPembeliController::class, 'updateKeranjang'])
    ->name('toko.keranjang.update');

Route::delete('/keranjang/hapus/{id}', [TokoPembeliController::class, 'hapusKeranjang'])
    ->name('toko.keranjang.hapus');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Route Logout, Checkout & Struk (semua user login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/checkout', [TokoPembeliController::class, 'checkout'])->name('toko.checkout');
    Route::get('/struk/{kode}', [TokoPembeliController::class, 'struk'])->name('pembeli.struk');
    Route::get('/pesanan-saya', [TokoPembeliController::class, 'pesanan'])
        ->middleware('role:pembeli')
        ->name('pembeli.pesanan');
});

// Route khusus PENJUAL / ADMIN (Pemilik Toko Hijab)
Route::middleware(['auth', 'role:penjual'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Barang Masuk, Barang Keluar (Otomatis), Laporan & Grafik Penjualan
    Route::get('/barang-masuk', [MutasiBarangController::class, 'barangMasuk'])
        ->name('mutasi.masuk');

    Route::get('/barang-keluar', [MutasiBarangController::class, 'barangKeluar'])
        ->name('mutasi.keluar');

    Route::get('/laporan-barang', [MutasiBarangController::class, 'laporan'])
        ->name('mutasi.laporan');

    Route::get('/grafik-penjualan', [MutasiBarangController::class, 'grafikPenjualan'])
        ->name('penjualan.grafik');

    Route::delete('/mutasi-barang/{id}', [MutasiBarangController::class, 'destroy'])
        ->name('mutasi.destroy');

    // CRUD produk hijab
    Route::resource('produk', ProdukController::class)->except(['show']);
Route::post('/produk/generate-deskripsi', [ProdukController::class, 'generateDeskripsi'])->name('produk.generate-deskripsi');
    Route::post('/kategori', [ProdukController::class, 'storeKategori'])->name('kategori.store');
    Route::delete('/kategori/{kategori}', [ProdukController::class, 'destroyKategori'])->name('kategori.destroy');
    Route::post('/ukuran', [ProdukController::class, 'storeUkuran'])->name('ukuran.store');
    Route::put('/ukuran/{ukuran}', [ProdukController::class, 'updateUkuran'])->name('ukuran.update');
    Route::delete('/ukuran/{ukuran}', [ProdukController::class, 'destroyUkuran'])->name('ukuran.destroy');

    // Pelanggan terdaftar
    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');
    Route::put('/pelanggan/{user}/poin', [PelangganController::class, 'updatePoin'])
        ->name('pelanggan.poin.update');

    // Kelola Nama & Profil Toko
    Route::get('/pengaturan-toko', [PengaturanTokoController::class, 'edit'])
        ->name('toko.pengaturan');
    Route::put('/pengaturan-toko', [PengaturanTokoController::class, 'update'])
        ->name('toko.pengaturan.update');
});

// Halaman toko publik (per slug)
Route::get('/toko/{slug}', function ($slug) {
    $bisnis = \App\Models\Bisnis::where('slug', $slug)->firstOrFail();
    $produks = $bisnis->produks()->where('aktif', true)->get();
    return view('toko.show', compact('bisnis', 'produks'));
})->name('toko.show');
