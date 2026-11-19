<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KomplainController;
use App\Http\Controllers\DashboardKomplainController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'formRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'formLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

});

// Route untuk pemilik bisnis yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard utama
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Daftar komplain
    Route::get('/dashboard/komplain', [DashboardKomplainController::class, 'index'])
        ->name('dashboard.komplain');

    // Detail komplain
    Route::get('/dashboard/komplain/{id}', [DashboardKomplainController::class, 'show'])
        ->name('dashboard.komplain.show');

    // Memperbarui status komplain
    Route::patch('/dashboard/komplain/{id}/status', [DashboardKomplainController::class, 'updateStatus'])
        ->name('dashboard.komplain.status');

    // Mengirim balasan kepada pelanggan
    Route::post('/dashboard/komplain/{id}/balasan', [DashboardKomplainController::class, 'storeBalasan'])
        ->name('dashboard.komplain.balasan');

    // CRUD produk
    Route::resource('produk', ProdukController::class)->except(['show']);

});

// Route publik untuk pelanggan

// Form komentar pelanggan
Route::get('/toko/{slug}/komentar', [KomplainController::class, 'form'])
    ->name('komplain.form');

// Menyimpan komentar pelanggan
Route::post('/toko/{slug}/komentar', [KomplainController::class, 'store'])
    ->name('komplain.store');

// Halaman percakapan pelanggan menggunakan token rahasia
Route::get('/percakapan/{token}', [KomplainController::class, 'percakapan'])
    ->name('komplain.percakapan');

// Halaman toko publik
Route::get('/toko/{slug}', function ($slug) {

    $bisnis = \App\Models\Bisnis::where('slug', $slug)->firstOrFail();

    $produks = $bisnis->produks()
        ->where('aktif', true)
        ->get();

    return view('toko.show', compact('bisnis', 'produks'));

})->name('toko.show');