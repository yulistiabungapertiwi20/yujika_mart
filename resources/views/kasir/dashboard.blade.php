
@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard')

@section('content')

<div class="kasir-welcome">
    <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>

    <p>
        Selamat bekerja. Berikut ringkasan aktivitas penjualan
        YUJIKA MART hari ini.
    </p>
</div>

<div class="kasir-stats">

    <div class="kasir-card">
        <p>Transaksi Hari Ini</p>
        <h2>{{ $totalTransaksi }}</h2>
        <small>Jumlah transaksi yang kamu lakukan</small>
    </div>

    <div class="kasir-card">
        <p>Penjualan Hari Ini</p>
        <h2>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h2>
        <small>Total nilai penjualanmu hari ini</small>
    </div>

    <div class="kasir-card">
        <p>Total Produk</p>
        <h2>{{ $totalProduk }}</h2>
        <small>Produk yang tersedia di sistem</small>
    </div>

    <div class="kasir-card">
        <p>Produk Stok Menipis</p>
        <h2>{{ $stokMenipis }}</h2>
        <small>Produk dengan stok di bawah batas minimum</small>
    </div>

</div>

<div class="kasir-panel">

    <h3>Riwayat Penjualan Terbaru</h3>

    @if ($transaksiTerbaru->isEmpty())

        <div class="kasir-empty">
            Belum ada transaksi penjualan.
        </div>

    @else

        <div class="kasir-table-wrapper">
            <table class="kasir-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total Penjualan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($transaksiTerbaru as $index => $transaksi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $transaksi->nomor_transaksi }}</td>
                            <td>{{ $transaksi->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                            <td>
                                Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

</div>

@endsection
