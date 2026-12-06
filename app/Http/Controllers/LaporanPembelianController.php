<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokMasuk;

class LaporanPembelianController extends Controller
{
    // Membuat query dasar laporan pembelian
    private function queryLaporan(Request $request)
    {
        $query = StokMasuk::with(['produk', 'supplier', 'user']);

        // Filter tanggal awal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_masuk',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_masuk',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Pencarian nomor penerimaan, produk, atau supplier
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_penerimaan', 'like', "%{$cari}%")
                    ->orWhereHas('produk', function ($produk) use ($cari) {
                        $produk->where('nama_produk', 'like', "%{$cari}%")
                            ->orWhere('kode_produk', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('supplier', function ($supplier) use ($cari) {
                        $supplier->where('nama_supplier', 'like', "%{$cari}%");
                    });
            });
        }

        return $query;
    }

    // Halaman utama laporan pembelian
    public function index(Request $request)
    {
        $query = $this->queryLaporan($request);

        // Mengambil data sesuai filter untuk ringkasan
        $dataRingkasan = (clone $query)->get();

        $totalTransaksi = $dataRingkasan->count();

        $totalBarangMasuk = $dataRingkasan->sum('jumlah');

        $totalNilaiPembelian = $dataRingkasan->sum(function ($item) {
            return $item->jumlah * $item->harga_beli;
        });

        // Data tabel dengan pagination
        $stokMasuks = $query
            ->latest('tanggal_masuk')
            ->paginate(5)
            ->withQueryString();

        return view('admin.laporan-pembelian.index', compact(
            'stokMasuks',
            'totalTransaksi',
            'totalBarangMasuk',
            'totalNilaiPembelian'
        ));
    }

    // Halaman cetak laporan pembelian
    public function cetak(Request $request)
    {
        $stokMasuks = $this->queryLaporan($request)
            ->latest('tanggal_masuk')
            ->get();

        $totalTransaksi = $stokMasuks->count();

        $totalBarangMasuk = $stokMasuks->sum('jumlah');

        $totalNilaiPembelian = $stokMasuks->sum(function ($item) {
            return $item->jumlah * $item->harga_beli;
        });

        return view('admin.laporan-pembelian.cetak', compact(
            'stokMasuks',
            'totalTransaksi',
            'totalBarangMasuk',
            'totalNilaiPembelian'
        ));
    }
}
