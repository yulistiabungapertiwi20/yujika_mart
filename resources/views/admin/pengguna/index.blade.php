
@extends('layouts.admin')

@section('title', 'Data Pengguna')
@section('page-title', 'Data Pengguna')

@section('content')

<div class="welcome">
    <h2>Data Pengguna</h2>
    <p>Kelola akun Admin dan Kasir YUJIKA MART.</p>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div class="panel">

    <div class="toolbar">
        <form action="{{ route('admin.pengguna.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="keyword"
                placeholder="Cari nama, email, atau role..."
                value="{{ $keyword }}"
            >
            <button type="submit" class="btn-search">Cari</button>
            <a href="{{ route('admin.pengguna.index') }}" class="btn-reset">Reset</a>
        </form>

        <a href="{{ route('admin.pengguna.create') }}" class="btn-add">
            + Tambah Pengguna
        </a>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pengguna as $index => $item)
                    <tr>
                        <td>{{ $pengguna->firstItem() + $index }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            {{ ucfirst($item->role) }}
                        </td>
                        <td>
                            @if ($item->is_active)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.pengguna.edit', $item->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                @if ($item->id !== auth()->id())
                                    <form
                                        action="{{ route('admin.pengguna.destroy', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-table">
                            Belum ada data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $pengguna->links() }}
    </div>

</div>

@endsection
