<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class LaporanStokController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with(['kategori', 'supplier']);

        // Pencarian berdasarkan kode atau nama produk
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_produk', 'like', "%{$cari}%")
                  ->orWhere('nama_produk', 'like', "%{$cari}%");
            });
        }

        // Filter produk dengan stok minimum
        if ($request->filter === 'stok_minimum') {
            $query->whereColumn('stok', '<=', 'stok_minimum');
        }

        // Salin query untuk menghitung ringkasan
        $produkRingkasan = (clone $query)->get();

        $totalJenisProduk = $produkRingkasan->count();

        $totalStok = $produkRingkasan->sum('stok');

        $totalNilaiPersediaan = $produkRingkasan->sum(function ($produk) {
            return $produk->stok * $produk->harga_beli;
        });

        $totalStokMinimum = $produkRingkasan->filter(function ($produk) {
            return $produk->stok <= $produk->stok_minimum;
        })->count();

        $produks = $query->latest()->paginate(5)->withQueryString();

        return view('admin.laporan-stok.index', compact(
            'produks',
            'totalJenisProduk',
            'totalStok',
            'totalNilaiPersediaan',
            'totalStokMinimum'
        ));
    }


public function cetak(Request $request)
{
    $query = Produk::with(['kategori', 'supplier']);

    if ($request->filled('cari')) {
        $cari = $request->cari;

        $query->where(function ($q) use ($cari) {
            $q->where('kode_produk', 'like', "%{$cari}%")
              ->orWhere('nama_produk', 'like', "%{$cari}%");
        });
    }

    if ($request->filter === 'stok_minimum') {
        $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    $produks = $query->orderBy('nama_produk')->get();

    $totalJenisProduk = $produks->count();

    $totalStok = $produks->sum('stok');

    $totalNilaiPersediaan = $produks->sum(function ($produk) {
        return $produk->stok * $produk->harga_beli;
    });

    $totalStokMinimum = $produks->filter(function ($produk) {
        return $produk->stok <= $produk->stok_minimum;
    })->count();

    return view('admin.laporan-stok.cetak', compact(
        'produks',
        'totalJenisProduk',
        'totalStok',
        'totalNilaiPersediaan',
        'totalStokMinimum'
    ));
}

}
