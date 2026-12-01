
@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna')

@section('content')

<div class="welcome">
    <h2>Tambah Pengguna</h2>
    <p>Masukkan informasi akun pengguna baru YUJIKA MART.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.pengguna.store') }}" method="POST">
        @csrf

        <div class="form-group-admin">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
            @error('name')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="contoh@email.com"
                required
            >
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >
            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="role">Hak Akses</label>
            <select id="role" name="role" required>
                <option value="">-- Pilih Hak Akses --</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>
                    Kasir
                </option>
            </select>
            @error('role')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.pengguna.index') }}" class="btn-cancel">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Simpan Pengguna
            </button>
        </div>

    </form>

</div>

@endsection
