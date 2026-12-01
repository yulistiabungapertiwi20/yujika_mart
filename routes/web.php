
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SupplierController;

// Halaman utama diarahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard khusus Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
// Manajemen Data Pengguna
Route::resource('pengguna', UserController::class)
    ->except(['show'])
    ->parameters(['pengguna' => 'user']);

    // Manajemen Kategori Barang
Route::resource('kategori', KategoriController::class)
    ->except(['show']);

    // Manajemen Data Produk
Route::resource('produk', ProdukController::class)
    ->except(['show'])
    ->parameters(['produk' => 'produk']);

    Route::resource('supplier', SupplierController::class)
    ->except(['show']);
    
Route::get('/dashboard', function () {

    return view('admin.dashboard', [
        'totalPengguna' => \App\Models\User::count(),
        'totalKategori' => \App\Models\Kategori::count(),
        'totalProduk' => \App\Models\Produk::count(),
        'totalSupplier' => \App\Models\Supplier::count(),
        'totalPenjualan' => \App\Models\Penjualan::count(),
        'totalStok' => \App\Models\Produk::sum('stok'),
    ]);

})->name('dashboard');

});

// Dashboard khusus Kasir
Route::middleware(['auth', 'kasir'])->prefix('kasir')->name('kasir.')->group(function () {

    
Route::get('/dashboard', function () {

    $user = auth()->user();

    $totalTransaksi = $user->penjualans()
        ->whereDate('tanggal_transaksi', today())
        ->count();

    $totalPenjualan = $user->penjualans()
        ->whereDate('tanggal_transaksi', today())
        ->sum('total_bayar');

    $totalProduk = \App\Models\Produk::count();

    $stokMenipis = \App\Models\Produk::whereColumn(
        'stok',
        '<=',
        'stok_minimum'
    )->count();

    $transaksiTerbaru = $user->penjualans()
        ->latest('tanggal_transaksi')
        ->take(5)
        ->get();

    return view('kasir.dashboard', compact(
        'totalTransaksi',
        'totalPenjualan',
        'totalProduk',
        'stokMenipis',
        'transaksiTerbaru'
    ));

})->name('dashboard');

});
