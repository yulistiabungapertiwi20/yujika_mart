
@extends('layouts.admin')

@section('title', 'Tambah Stok Keluar')
@section('page-title', 'Tambah Stok Keluar')

@section('content')

<div class="welcome">
    <h2>Tambah Stok Keluar</h2>
    <p>Catat barang yang keluar dari persediaan toko.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.stok-keluar.store') }}" method="POST">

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
            <label for="jumlah">Jumlah Barang Keluar</label>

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
            <label for="alasan">Alasan Barang Keluar</label>

            <select id="alasan" name="alasan">
                <option value="">-- Pilih Alasan --</option>

                @foreach([
                    'Barang Rusak',
                    'Barang Kedaluwarsa',
                    'Barang Hilang',
                    'Pemakaian Internal',
                    'Barang Retur',
                    'Lainnya'
                ] as $alasan)
                    <option value="{{ $alasan }}"
                        {{ old('alasan') == $alasan ? 'selected' : '' }}>
                        {{ $alasan }}
                    </option>
                @endforeach

            </select>

            @error('alasan')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="tanggal_keluar">Tanggal Keluar</label>

            <input
                id="tanggal_keluar"
                type="date"
                name="tanggal_keluar"
                value="{{ old('tanggal_keluar', date('Y-m-d')) }}"
            >

            @error('tanggal_keluar')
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

            <a href="{{ route('admin.stok-keluar.index') }}"
               class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Stok Keluar
            </button>

        </div>

    </form>

</div>

@endsection
