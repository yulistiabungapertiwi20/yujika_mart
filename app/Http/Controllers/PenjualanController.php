<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PenjualanController extends Controller
{
    // Menampilkan halaman kasir / POS
    public function create()
    {
        $produks = Produk::where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('kasir.penjualan.create', compact('produks'));
    }

    // Menyimpan transaksi penjualan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|array|min:1',
            'produk_id.*' => 'required|exists:produks,id',

            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',

            'diskon' => 'nullable|numeric|min:0',
            'jumlah_bayar' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($validated) {

                $totalHarga = 0;
                $detailTransaksi = [];

                foreach ($validated['produk_id'] as $index => $produkId) {

                    $produk = Produk::where('id', $produkId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $jumlah = (int) $validated['jumlah'][$index];

                    if ($produk->stok < $jumlah) {
                        throw new \Exception(
                            'Stok ' . $produk->nama_produk .
                            ' tidak mencukupi. Stok tersedia: ' . $produk->stok
                        );
                    }

                    $subtotal = $produk->harga_jual * $jumlah;

                    $totalHarga += $subtotal;

                    $detailTransaksi[] = [
                        'produk_id' => $produk->id,
                        'jumlah' => $jumlah,
                        'harga_jual' => $produk->harga_jual,
                        'subtotal' => $subtotal,
                    ];
                }

                $diskon = $validated['diskon'] ?? 0;
                $totalBayar = $totalHarga - $diskon;

                if ($totalBayar < 0) {
                    throw new \Exception(
                        'Diskon tidak boleh melebihi total harga.'
                    );
                }

                $jumlahBayar = $validated['jumlah_bayar'];

                if ($jumlahBayar < $totalBayar) {
                    throw new \Exception(
                        'Uang pembayaran masih kurang.'
                    );
                }

                $penjualan = Penjualan::create([
                    'user_id' => auth()->id(),
                    'nomor_transaksi' => 'TRX-' .
                        now()->format('YmdHis') . '-' .
                        Str::upper(Str::random(5)),
                    'tanggal_transaksi' => now(),
                    'total_harga' => $totalHarga,
                    'diskon' => $diskon,
                    'total_bayar' => $totalBayar,
                    'jumlah_bayar' => $jumlahBayar,
                    'kembalian' => $jumlahBayar - $totalBayar,
                ]);

                foreach ($detailTransaksi as $detail) {

                    DetailPenjualan::create([
                        'penjualan_id' => $penjualan->id,
                        'produk_id' => $detail['produk_id'],
                        'jumlah' => $detail['jumlah'],
                        'harga_jual' => $detail['harga_jual'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    Produk::where('id', $detail['produk_id'])
                        ->decrement('stok', $detail['jumlah']);
                }

                session()->flash('penjualan_berhasil', $penjualan->id);
            });

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('kasir.penjualan.struk', [
            'penjualan' => session('penjualan_berhasil')
        ]);
    }

    // Menampilkan struk transaksi
    public function struk(Penjualan $penjualan)
    {
        $penjualan->load(['user', 'detailPenjualans.produk']);

        return view('kasir.penjualan.struk', compact('penjualan'));
    }

    // Menampilkan riwayat transaksi kasir
    public function riwayat()
    {
        $penjualans = Penjualan::with('user')
            ->where('user_id', auth()->id())
            ->latest('tanggal_transaksi')
            ->paginate(10);

        return view('kasir.penjualan.riwayat', compact('penjualans'));
    }
}
