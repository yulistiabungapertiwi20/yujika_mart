<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // Menampilkan data supplier
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $suppliers = Supplier::when($keyword, function ($query) use ($keyword) {
            $query->where('nama_supplier', 'like', "%{$keyword}%")
                ->orWhere('no_telepon', 'like', "%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%")
                ->orWhere('alamat', 'like', "%{$keyword}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('admin.supplier.index', compact('suppliers'));
    }

    // Form tambah supplier
    public function create()
    {
        return view('admin.supplier.create');
    }

    // Simpan supplier
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:150',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:255',
        ]);

        Supplier::create($validated);

        return redirect()->route('admin.supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    // Form edit supplier
    public function edit(Supplier $supplier)
    {
        return view('admin.supplier.edit', compact('supplier'));
    }

    // Perbarui supplier
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'nama_supplier' => 'required|string|max:150',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email|max:255',
        ]);

        $supplier->update($validated);

        return redirect()->route('admin.supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    // Hapus supplier
    public function destroy(Supplier $supplier)
    {
        if ($supplier->produks()->exists()) {
            return redirect()->route('admin.supplier.index')
                ->with('error', 'Supplier tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        $supplier->delete();

        return redirect()->route('admin.supplier.index')
            ->with('success', 'Data supplier berhasil dihapus.');
    }
}