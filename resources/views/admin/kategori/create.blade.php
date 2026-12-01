
@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="welcome">
    <h2>Tambah Kategori Barang</h2>
    <p>Masukkan informasi kategori barang baru.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf

        <div class="form-group-admin">
            <label for="nama_kategori">Nama Kategori</label>

            <input
                type="text"
                id="nama_kategori"
                name="nama_kategori"
                value="{{ old('nama_kategori') }}"
                placeholder="Contoh: Makanan"
                required
            >

            @error('nama_kategori')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="deskripsi">Deskripsi</label>

            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="4"
                placeholder="Masukkan deskripsi kategori..."
            >{{ old('deskripsi') }}</textarea>

            @error('deskripsi')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">

            <a href="{{ route('admin.kategori.index') }}"
               class="btn-cancel">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Simpan Kategori
            </button>

        </div>

    </form>

</div>

@endsection
