<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\LaporanPenjualanController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\LaporanPembelianController;

// HALAMAN UTAMA WEBSITE PUBLIK YUJIKA MART
Route::get('/', function () {

    $kategoris = Kategori::orderBy('nama_kategori')->get();

    $produks = Produk::with('kategori')
        ->orderBy('nama_produk')
        ->take(8)
        ->get();

    return view('public.home', compact(
        'kategoris',
        'produks'
    ));

})->name('beranda');

// KATALOG SELURUH PRODUK
Route::get('/produk', function (Request $request) {

    $query = Produk::with('kategori');

    // PENCARIAN PRODUK
    if ($request->filled('cari')) {
        $cari = $request->cari;

        $query->where(function ($q) use ($cari) {
            $q->where('nama_produk', 'like', "%{$cari}%")
              ->orWhere('kode_produk', 'like', "%{$cari}%");
        });
    }

    // FILTER KATEGORI
    if ($request->filled('kategori')) {
        $query->where('kategori_id', $request->kategori);
    }

    $produks = $query->orderBy('nama_produk')
        ->paginate(12)
        ->withQueryString();

    $kategoris = Kategori::orderBy('nama_kategori')->get();

    return view('public.produk.index', compact(
        'produks',
        'kategoris'
    ));

})->name('produk.index');

// DETAIL PRODUK
Route::get('/produk/{id}', function ($id) {

    $produk = Produk::with('kategori')->findOrFail($id);

    return view('public.produk.detail', compact('produk'));

})->name('produk.detail');

// TENTANG KAMI
Route::get('/tentang', function () {

    return view('public.tentang');

})->name('tentang');

// KONTAK
Route::get('/kontak', function () {

    return view('public.kontak');

})->name('kontak');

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

    Route::resource('stok-masuk', StokMasukController::class)
        ->only(['index', 'create', 'store']);

    Route::resource('stok-keluar', StokKeluarController::class)
        ->only(['index', 'create', 'store']);

    // Laporan Penjualan
    Route::get('/laporan-penjualan', [LaporanPenjualanController::class, 'index'])
        ->name('laporan-penjualan.index');

    // Cetak Laporan Penjualan
    Route::get('/laporan-penjualan/cetak', [LaporanPenjualanController::class, 'cetak'])
        ->name('laporan-penjualan.cetak');

    // Laporan Pembelian
    Route::get('/laporan-pembelian', [LaporanPembelianController::class, 'index'])
        ->name('laporan-pembelian.index');

    // Cetak Laporan Pembelian
    Route::get('/laporan-pembelian/cetak', [LaporanPembelianController::class, 'cetak'])
        ->name('laporan-pembelian.cetak');

    Route::get('/laporan-stok', [LaporanStokController::class, 'index'])
        ->name('laporan-stok.index');

    Route::get('/laporan-stok/cetak', [LaporanStokController::class, 'cetak'])
        ->name('laporan-stok.cetak');

    Route::get('/dashboard', function () {

        // RINGKASAN DATA MASTER
        $totalPengguna = \App\Models\User::count();
        $totalKategori = \App\Models\Kategori::count();
        $totalProduk = \App\Models\Produk::count();
        $totalSupplier = \App\Models\Supplier::count();
        $totalPenjualan = \App\Models\Penjualan::count();
        $totalStok = \App\Models\Produk::sum('stok');

        // STOK MINIMUM
        $stokMenipis = \App\Models\Produk::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->count();

        // PENJUALAN HARI INI
        $transaksiHariIni = \App\Models\Penjualan::whereDate(
            'tanggal_transaksi',
            today()
        )->count();

        $pendapatanHariIni = \App\Models\Penjualan::whereDate(
            'tanggal_transaksi',
            today()
        )->sum('total_bayar');

        // 5 TRANSAKSI TERBARU
        $transaksiTerbaru = \App\Models\Penjualan::with('user')
            ->latest('tanggal_transaksi')
            ->take(5)
            ->get();

        // DATA GRAFIK PENJUALAN 7 HARI TERAKHIR
        $grafikPenjualan = collect(range(6, 0))->map(function ($hari) {

            $tanggal = now()->subDays($hari);

            return [
                'tanggal' => $tanggal->format('d/m'),
                'total' => \App\Models\Penjualan::whereDate(
                    'tanggal_transaksi',
                    $tanggal->toDateString()
                )->sum('total_bayar'),
            ];

        });

        // Nilai tertinggi untuk menentukan tinggi batang grafik
        $maksimalGrafik = max(
            $grafikPenjualan->max('total'),
            1
        );

        // 5 PRODUK DENGAN STOK MENIPIS
        $produkStokMenipis = \App\Models\Produk::with('kategori')
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPengguna',
            'totalKategori',
            'totalProduk',
            'totalSupplier',
            'totalPenjualan',
            'totalStok',
            'stokMenipis',
            'transaksiHariIni',
            'pendapatanHariIni',
            'transaksiTerbaru',
            'grafikPenjualan',
            'maksimalGrafik',
            'produkStokMenipis'
        ));

    })->name('dashboard');
});

// Dashboard khusus Kasir
Route::middleware(['auth', 'kasir'])->prefix('kasir')->name('kasir.')->group(function () {

    // PENJUALAN / POS
    Route::get('/penjualan', [PenjualanController::class, 'create'])
        ->name('penjualan.create');

    Route::post('/penjualan', [PenjualanController::class, 'store'])
        ->name('penjualan.store');

    Route::get('/penjualan/{penjualan}/struk', [PenjualanController::class, 'struk'])
        ->name('penjualan.struk');

    Route::get('/riwayat-transaksi', [PenjualanController::class, 'riwayat'])
        ->name('penjualan.riwayat');

    // STOK BARANG UNTUK KASIR
    Route::get('/stok-barang', function (Request $request) {

        $query = \App\Models\Produk::with('kategori');

        // PENCARIAN PRODUK
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_produk', 'like', "%{$cari}%")
                  ->orWhere('nama_produk', 'like', "%{$cari}%");
            });
        }

        $produks = $query->orderBy('nama_produk')
            ->paginate(5)
            ->withQueryString();

        return view('kasir.stok.index', compact('produks'));

    })->name('stok.index');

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