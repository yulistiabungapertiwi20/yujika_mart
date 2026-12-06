
@extends('layouts.admin')

@section('title', 'Kategori Barang')
@section('page-title', 'Kategori Barang')

@section('content')

<div class="welcome">
    <h2>Kategori Barang</h2>
    <p>Kelola pengelompokan barang YUJIKA MART.</p>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div class="panel">

    <div class="toolbar">

        <form action="{{ route('admin.kategori.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="keyword"
                placeholder="Cari nama kategori..."
                value="{{ $keyword }}"
            >

            <button type="submit" class="btn-search">Cari</button>

            <a href="{{ route('admin.kategori.index') }}"
               class="btn-reset">Reset</a>
        </form>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn-add">
            + Tambah Kategori
        </a>

    </div>

    <div class="table-wrapper">

        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($kategori as $index => $item)

                    <tr>
                        <td>{{ $kategori->firstItem() + $index }}</td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td class="col-wrap">{{ $item->deskripsi ?: '-' }}</td>

                        <td>{{ $item->created_at->format('d-m-Y') }}</td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.kategori.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                >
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
                        <td colspan="5" class="empty-table">
                            Belum ada data kategori.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <div class="pagination">
        {{ $kategori->links() }}
    </div>

</div>

@endsection
