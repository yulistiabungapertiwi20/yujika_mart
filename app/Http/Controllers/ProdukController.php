<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $produk = Produk::with(['kategori', 'supplier'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('kode_produk', 'like', "%{$keyword}%")
                      ->orWhere('nama_produk', 'like', "%{$keyword}%")
                      ->orWhereHas('kategori', function ($kategori) use ($keyword) {
                          $kategori->where('nama_kategori', 'like', "%{$keyword}%");
                      });
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('admin.produk.index', compact('produk', 'keyword'));
    }

    // Form tambah produk
    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $supplier = Supplier::orderBy('nama_supplier')->get();

        return view('admin.produk.create', compact('kategori', 'supplier'));
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'kode_produk' => ['required', 'string', 'max:50', 'unique:produks,kode_produk'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'supplier_id.exists' => 'Supplier tidak ditemukan.',
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Setiap produk baru dimulai dengan stok 0
        $validated['stok'] = 0;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        Produk::create($validated);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan. Silakan catat stok awal melalui menu Stok Masuk.');
    }

    // Form edit produk
    public function edit(Produk $produk)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $supplier = Supplier::orderBy('nama_supplier')->get();

        return view('admin.produk.edit', compact(
            'produk',
            'kategori',
            'supplier'
        ));
    }

    // Perbarui produk
    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'kode_produk' => [
                'required',
                'string',
                'max:50',
                Rule::unique('produks', 'kode_produk')->ignore($produk->id),
            ],
            'nama_produk' => ['required', 'string', 'max:150'],
            'satuan' => ['required', 'string', 'max:30'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }

            $validated['foto'] = $request->file('foto')->store('produk', 'public');
        }

        // Stok tidak ikut diperbarui.
        // Nilai stok lama tetap dipertahankan.
        $produk->update($validated);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Hapus produk
    public function destroy(Produk $produk)
    {
        if ($produk->detailPenjualans()->exists()) {
            return redirect()->route('admin.produk.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah tercatat dalam transaksi penjualan.');
        }

        if ($produk->stokMasuks()->exists() || $produk->stokKeluars()->exists()) {
            return redirect()->route('admin.produk.index')
                ->with('error', 'Produk tidak dapat dihapus karena memiliki riwayat pergerakan stok.');
        }

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}