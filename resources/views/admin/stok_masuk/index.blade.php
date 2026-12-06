
@extends('layouts.admin')

@section('title', 'Stok Masuk')
@section('page-title', 'Stok Masuk')

@section('content')

<div class="welcome">
    <h2>Stok Masuk</h2>
    <p>Kelola riwayat penerimaan barang YUJIKA MART.</p>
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

        <form action="{{ route('admin.stok-masuk.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="keyword"
                placeholder="Cari nomor penerimaan, barang, supplier..."
                value="{{ request('keyword') }}"
            >

            <button type="submit" class="btn-search">Cari</button>

            <a href="{{ route('admin.stok-masuk.index') }}"
               class="btn-reset">
                Reset
            </a>

        </form>

        <a href="{{ route('admin.stok-masuk.create') }}"
           class="btn-add">
            + Tambah Stok Masuk
        </a>

    </div>

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Penerimaan</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Supplier</th>
                    <th>Jumlah</th>
                    <th>Harga Beli</th>
                    <th>Petugas</th>
                </tr>
            </thead>

            <tbody>

                @forelse($stokMasuks as $stok)

                    <tr>
                        <td>
                            {{ $loop->iteration + ($stokMasuks->currentPage() - 1) * $stokMasuks->perPage() }}
                        </td>

                        <td>{{ $stok->nomor_penerimaan }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($stok->tanggal_masuk)->format('d-m-Y') }}
                        </td>

                        <td>{{ $stok->produk->nama_produk ?? '-' }}</td>

                        <td>{{ $stok->supplier->nama_supplier ?? '-' }}</td>

                        <td>{{ number_format($stok->jumlah, 0, ',', '.') }}</td>

                        <td>
                            Rp{{ number_format($stok->harga_beli, 0, ',', '.') }}
                        </td>

                        <td>{{ $stok->user->name ?? '-' }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty-table">
                            Belum ada transaksi stok masuk.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $stokMasuks->links() }}
    </div>

</div>

@endsection
