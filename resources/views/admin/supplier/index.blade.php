@extends('layouts.admin')

@section('title', 'Data Supplier')
@section('page-title', 'Data Supplier')

@section('content')

<div class="welcome">
    <h2>Data Supplier</h2>
    <p>Kelola data pemasok barang YUJIKA MART.</p>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
@endif

<div class="panel">

    <div class="toolbar">
        <form action="{{ route('admin.supplier.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="keyword"
                placeholder="Cari nama supplier, telepon, email..."
                value="{{ request('keyword') }}"
            >

            <button type="submit" class="btn-search">Cari</button>

            <a href="{{ route('admin.supplier.index') }}" class="btn-reset">
                Reset
            </a>
        </form>

        <a href="{{ route('admin.supplier.create') }}" class="btn-add">
            + Tambah Supplier
        </a>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Supplier</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($suppliers as $supplier)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($suppliers->currentPage() - 1) * $suppliers->perPage() }}
                        </td>
                        <td>{{ $supplier->nama_supplier }}</td>
                        <td>{{ $supplier->no_telepon ?? '-' }}</td>
                        <td>{{ $supplier->email ?? '-' }}</td>
                        <td>{{ $supplier->alamat ?? '-' }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.supplier.edit', $supplier->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('admin.supplier.destroy', $supplier->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-table">
                            Belum ada data supplier.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $suppliers->links() }}
    </div>

</div>

@endsection