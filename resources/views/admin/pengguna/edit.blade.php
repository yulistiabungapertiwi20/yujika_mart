
@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')

<div class="welcome">
    <h2>Edit Pengguna</h2>
    <p>Perbarui informasi akun pengguna YUJIKA MART.</p>
</div>

<div class="form-panel">

    <form action="{{ route('admin.pengguna.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group-admin">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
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
                value="{{ old('email', $user->email) }}"
                required
            >
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="password">Password Baru</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Kosongkan jika tidak ingin mengganti password"
            >
            <small class="field-help">
                Isi hanya jika ingin mengganti password. Minimal 8 karakter.
            </small>
            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="role">Hak Akses</label>
            <select id="role" name="role" required
                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="kasir" {{ old('role', $user->role) == 'kasir' ? 'selected' : '' }}>
                    Kasir
                </option>
            </select>

            @if ($user->id === auth()->id())
                <small class="field-help">
                    Role akun yang sedang digunakan tidak dapat diubah.
                </small>
                <input type="hidden" name="role" value="{{ $user->role }}">
            @endif

            @error('role')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group-admin">
            <label for="is_active">Status Akun</label>
            <select id="is_active" name="is_active" required
                {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                <option value="1" {{ (string) old('is_active', (int) $user->is_active) === '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ (string) old('is_active', (int) $user->is_active) === '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>

            @if ($user->id === auth()->id())
                <small class="field-help">
                    Kamu tidak dapat menonaktifkan akun sendiri.
                </small>
                <input type="hidden" name="is_active" value="1">
            @endif

            @error('is_active')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.pengguna.index') }}" class="btn-cancel">
                Kembali
            </a>

            <button type="submit" class="btn-save">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
