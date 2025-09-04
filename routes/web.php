<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukTransaksiController;
use App\Http\Controllers\AdminProdukController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/tes', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/produk', [ProdukTransaksiController::class, 'produkTab'])->name('dashboard.produk');
    // Route GET lain tetap di masing-masing group bos/karyawan
});

Route::middleware(['auth', 'role:bos'])->group(function () {
    Route::get('/dashboard/bos', [DashboardController::class, 'bos'])->name('dashboard.bos');
    Route::get('/dashboard/gudang', [App\Http\Controllers\GudangController::class, 'index'])->name('dashboard.gudang');
    Route::post('/dashboard/gudang', [App\Http\Controllers\GudangController::class, 'store'])->name('dashboard.gudang.store');
    Route::put('/dashboard/gudang/{id}', [App\Http\Controllers\GudangController::class, 'update'])->name('dashboard.gudang.update');
    Route::delete('/dashboard/gudang/{id}', [App\Http\Controllers\GudangController::class, 'destroy'])->name('dashboard.gudang.destroy');
    Route::get('/dashboard/gudang/{id}', [App\Http\Controllers\GudangController::class, 'show'])->name('dashboard.gudang.show');

    Route::get('/dashboard/user', [App\Http\Controllers\UserController::class, 'index'])->name('dashboard.user');
    Route::post('/dashboard/user', [App\Http\Controllers\UserController::class, 'store'])->name('dashboard.user.store');
    Route::put('/dashboard/user/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('dashboard.user.update');
    Route::delete('/dashboard/user/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('dashboard.user.destroy');
    Route::get('/dashboard/user/{id}', [App\Http\Controllers\UserController::class, 'show'])->name('dashboard.user.show');

    Route::get('/dashboard/transaksi', [App\Http\Controllers\AdminTransaksiController::class, 'index'])->name('dashboard.transaksi');

    // Admin Produk Management
    Route::get('/dashboard/admin/produk', [AdminProdukController::class, 'index'])->name('dashboard.admin.produk');
    Route::get('/dashboard/admin/produk/data', [AdminProdukController::class, 'getData'])->name('dashboard.admin.produk.data');
    Route::post('/dashboard/admin/produk/{id}/harga', [AdminProdukController::class, 'updateHarga'])->name('dashboard.admin.produk.harga');
    Route::delete('/dashboard/admin/produk/{id}', [AdminProdukController::class, 'destroy'])->name('dashboard.admin.produk.destroy');

    Route::get('/dashboard/admin/stok-gudang', [App\Http\Controllers\StokGudangController::class, 'index'])->name('dashboard.stokgudang.admin');
    Route::get('/dashboard/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('dashboard.laporan');
    Route::get('/dashboard/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('dashboard.profile');
    Route::post('/dashboard/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('dashboard.profile.update');
    Route::get('/dashboard/pengaturan', function () {
        return view('dashboard.pengaturan'); })->name('dashboard.pengaturan');
});

Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/dashboard/karyawan', [DashboardController::class, 'karyawan'])->name('dashboard.karyawan');
    Route::get('/dashboard/stok-gudang', [App\Http\Controllers\StokGudangController::class, 'index'])->name('dashboard.stokgudang');
    Route::post('/dashboard/produk', [ProdukTransaksiController::class, 'produkStore'])->name('dashboard.produk.store');
    Route::post('/dashboard/produk-masuk', [ProdukTransaksiController::class, 'produkMasukStore'])->name('dashboard.produkmasuk.store');
    Route::post('/dashboard/produk-keluar', [ProdukTransaksiController::class, 'produkKeluarStore'])->name('dashboard.produkkeluar.store');
    Route::post('/dashboard/kategori', [ProdukTransaksiController::class, 'storeKategori'])->name('dashboard.kategori.store');
});
