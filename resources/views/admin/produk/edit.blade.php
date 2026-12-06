
@extends('layouts.admin')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')

<div class="welcome">
    <h2>Edit Barang</h2>
    <p>Perbarui informasi barang YUJIKA MART.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.produk.update', $produk->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group-admin">
            <label>Kode Barang</label>
            <input type="text" name="kode_produk"
                   value="{{ old('kode_produk', $produk->kode_produk) }}" required>
            @error('kode_produk')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label>Nama Barang</label>
            <input type="text" name="nama_produk"
                   value="{{ old('nama_produk', $produk->nama_produk) }}" required>
            @error('nama_produk')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label>Kategori</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kategori_id', $produk->kategori_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label>Supplier</label>
            <select name="supplier_id">
                <option value="">-- Pilih Supplier (Opsional) --</option>
                @foreach ($supplier as $item)
                    <option value="{{ $item->id }}"
                        {{ old('supplier_id', $produk->supplier_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_supplier }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label>Satuan</label>
            <input type="text" name="satuan"
                   value="{{ old('satuan', $produk->satuan) }}" required>
            @error('satuan')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label>Harga Beli (Rp)</label>
            <input type="number" name="harga_beli" min="0" step="0.01"
                   value="{{ old('harga_beli', $produk->harga_beli) }}" required>
            @error('harga_beli')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label>Harga Jual (Rp)</label>
            <input type="number" name="harga_jual" min="0" step="0.01"
                   value="{{ old('harga_jual', $produk->harga_jual) }}" required>
            @error('harga_jual')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- INFORMASI STOK SAAT INI --}}
        <div class="form-group-admin">
            <label>Stok Saat Ini</label>
            <input type="text"
                   value="{{ number_format($produk->stok) }} {{ $produk->satuan }}"
                   disabled>
            <small class="field-help">
                Stok hanya dapat berubah melalui Stok Masuk, Stok Keluar, dan transaksi Penjualan.
            </small>
        </div>

        <div class="form-group-admin">
            <label>Stok Minimum</label>
            <input type="number" name="stok_minimum" min="0"
                   value="{{ old('stok_minimum', $produk->stok_minimum) }}" required>
            @error('stok_minimum')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label>Foto Barang Saat Ini</label>

            @if ($produk->foto)
                <div>
                    <img src="{{ asset('storage/' . $produk->foto) }}"
                         alt="Foto {{ $produk->nama_produk }}"
                         class="produk-preview">
                </div>
            @else
                <small class="field-help">Belum ada foto barang.</small>
            @endif
        </div>

        <div class="form-group-admin">
            <label>Ganti Foto Barang</label>
            <input type="file" name="foto"
                   accept="image/jpeg,image/png,image/webp">

            <small class="field-help">
                Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
            </small>

            @error('foto')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.produk.index') }}" class="btn-cancel">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
