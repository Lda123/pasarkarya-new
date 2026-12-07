<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaProductController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\PembeliOrderController;
use App\Http\Controllers\MahasiswaOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartCheckoutController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminActivityLogController;

// BERANDA
// (pengecekan admin dipindah ke HomeController@index)
Route::get('/', [HomeController::class, 'index'])->name('home');

// KATALOG
Route::get('/katalog', [HomeController::class, 'catalog'])->name('catalog');

// DATA WILAYAH
Route::prefix('api/regions')->name('regions.')->group(function () {
    Route::get('/kota', [RegionController::class, 'getKota'])->name('kota');
    Route::get('/kecamatan', [RegionController::class, 'getKecamatan'])->name('kecamatan');
    Route::get('/desa', [RegionController::class, 'getDesa'])->name('desa');
});

// TENTANG
Route::view('/tentang', 'tentang')->name('tentang');

// DETAIL PRODUK
Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.show');

// AUTENTIKASI
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// PROFIL
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');
            
            // LOG AKTIVITAS
        Route::get('/aktivitas', [AdminActivityLogController::class, 'index'])
            ->name('aktivitas.index');

        // CRUD KATEGORI
        Route::get('/kategori', [AdminCategoryController::class, 'index'])
            ->name('kategori.index');

        Route::post('/kategori', [AdminCategoryController::class, 'store'])
            ->name('kategori.store');

        Route::put('/kategori/{category}', [AdminCategoryController::class, 'update'])
            ->name('kategori.update');

        Route::delete('/kategori/{category}', [AdminCategoryController::class, 'destroy'])
            ->name('kategori.destroy');

        // VERIFIKASI PRODUK
        Route::get('/produk', [AdminProductController::class, 'index'])
            ->name('produk.index');

        Route::post('/produk/{product}/approve', [AdminProductController::class, 'approve'])
            ->name('produk.approve');

        Route::post('/produk/{product}/reject', [AdminProductController::class, 'reject'])
            ->name('produk.reject');

        // Kelola Semua Produk
        Route::get('/produk/semua', [AdminProductController::class, 'allProducts'])->name('produk.all');
        Route::get('/produk/{product}/edit', [AdminProductController::class, 'edit'])->name('produk.edit');
        Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('produk.update');

        // TAMBAHKAN BARIS INI UNTUK HAPUS
        Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('produk.destroy');
    });

// MAHASISWA
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])
            ->name('dashboard');

        Route::delete('produk/bulk/delete', [MahasiswaProductController::class, 'bulkDestroy'])
            ->name('produk.bulkDestroy');

        Route::resource('produk', MahasiswaProductController::class)
            ->parameters(['produk' => 'product']);

        // PESANAN
        Route::get('/pesanan', [MahasiswaOrderController::class, 'index'])
            ->name('pesanan.index');

        Route::put('/pesanan/{order}/status', [MahasiswaOrderController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');
    });

// PEMBELI
Route::middleware(['auth', 'role:pembeli'])
    ->prefix('pembeli')
    ->name('pembeli.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'pembeli'])
            ->name('dashboard');

        // PEMBATALAN PESANAN
        Route::post('/pesanan/{order}/batal', [PembeliOrderController::class, 'cancel'])
            ->name('pesanan.cancel');

        // KONFIRMASI PESANAN SELESAI
        Route::post('/pesanan/{order}/selesai', [PembeliOrderController::class, 'complete'])
            ->name('pesanan.complete');

        // KERANJANG
        Route::get('/keranjang', [CartController::class, 'index'])
            ->name('keranjang.index');

        Route::post('/keranjang/{id}', [CartController::class, 'store'])
            ->name('keranjang.store');

        Route::put('/keranjang/{id}', [CartController::class, 'update'])
            ->name('keranjang.update');

        Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])
            ->name('keranjang.destroy');

        // CHECKOUT KERANJANG
        Route::get('/checkout-keranjang', [CartCheckoutController::class, 'create'])
            ->name('checkout.keranjang.create');

        Route::post('/checkout-keranjang', [CartCheckoutController::class, 'store'])
            ->name('checkout.keranjang.store');

        // CHECKOUT PRODUK
        Route::get('/checkout/{product}', [PembeliOrderController::class, 'create'])
            ->name('checkout.create');

        Route::post('/checkout/{product}', [PembeliOrderController::class, 'store'])
            ->name('checkout.store');
    });
