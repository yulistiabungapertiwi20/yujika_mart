<?php

namespace App\Http\Controllers;

use App\Models\StokKeluar;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StokKeluarController extends Controller
{
    // Menampilkan riwayat stok keluar
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $stokKeluars = StokKeluar::with(['produk', 'user'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nomor_pengeluaran', 'like', "%{$keyword}%")
                        ->orWhere('alasan', 'like', "%{$keyword}%")
                        ->orWhereHas('produk', function ($produkQuery) use ($keyword) {
                            $produkQuery->where('nama_produk', 'like', "%{$keyword}%")
                                ->orWhere('kode_produk', 'like', "%{$keyword}%");
                        });
                });
            })
            ->latest('tanggal_keluar')
            ->paginate(10)
            ->withQueryString();

        return view('admin.stok_keluar.index', compact('stokKeluars'));
    }

    // Form tambah stok keluar
    public function create()
    {
        $produks = Produk::orderBy('nama_produk')->get();

        return view('admin.stok_keluar.create', compact('produks'));
    }

    // Simpan transaksi stok keluar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|string|max:150',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $stokTidakCukup = false;

        DB::transaction(function () use ($validated, &$stokTidakCukup) {

            $produk = Produk::where('id', $validated['produk_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa ketersediaan stok
            if ($produk->stok < $validated['jumlah']) {
                $stokTidakCukup = true;
                return;
            }

            $nomorPengeluaran = 'SK-' . now()->format('YmdHis')
                . '-' . Str::upper(Str::random(5));

            StokKeluar::create([
                'produk_id' => $validated['produk_id'],
                'user_id' => auth()->id(),
                'nomor_pengeluaran' => $nomorPengeluaran,
                'jumlah' => $validated['jumlah'],
                'alasan' => $validated['alasan'],
                'tanggal_keluar' => $validated['tanggal_keluar'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Mengurangi stok produk secara otomatis
            $produk->decrement('stok', $validated['jumlah']);
        });

        if ($stokTidakCukup) {
            return back()
                ->withInput()
                ->with('error', 'Stok barang tidak mencukupi. Stok tersedia: ' .
                    Produk::find($validated['produk_id'])->stok);
        }

        return redirect()->route('admin.stok-keluar.index')
            ->with('success', 'Transaksi stok keluar berhasil disimpan dan stok barang telah diperbarui.');
    }
}
