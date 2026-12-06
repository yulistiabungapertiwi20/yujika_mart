@extends('layouts.admin')

@section('title', 'Cetak Laporan Pembelian')
@section('page-title', 'Cetak Laporan Pembelian')

@section('content')

<div class="laporan-cetak-actions">
    <a href="{{ route('admin.laporan-pembelian.index') }}"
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
        <p>LAPORAN PEMBELIAN</p>
        <hr>
    </div>

    <div class="laporan-cetak-periode">
        <p>
            <strong>Periode:</strong>
            {{ request('tanggal_mulai')
                ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d-m-Y')
                : 'Semua tanggal' }}
            sampai
            {{ request('tanggal_selesai')
                ? \Carbon\Carbon::parse(request('tanggal_selesai'))->format('d-m-Y')
                : 'Semua tanggal' }}
        </p>
    </div>

    <table class="laporan-cetak-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>No. Penerimaan</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
                <th>Total Pembelian</th>
                <th>Petugas</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($stokMasuks as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal_masuk->format('d-m-Y') }}</td>
                    <td>{{ $item->nomor_penerimaan }}</td>
                    <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                    <td>{{ $item->supplier->nama_supplier ?? '-' }}</td>
                    <td>
                        {{ number_format($item->jumlah, 0, ',', '.') }}
                        {{ $item->produk->satuan ?? '' }}
                    </td>
                    <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->jumlah * $item->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="laporan-cetak-kosong">
                        Tidak ada data pembelian pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <th colspan="5">Total</th>
                <th>{{ number_format($totalBarangMasuk, 0, ',', '.') }}</th>
                <th>-</th>
                <th>Rp {{ number_format($totalNilaiPembelian, 0, ',', '.') }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <div class="laporan-cetak-ringkasan">
        <p>Jumlah Transaksi: <strong>{{ $totalTransaksi }}</strong></p>
        <p>Total Nilai Pembelian:
            <strong>Rp {{ number_format($totalNilaiPembelian, 0, ',', '.') }}</strong>
        </p>
    </div>

    <div class="laporan-cetak-footer">
        <p>YUJIKA MART</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

</div>

@endsection