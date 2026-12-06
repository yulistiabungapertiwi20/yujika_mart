
@extends('layouts.admin')

@section('title', 'Tambah Stok Masuk')
@section('page-title', 'Tambah Stok Masuk')

@section('content')

<div class="welcome">
    <h2>Tambah Stok Masuk</h2>
    <p>Catat penerimaan barang dari supplier.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.stok-masuk.store') }}" method="POST">

        @csrf

        <div class="form-group-admin">
            <label for="produk_id">Nama Barang</label>

            <select id="produk_id" name="produk_id">
                <option value="">-- Pilih Barang --</option>

                @foreach($produks as $produk)
                    <option value="{{ $produk->id }}"
                        {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                        {{ $produk->kode_produk }} - {{ $produk->nama_produk }}
                        (Stok: {{ $produk->stok }} {{ $produk->satuan }})
                    </option>
                @endforeach

            </select>

            @error('produk_id')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="supplier_id">Supplier</label>

            <select id="supplier_id" name="supplier_id">
                <option value="">-- Pilih Supplier (Opsional) --</option>

                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->nama_supplier }}
                    </option>
                @endforeach

            </select>

            @error('supplier_id')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="jumlah">Jumlah Barang Masuk</label>

            <input
                id="jumlah"
                type="number"
                name="jumlah"
                min="1"
                value="{{ old('jumlah') }}"
                placeholder="Masukkan jumlah barang"
            >

            @error('jumlah')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="harga_beli">Harga Beli per Satuan (Rp)</label>

            <input
                id="harga_beli"
                type="number"
                name="harga_beli"
                min="0"
                step="0.01"
                value="{{ old('harga_beli') }}"
                placeholder="Contoh: 2500"
            >

            @error('harga_beli')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="tanggal_masuk">Tanggal Masuk</label>

            <input
                id="tanggal_masuk"
                type="date"
                name="tanggal_masuk"
                value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
            >

            @error('tanggal_masuk')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="keterangan">Keterangan</label>

            <textarea
                id="keterangan"
                name="keterangan"
                rows="4"
                placeholder="Masukkan keterangan jika diperlukan"
            >{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">

            <a href="{{ route('admin.stok-masuk.index') }}"
               class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Stok Masuk
            </button>

        </div>

    </form>

</div>

@endsection
