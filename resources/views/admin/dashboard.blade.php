
@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-page">

    {{-- HEADER DASHBOARD --}}
    <div class="dashboard-hero">
        <div class="dashboard-hero-content">
            <span class="dashboard-greeting">DASHBOARD ADMINISTRATOR</span>
            <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
            <p>
                Pantau aktivitas dan kondisi operasional YUJIKA MART
                melalui ringkasan informasi berikut.
            </p>
        </div>

        <div class="dashboard-hero-icon">🏪</div>
    </div>

    {{-- RINGKASAN DATA UTAMA --}}
    <div class="dashboard-section-heading">
        <div>
            <h3>Ringkasan Toko</h3>
            <p>Informasi keseluruhan data YUJIKA MART</p>
        </div>
    </div>

    <div class="dashboard-stats-grid">

        <div class="dashboard-stat-card">
            <div class="stat-icon icon-user">👥</div>
            <div class="stat-content">
                <span>Total Pengguna</span>
                <h3>{{ $totalPengguna }}</h3>
                <small>Admin dan Kasir</small>
            </div>
        </div>

        <div class="dashboard-stat-card">
            <div class="stat-icon icon-category">📂</div>
            <div class="stat-content">
                <span>Total Kategori</span>
                <h3>{{ $totalKategori }}</h3>
                <small>Kategori barang</small>
            </div>
        </div>

        <div class="dashboard-stat-card">
            <div class="stat-icon icon-product">📦</div>
            <div class="stat-content">
                <span>Total Produk</span>
                <h3>{{ $totalProduk }}</h3>
                <small>Produk terdaftar</small>
            </div>
        </div>

        <div class="dashboard-stat-card">
            <div class="stat-icon icon-supplier">🚚</div>
            <div class="stat-content">
                <span>Total Supplier</span>
                <h3>{{ $totalSupplier }}</h3>
                <small>Pemasok barang</small>
            </div>
        </div>

        <div class="dashboard-stat-card">
            <div class="stat-icon icon-transaction">🧾</div>
            <div class="stat-content">
                <span>Total Transaksi</span>
                <h3>{{ $totalPenjualan }}</h3>
                <small>Seluruh penjualan</small>
            </div>
        </div>

        <div class="dashboard-stat-card">
            <div class="stat-icon icon-stock">🗃️</div>
            <div class="stat-content">
                <span>Total Stok Barang</span>
                <h3>{{ number_format($totalStok) }}</h3>
                <small>Akumulasi stok produk</small>
            </div>
        </div>

    </div>

    {{-- RINGKASAN HARI INI --}}
    <div class="dashboard-section-heading daily-heading">
        <div>
            <h3>Aktivitas Hari Ini</h3>
            <p>Ringkasan penjualan dan kondisi stok hari ini</p>
        </div>
    </div>

    <div class="dashboard-daily-grid">

        <div class="daily-card daily-sales">
            <div class="daily-card-top">
                <span>Transaksi Hari Ini</span>
                <div class="daily-icon">🛒</div>
            </div>
            <h2>{{ $transaksiHariIni }}</h2>
            <p>Jumlah transaksi penjualan</p>
        </div>

        <div class="daily-card daily-income">
            <div class="daily-card-top">
                <span>Pendapatan Hari Ini</span>
                <div class="daily-icon">💰</div>
            </div>
            <h2>Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h2>
            <p>Total penjualan hari ini</p>
        </div>

        <div class="daily-card daily-warning">
            <div class="daily-card-top">
                <span>Produk Stok Menipis</span>
                <div class="daily-icon">⚠️</div>
            </div>
            <h2>{{ $stokMenipis }}</h2>
            <p>Produk mencapai stok minimum</p>
        </div>

    </div>

    {{-- GRAFIK DAN TRANSAKSI --}}
    <div class="dashboard-main-grid">

        {{-- GRAFIK PENJUALAN --}}
        <div class="dashboard-panel chart-panel">

            <div class="dashboard-panel-heading">
                <div>
                    <h3>Grafik Penjualan</h3>
                    <p>Pendapatan selama 7 hari terakhir</p>
                </div>
                <span class="panel-heading-icon">📊</span>
            </div>

            <div class="chart-container">
    @php
        $count = count($grafikPenjualan);
        $svgWidth = 600;
        $svgHeight = 175;
        $padX = 36;
        $padTop = 24;
        $padBottom = 18;
        $plotWidth = max($svgWidth - ($padX * 2), 1);
        $plotHeight = max($svgHeight - $padTop - $padBottom, 1);

        $points = [];
        foreach ($grafikPenjualan as $i => $item) {
            $x = $count > 1
                ? $padX + ($i / ($count - 1)) * $plotWidth
                : $svgWidth / 2;

            $ratio = ($item['total'] > 0 && $maksimalGrafik > 0)
                ? min(max($item['total'] / $maksimalGrafik, 0.04), 1)
                : 0;

            $y = $padTop + ($plotHeight * (1 - $ratio));
            $points[] = [
                'x' => round($x, 2),
                'y' => round($y, 2),
                'total' => $item['total'],
                'tanggal' => $item['tanggal'],
            ];
        }

        $polylineCoords = collect($points)
            ->map(fn($p) => "{$p['x']},{$p['y']}")
            ->implode(' ');

        $areaCoords = count($points) > 0
            ? $polylineCoords . " {$points[count($points) - 1]['x']},{$svgHeight} {$points[0]['x']},{$svgHeight}"
            : '';
    @endphp

    <div class="line-chart-wrapper">
        <svg class="line-chart-svg" viewBox="0 0 {{ $svgWidth }} {{ $svgHeight }}" preserveAspectRatio="none" aria-label="Grafik garis pendapatan 7 hari terakhir">
            <defs>
                <linearGradient id="yujikaAreaGradient" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#318b65" stop-opacity="0.28" />
                    <stop offset="100%" stop-color="#318b65" stop-opacity="0.01" />
                </linearGradient>
            </defs>

            {{-- Garis grid horizontal --}}
            <line x1="{{ $padX }}" y1="{{ $padTop }}" x2="{{ $svgWidth - $padX }}" y2="{{ $padTop }}" class="chart-grid-line" />
            <line x1="{{ $padX }}" y1="{{ $padTop + ($plotHeight / 2) }}" x2="{{ $svgWidth - $padX }}" y2="{{ $padTop + ($plotHeight / 2) }}" class="chart-grid-line" />
            <line x1="{{ $padX }}" y1="{{ $svgHeight - $padBottom }}" x2="{{ $svgWidth - $padX }}" y2="{{ $svgHeight - $padBottom }}" class="chart-grid-line" />

            {{-- Area di bawah garis --}}
            @if ($areaCoords)
                <polygon points="{{ $areaCoords }}" fill="url(#yujikaAreaGradient)" />
                <polyline points="{{ $polylineCoords }}" class="chart-line-path" />
            @endif

            {{-- Titik data --}}
            @foreach ($points as $p)
                <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="4.5" class="chart-point">
                    <title>{{ $p['tanggal'] }}: Rp {{ number_format($p['total'], 0, ',', '.') }}</title>
                </circle>
            @endforeach
        </svg>

        {{-- Label nilai & tanggal sejajar titik --}}
        <div class="line-chart-labels" style="grid-template-columns: repeat({{ max($count, 1) }}, minmax(0, 1fr));">
            @foreach ($points as $p)
                <div class="line-chart-label-item">
                    <span class="chart-value">
                        {{ $p['total'] > 0
                            ? number_format($p['total'] / 1000, 0, ',', '.') . ' rb'
                            : '0' }}
                    </span>
                    <span class="chart-date">{{ $p['tanggal'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>


            <div class="chart-footer">
                <span><i></i> Pendapatan penjualan</span>
                <small>Periode 7 hari terakhir</small>
            </div>

        </div>

        {{-- TRANSAKSI TERBARU --}}
        <div class="dashboard-panel transaction-panel">

            <div class="dashboard-panel-heading">
                <div>
                    <h3>Transaksi Terbaru</h3>
                    <p>5 transaksi penjualan terakhir</p>
                </div>
                <span class="panel-heading-icon">🧾</span>
            </div>

            <div class="recent-transaction-list">

                @forelse ($transaksiTerbaru as $transaksi)
                    <div class="recent-transaction-item">

                        <div class="transaction-icon">🛍️</div>

                        <div class="transaction-info">
                            <strong>{{ $transaksi->nomor_transaksi }}</strong>
                            <span>{{ $transaksi->user->name ?? 'Kasir' }}</span>
                            <small>
                                {{ $transaksi->tanggal_transaksi->format('d-m-Y H:i') }}
                            </small>
                        </div>

                        <div class="transaction-amount">
                            Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                        </div>

                    </div>
                @empty
                    <div class="dashboard-empty">
                        <span>🧾</span>
                        <p>Belum ada transaksi penjualan.</p>
                    </div>
                @endforelse

            </div>

        </div>

    </div>

    {{-- PERINGATAN STOK MENIPIS --}}
    <div class="dashboard-panel low-stock-panel">

        <div class="dashboard-panel-heading">
            <div>
                <h3>⚠️ Peringatan Stok Barang Menipis</h3>
                <p>Produk yang stoknya sudah mencapai atau di bawah batas minimum</p>
            </div>

            <span class="low-stock-count">
                {{ $stokMenipis }} Produk
            </span>
        </div>

        <div class="dashboard-table-wrapper">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produkStokMenipis as $index => $produk)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $produk->kode_produk }}</td>
                            <td class="product-name-cell">{{ $produk->nama_produk }}</td>
                            <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                            <td>
                                <strong class="stock-number-low">
                                    {{ number_format($produk->stok) }}
                                </strong>
                            </td>
                            <td>{{ number_format($produk->stok_minimum) }}</td>
                            <td>
                                <span class="stock-status-badge">
                                    Stok Menipis
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="dashboard-table-empty">
                                <span>✓</span>
                                Semua produk memiliki stok di atas batas minimum.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($produkStokMenipis->count() >= 5)
            <div class="low-stock-note">
                Menampilkan maksimal 5 produk dengan stok paling sedikit.
                Periksa menu Data Barang untuk melihat seluruh produk.
            </div>
        @endif

    </div>

    {{-- FOOTER DASHBOARD --}}
    <div class="dashboard-footer">
        <span>YUJIKA MART</span>
        <p>Sistem Informasi Pengelolaan Toko</p>
    </div>

</div>

@endsection
