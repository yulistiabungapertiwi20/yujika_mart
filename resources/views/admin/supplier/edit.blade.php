@extends('layouts.admin')

@section('title', 'Edit Supplier')
@section('page-title', 'Edit Supplier')

@section('content')

<div class="welcome">
    <h2>Edit Supplier</h2>
    <p>Perbarui informasi pemasok YUJIKA MART.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.supplier.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group-admin">
            <label for="nama_supplier">Nama Supplier</label>
            <input
                id="nama_supplier"
                type="text"
                name="nama_supplier"
                value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                placeholder="Masukkan nama supplier"
            >
            @error('nama_supplier')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="no_telepon">Nomor Telepon</label>
            <input
                id="no_telepon"
                type="text"
                name="no_telepon"
                value="{{ old('no_telepon', $supplier->no_telepon) }}"
                placeholder="Masukkan nomor telepon"
            >
            @error('no_telepon')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="email">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $supplier->email) }}"
                placeholder="Masukkan email supplier"
            >
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="alamat">Alamat</label>
            <textarea
                id="alamat"
                name="alamat"
                rows="4"
                placeholder="Masukkan alamat supplier"
            >{{ old('alamat', $supplier->alamat) }}</textarea>
            @error('alamat')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.supplier.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>
    </form>

</div>

@endsection