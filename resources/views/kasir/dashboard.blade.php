
@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')
@section('page-title', 'Dashboard')

@section('content')

<div class="kasir-dashboard">

    {{-- HEADER DASHBOARD --}}
    <div class="kasir-dashboard-hero">

        <div class="kasir-hero-content">
            <span class="kasir-hero-label">YUJIKA MART POINT OF SALE</span>

            <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>

            <p>
                Semoga aktivitas penjualan hari ini berjalan lancar.
                Berikut ringkasan aktivitas kasir kamu.
            </p>

            <div class="kasir-hero-date">
                <span>📅</span>
                {{ now()->format('d-m-Y') }}
            </div>
        </div>

        <div class="kasir-hero-icon">
            🛍️
        </div>

    </div>

    {{-- JUDUL RINGKASAN --}}
    <div class="kasir-section-heading">
        <div>
            <h3>Ringkasan Aktivitas</h3>
            <p>Informasi aktivitas penjualan dan ketersediaan produk.</p>
        </div>

        <span class="kasir-today-badge">
            ● Aktivitas Hari Ini
        </span>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="kasir-stats">

        <div class="kasir-card kasir-card-transaction">
            <div class="kasir-card-top">
                <div class="kasir-card-icon">🧾</div>
                <span class="kasir-card-tag">TRANSAKSI</span>
            </div>

            <p>Transaksi Hari Ini</p>

            <h2>{{ number_format($totalTransaksi, 0, ',', '.') }}</h2>

            <small>Jumlah transaksi yang kamu lakukan hari ini</small>
        </div>

        <div class="kasir-card kasir-card-sales">
            <div class="kasir-card-top">
                <div class="kasir-card-icon">💰</div>
                <span class="kasir-card-tag">PENJUALAN</span>
            </div>

            <p>Penjualan Hari Ini</p>

            <h2>
                Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
            </h2>

            <small>Total nilai penjualan hari ini</small>
        </div>

        <div class="kasir-card kasir-card-product">
            <div class="kasir-card-top">
                <div class="kasir-card-icon">📦</div>
                <span class="kasir-card-tag">PRODUK</span>
            </div>

            <p>Total Produk</p>

            <h2>{{ number_format($totalProduk, 0, ',', '.') }}</h2>

            <small>Produk yang terdaftar di sistem</small>
        </div>

        <div class="kasir-card kasir-card-warning">
            <div class="kasir-card-top">
                <div class="kasir-card-icon">⚠️</div>
                <span class="kasir-card-tag">PERSEDIAAN</span>
            </div>

            <p>Produk Stok Menipis</p>

            <h2>{{ number_format($stokMenipis, 0, ',', '.') }}</h2>

            <small>Produk yang mencapai batas stok minimum</small>
        </div>

    </div>

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="kasir-panel kasir-history-panel">

        <div class="kasir-panel-heading">
            <div>
                <h3>Riwayat Penjualan Terbaru</h3>
                <p>Daftar transaksi penjualan yang terakhir kamu lakukan.</p>
            </div>

            <div class="kasir-history-icon">📋</div>
        </div>

        @if ($transaksiTerbaru->isEmpty())

            <div class="kasir-empty">
                <div class="kasir-empty-icon">🧾</div>
                <strong>Belum Ada Transaksi</strong>
                <p>
                    Transaksi penjualan yang kamu lakukan akan
                    ditampilkan di bagian ini.
                </p>
            </div>

        @else

            <div class="kasir-history-info">
                <span>
                    Menampilkan
                    <strong>{{ $transaksiTerbaru->count() }}</strong>
                    transaksi terbaru
                </span>
            </div>

            <div class="kasir-table-wrapper">

                <table class="kasir-table kasir-dashboard-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Transaksi</th>
                            <th>Tanggal dan Waktu</th>
                            <th>Total Penjualan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($transaksiTerbaru as $index => $transaksi)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <span class="kasir-transaction-code">
                                        {{ $transaksi->nomor_transaksi }}
                                    </span>
                                </td>

                                <td>
                                    <div class="kasir-transaction-date">
                                        {{ $transaksi->tanggal_transaksi->format('d-m-Y') }}
                                        <small>
                                            {{ $transaksi->tanggal_transaksi->format('H:i') }}
                                        </small>
                                    </div>
                                </td>

                                <td class="kasir-transaction-total">
                                    Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="kasir-status-success">
                                        Selesai
                                    </span>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>

            </div>

        @endif

    </div>

    {{-- FOOTER --}}
    <div class="kasir-dashboard-footer">
        <span>YUJIKA MART</span>
        <p>Semangat bekerja dan berikan pelayanan terbaik!</p>
    </div>

</div>

@endsection
