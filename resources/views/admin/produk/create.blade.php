
@extends('layouts.admin')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang')

@section('content')

<div class="welcome">
    <h2>Tambah Barang</h2>
    <p>Masukkan informasi barang baru ke dalam sistem.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.produk.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="form-group-admin">
            <label>Kode Barang</label>
            <input type="text" name="kode_produk"
                   value="{{ old('kode_produk') }}"
                   placeholder="Contoh: BRG001" required>
            @error('kode_produk') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Nama Barang</label>
            <input type="text" name="nama_produk"
                   value="{{ old('nama_produk') }}"
                   placeholder="Masukkan nama barang" required>
            @error('nama_produk') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Kategori</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Supplier</label>
            <select name="supplier_id">
                <option value="">-- Pilih Supplier (Opsional) --</option>
                @foreach ($supplier as $item)
                    <option value="{{ $item->id }}"
                        {{ old('supplier_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_supplier }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Satuan</label>
            <input type="text" name="satuan"
                   value="{{ old('satuan') }}"
                   placeholder="Contoh: pcs, botol, kg, dus" required>
            @error('satuan') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Harga Beli (Rp)</label>
            <input type="number" name="harga_beli" min="0" step="0.01"
                   value="{{ old('harga_beli') }}" required>
            @error('harga_beli') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Harga Jual (Rp)</label>
            <input type="number" name="harga_jual" min="0" step="0.01"
                   value="{{ old('harga_jual') }}" required>
            @error('harga_jual') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Stok Awal</label>
            <input type="number" name="stok" min="0"
                   value="{{ old('stok', 0) }}" required>
            @error('stok') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Stok Minimum</label>
            <input type="number" name="stok_minimum" min="0"
                   value="{{ old('stok_minimum', 5) }}" required>
            @error('stok_minimum') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group-admin">
            <label>Foto Barang</label>
            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
            <small class="field-help">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
            @error('foto') <small class="field-error">{{ $message }}</small> @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.produk.index') }}" class="btn-cancel">Kembali</a>
            <button type="submit" class="btn-save">Simpan Barang</button>
        </div>

    </form>

</div>

@endsection
