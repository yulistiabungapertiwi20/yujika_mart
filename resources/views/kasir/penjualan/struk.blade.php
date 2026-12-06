
@extends('layouts.kasir')

@section('title', 'Struk Penjualan')
@section('page-title', 'Struk Penjualan')

@section('content')

<div class="kasir-receipt-page">

    <div class="kasir-receipt-page-heading">
        <div>
            <span>YUJIKA MART POINT OF SALE</span>
            <h2>Bukti Transaksi Penjualan</h2>
            <p>Periksa rincian transaksi sebelum mencetak struk.</p>
        </div>
    </div>

    <div class="kasir-receipt-card">

        <div class="kasir-receipt-header">
            <div class="kasir-receipt-logo">🛍️</div>
            <h2>YUJIKA MART</h2>
            <p>BUKTI PEMBAYARAN</p>
            <span>Terima kasih telah berbelanja</span>
        </div>

        <div class="kasir-receipt-divider"></div>

        <div class="kasir-receipt-info">
            <div>
                <span>Nomor Transaksi</span>
                <strong>{{ $penjualan->nomor_transaksi }}</strong>
            </div>

            <div>
                <span>Tanggal Transaksi</span>
                <strong>{{ $penjualan->tanggal_transaksi->format('d-m-Y H:i') }}</strong>
            </div>

            <div>
                <span>Kasir</span>
                <strong>{{ $penjualan->user->name ?? '-' }}</strong>
            </div>
        </div>

        <div class="kasir-receipt-divider"></div>

        <div class="kasir-receipt-items">
            <h3>Rincian Barang</h3>

            <div class="kasir-table-wrapper">
                <table class="kasir-table kasir-receipt-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($penjualan->detailPenjualans as $detail)
                            <tr>
                                <td>{{ $detail->produk->nama_produk ?? '-' }}</td>
                                <td>{{ number_format($detail->jumlah, 0, ',', '.') }}</td>
                                <td>
                                    Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}
                                </td>
                                <td>
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="kasir-receipt-divider"></div>

        <div class="kasir-receipt-payment">
            <h3>Rincian Pembayaran</h3>

            <div class="kasir-receipt-payment-row">
                <span>Total Harga</span>
                <strong>Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</strong>
            </div>

            <div class="kasir-receipt-payment-row">
                <span>Diskon</span>
                <strong>Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</strong>
            </div>

            <div class="kasir-receipt-grand-total">
                <span>Total Pembayaran</span>
                <strong>Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</strong>
            </div>

            <div class="kasir-receipt-payment-row">
                <span>Uang Dibayar</span>
                <strong>Rp {{ number_format($penjualan->jumlah_bayar, 0, ',', '.') }}</strong>
            </div>

            <div class="kasir-receipt-payment-row">
                <span>Kembalian</span>
                <strong>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="kasir-receipt-footer">
            <strong>TERIMA KASIH</strong>
            <p>Telah berbelanja di YUJIKA MART.</p>
            <p>Selamat berbelanja kembali!</p>
        </div>

    </div>

    <div class="kasir-receipt-actions">
        <button type="button" onclick="window.print()" class="kasir-receipt-print-btn">
            🖨️ Cetak Struk
        </button>

        <a href="{{ route('kasir.penjualan.create') }}" class="kasir-receipt-new-btn">
            + Transaksi Baru
        </a>

        <a href="{{ route('kasir.penjualan.riwayat') }}" class="kasir-receipt-back-btn">
            Kembali ke Riwayat
        </a>
    </div>

</div>

@endsection
