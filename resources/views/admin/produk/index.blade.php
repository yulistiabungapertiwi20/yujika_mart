
@extends('layouts.admin')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')

<div class="welcome">
    <h2>Data Barang</h2>
    <p>Kelola seluruh barang yang tersedia di YUJIKA MART.</p>
</div>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div class="panel">

    <div class="toolbar">
        <form action="{{ route('admin.produk.index') }}" method="GET" class="search-form">
            <input type="text" name="keyword"
                   placeholder="Cari kode, nama, atau kategori..."
                   value="{{ $keyword }}">
            <button type="submit" class="btn-search">Cari</button>
            <a href="{{ route('admin.produk.index') }}" class="btn-reset">Reset</a>
        </form>

        <a href="{{ route('admin.produk.create') }}" class="btn-add">
            + Tambah Barang
        </a>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Foto</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($produk as $index => $item)
                    <tr>
                        <td>{{ $produk->firstItem() + $index }}</td>
                        <td>
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}"
                                     alt="Foto {{ $item->nama_produk }}"
                                     class="produk-thumbnail">
                            @else
                                <span class="no-photo">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>{{ $item->kode_produk }}</td>
                        <td>{{ $item->nama_produk }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                        <td>
                            @if ($item->stok <= $item->stok_minimum)
                                <span class="stock-low">{{ $item->stok }}</span>
                            @else
                                <span class="stock-normal">{{ $item->stok }}</span>
                            @endif
                        </td>
                        <td>{{ $item->satuan }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.produk.edit', $item->id) }}"
                                   class="btn-edit">Edit</a>

                                <form action="{{ route('admin.produk.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="empty-table">
                            Belum ada data barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $produk->links() }}
    </div>

</div>

@endsection
