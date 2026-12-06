
@extends('layouts.admin')

@section('title', 'Stok Keluar')
@section('page-title', 'Stok Keluar')

@section('content')

<div class="welcome">
    <h2>Stok Keluar</h2>
    <p>Kelola riwayat pengeluaran barang YUJIKA MART.</p>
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

        <form action="{{ route('admin.stok-keluar.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="keyword"
                placeholder="Cari nomor, nama barang, atau alasan..."
                value="{{ request('keyword') }}"
            >

            <button type="submit" class="btn-search">Cari</button>

            <a href="{{ route('admin.stok-keluar.index') }}"
               class="btn-reset">
                Reset
            </a>

        </form>

        <a href="{{ route('admin.stok-keluar.create') }}"
           class="btn-add">
            + Tambah Stok Keluar
        </a>

    </div>

    <div class="table-wrapper">

        <table class="data-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Pengeluaran</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Alasan</th>
                    <th>Petugas</th>
                </tr>
            </thead>

            <tbody>

                @forelse($stokKeluars as $stok)

                    <tr>
                        <td>
                            {{ $loop->iteration + ($stokKeluars->currentPage() - 1) * $stokKeluars->perPage() }}
                        </td>

                        <td>{{ $stok->nomor_pengeluaran }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($stok->tanggal_keluar)->format('d-m-Y') }}
                        </td>

                        <td>{{ $stok->produk->nama_produk ?? '-' }}</td>

                        <td>
                            {{ number_format($stok->jumlah, 0, ',', '.') }}
                        </td>

                        <td>{{ $stok->alasan }}</td>

                        <td>{{ $stok->user->name ?? '-' }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-table">
                            Belum ada transaksi stok keluar.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $stokKeluars->links() }}
    </div>

</div>

@endsection
