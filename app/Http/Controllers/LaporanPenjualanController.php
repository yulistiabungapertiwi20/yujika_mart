<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
            'cari' => 'nullable|string|max:100',
        ]);

        // Query dasar laporan penjualan
        $query = Penjualan::with('user');

        // Filter tanggal awal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate(
                'tanggal_transaksi',
                '>=',
                $request->tanggal_awal
            );
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_transaksi',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Pencarian nomor transaksi
        if ($request->filled('cari')) {
            $query->where(
                'nomor_transaksi',
                'like',
                '%' . $request->cari . '%'
            );
        }

        // Menghitung ringkasan sesuai filter
        $totalTransaksi = (clone $query)->count();

        $totalPendapatan = (clone $query)->sum('total_bayar');

        // Mengambil data transaksi
        $penjualans = $query
            ->latest('tanggal_transaksi')
            ->paginate(10)
            ->withQueryString();

        return view('admin.laporan-penjualan.index', compact(
            'penjualans',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }


public function cetak(Request $request)
{
    $request->validate([
        'tanggal_awal' => 'nullable|date',
        'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
    ]);

    $query = Penjualan::with('user');

    if ($request->filled('tanggal_awal')) {
        $query->whereDate(
            'tanggal_transaksi',
            '>=',
            $request->tanggal_awal
        );
    }

    if ($request->filled('tanggal_akhir')) {
        $query->whereDate(
            'tanggal_transaksi',
            '<=',
            $request->tanggal_akhir
        );
    }

    $penjualans = $query
        ->latest('tanggal_transaksi')
        ->get();

    $totalTransaksi = $penjualans->count();
    $totalPendapatan = $penjualans->sum('total_bayar');
    $totalHarga = $penjualans->sum('total_harga');
    $totalDiskon = $penjualans->sum('diskon');

    return view('admin.laporan-penjualan.cetak', compact(
        'penjualans',
        'totalTransaksi',
        'totalPendapatan',
        'totalHarga',
        'totalDiskon'
    ));
}

}
