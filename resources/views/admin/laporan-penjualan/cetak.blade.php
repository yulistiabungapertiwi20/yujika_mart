
@extends('layouts.admin')

@section('title', 'Cetak Laporan Penjualan')
@section('page-title', 'Cetak Laporan Penjualan')

@section('content')

<div class="laporan-cetak-actions">
    <a href="{{ route('admin.laporan-penjualan.index') }}"
       class="btn-reset">
        Kembali
    </a>

    <button type="button"
            class="btn-search"
            onclick="window.print()">
        Cetak Laporan
    </button>
</div>

<div class="laporan-cetak">

    <div class="laporan-cetak-header">
        <h1>YUJIKA MART</h1>
        <p>LAPORAN PENJUALAN</p>
        <hr>
    </div>

    <div class="laporan-cetak-periode">
        <p>
            <strong>Periode:</strong>
            {{ request('tanggal_awal')
                ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y')
                : 'Semua tanggal' }}
            sampai
            {{ request('tanggal_akhir')
                ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y')
                : 'Semua tanggal' }}
        </p>
    </div>

    <table class="laporan-cetak-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Kasir</th>
                <th>Total Harga</th>
                <th>Diskon</th>
                <th>Total Bayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($penjualans as $index => $penjualan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $penjualan->nomor_transaksi }}</td>
                    <td>
                        {{ $penjualan->tanggal_transaksi->format('d-m-Y H:i') }}
                    </td>
                    <td>{{ $penjualan->user->name ?? '-' }}</td>
                    <td>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="laporan-cetak-kosong">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <th colspan="4">Total</th>
                <th>Rp {{ number_format($totalHarga, 0, ',', '.') }}</th>
                <th>Rp {{ number_format($totalDiskon, 0, ',', '.') }}</th>
                <th>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="laporan-cetak-ringkasan">
        <p>Jumlah Transaksi: <strong>{{ $totalTransaksi }}</strong></p>
        <p>Total Pendapatan:
            <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
        </p>
    </div>

    <div class="laporan-cetak-footer">
        <p>YUJIKA MART</p>
        <p>Terima kasih telah berbelanja.</p>
    </div>

</div>

@endsection
