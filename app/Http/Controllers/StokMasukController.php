<?php

namespace App\Http\Controllers;

use App\Models\StokMasuk;
use App\Models\Produk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StokMasukController extends Controller
{
    // Menampilkan riwayat stok masuk
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $stokMasuks = StokMasuk::with(['produk', 'supplier', 'user'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('nomor_penerimaan', 'like', "%{$keyword}%")
                    ->orWhereHas('produk', function ($q) use ($keyword) {
                        $q->where('nama_produk', 'like', "%{$keyword}%")
                          ->orWhere('kode_produk', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('supplier', function ($q) use ($keyword) {
                        $q->where('nama_supplier', 'like', "%{$keyword}%");
                    });
            })
            ->latest('tanggal_masuk')
            ->paginate(5)
            ->withQueryString();

        return view('admin.stok_masuk.index', compact('stokMasuks'));
    }

    // Form tambah stok masuk
    public function create()
    {
        $produks = Produk::orderBy('nama_produk')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('admin.stok_masuk.create', compact('produks', 'suppliers'));
    }

    // Menyimpan transaksi stok masuk
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {

            $produk = Produk::where('id', $validated['produk_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $nomorPenerimaan = 'SM-' . now()->format('YmdHis')
                . '-' . Str::upper(Str::random(5));

            StokMasuk::create([
                'produk_id' => $validated['produk_id'],
                'supplier_id' => $validated['supplier_id'] ?? null,
                'user_id' => auth()->id(),
                'nomor_penerimaan' => $nomorPenerimaan,
                'jumlah' => $validated['jumlah'],
                'harga_beli' => $validated['harga_beli'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Menambah stok dan memperbarui harga beli produk
            $produk->increment('stok', $validated['jumlah']);

            $produk->update([
                'harga_beli' => $validated['harga_beli'],
            ]);
        });

        return redirect()->route('admin.stok-masuk.index')
            ->with('success', 'Transaksi stok masuk berhasil disimpan dan stok barang telah diperbarui.');
    }
}