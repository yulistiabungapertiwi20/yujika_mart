
@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')

@section('content')

<div class="welcome">
    <h2>Edit Kategori Barang</h2>
    <p>Perbarui informasi kategori barang.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.kategori.update', $kategori->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group-admin">
            <label for="nama_kategori">Nama Kategori</label>

            <input
                type="text"
                id="nama_kategori"
                name="nama_kategori"
                value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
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
            >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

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
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection
