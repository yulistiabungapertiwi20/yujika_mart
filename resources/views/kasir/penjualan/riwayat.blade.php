
@extends('layouts.kasir')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')

<div class="kasir-history-page">

    <div class="kasir-history-hero">
        <div>
            <span>YUJIKA MART POINT OF SALE</span>
            <h2>Riwayat Transaksi</h2>
            <p>Kelola dan lihat kembali bukti transaksi penjualan yang telah dilakukan.</p>
        </div>
        <div class="kasir-history-hero-icon">📋</div>
    </div>

    <div class="kasir-history-panel">

        <div class="kasir-history-panel-heading">
            <div>
                <h3>Daftar Penjualan</h3>
                <p>Riwayat transaksi penjualan YUJIKA MART.</p>
            </div>

            <a href="{{ route('kasir.penjualan.create') }}" class="kasir-history-new-btn">
                + Transaksi Baru
            </a>
        </div>

        <div class="kasir-history-table-info">
            Menampilkan
            <strong>{{ $penjualans->count() }}</strong>
            transaksi pada halaman ini
        </div>

        <div class="kasir-table-wrapper">
            <table class="kasir-table kasir-history-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Diskon</th>
                        <th>Total Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penjualans as $index => $penjualan)
                        <tr>
                            <td>{{ $penjualans->firstItem() + $index }}</td>

                            <td>
                                <span class="kasir-history-code">
                                    {{ $penjualan->nomor_transaksi }}
                                </span>
                            </td>

                            <td>
                                <div class="kasir-history-date">
                                    {{ $penjualan->tanggal_transaksi->format('d-m-Y') }}
                                    <small>
                                        {{ $penjualan->tanggal_transaksi->format('H:i') }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}
                            </td>

                            <td class="kasir-history-discount">
                                Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}
                            </td>

                            <td class="kasir-history-total">
                                Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('kasir.penjualan.struk', $penjualan->id) }}"
                                    class="kasir-history-detail-btn">
                                    Lihat Struk
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="kasir-history-empty">
                                    <span>🧾</span>
                                    <strong>Belum Ada Riwayat Transaksi</strong>
                                    <p>Transaksi penjualan yang sudah dilakukan akan muncul di sini.</p>
                                    <a href="{{ route('kasir.penjualan.create') }}">
                                        Mulai Transaksi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($penjualans->hasPages())
            <div class="kasir-history-pagination">
                {{ $penjualans->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
