
@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')

<div class="sales-report-page">

    {{-- HEADER --}}
    <div class="sales-report-hero">
        <div>
            <span class="sales-report-eyebrow">LAPORAN TRANSAKSI TOKO</span>
            <h2>Laporan Penjualan</h2>
            <p>
                Pantau transaksi, pendapatan, dan aktivitas penjualan
                YUJIKA MART berdasarkan periode yang dipilih.
            </p>
        </div>

        <div class="sales-report-hero-icon">🧾</div>
    </div>

    {{-- RINGKASAN --}}
    <div class="sales-report-heading">
        <div>
            <h3>Ringkasan Penjualan</h3>
            <p>Rekapitulasi berdasarkan hasil pencarian dan periode laporan.</p>
        </div>
    </div>

    <div class="sales-summary-grid">

        <div class="sales-summary-card">
            <div class="sales-summary-icon sales-icon-transaction">🛒</div>
            <div>
                <span>Total Transaksi</span>
                <h3>{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
                <small>Transaksi penjualan</small>
            </div>
        </div>

        <div class="sales-summary-card">
            <div class="sales-summary-icon sales-icon-income">💰</div>
            <div>
                <span>Total Pendapatan</span>
                <h3 class="sales-income-value">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </h3>
                <small>Total pembayaran pelanggan</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="sales-report-panel">

        <div class="sales-panel-heading">
            <div>
                <h3>🔎 Filter Laporan Penjualan</h3>
                <p>Pilih periode dan cari nomor transaksi yang ingin ditampilkan.</p>
            </div>
        </div>

        <form action="{{ route('admin.laporan-penjualan.index') }}"
              method="GET"
              class="sales-filter-form">

            <div class="sales-filter-field">
                <label for="tanggal_awal">Tanggal Awal</label>
                <input
                    type="date"
                    id="tanggal_awal"
                    name="tanggal_awal"
                    value="{{ request('tanggal_awal') }}"
                >
            </div>

            <div class="sales-filter-field">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input
                    type="date"
                    id="tanggal_akhir"
                    name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                >
            </div>

            <div class="sales-filter-field sales-search-field">
                <label for="cari">Nomor Transaksi</label>
                <input
                    type="text"
                    id="cari"
                    name="cari"
                    placeholder="Cari nomor transaksi..."
                    value="{{ request('cari') }}"
                >
            </div>

            <div class="sales-filter-actions">
                <button type="submit" class="sales-btn-search">
                    <span>⌕</span> Terapkan
                </button>

                <a href="{{ route('admin.laporan-penjualan.index') }}"
                   class="sales-btn-reset">
                    Reset
                </a>
            </div>

        </form>

        <div class="sales-filter-footer">
            <span>💡 Gunakan tanggal awal dan akhir untuk membatasi periode laporan.</span>
        </div>

    </div>

    {{-- TABEL TRANSAKSI --}}
    <div class="sales-report-panel sales-table-panel">

        <div class="sales-panel-heading sales-table-heading">
            <div>
                <h3>Daftar Transaksi Penjualan</h3>
                <p>Rincian transaksi penjualan YUJIKA MART.</p>
            </div>

            <a href="{{ route('admin.laporan-penjualan.cetak', request()->query()) }}"
               class="sales-btn-print"
               target="_blank">
                <span>🖨️</span> Cetak Laporan
            </a>
        </div>

        <div class="sales-table-info">
            <span>
                Menampilkan
                <strong>{{ $penjualans->count() }}</strong>
                transaksi pada halaman ini
            </span>

            @if(request('tanggal_awal') || request('tanggal_akhir') || request('cari'))
                <span class="sales-filter-active">
                    Filter sedang digunakan
                </span>
            @endif
        </div>

        <div class="sales-table-wrapper">

            <table class="sales-report-table">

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
                            <td>{{ $penjualans->firstItem() + $index }}</td>

                            <td>
                                <span class="sales-transaction-code">
                                    {{ $penjualan->nomor_transaksi }}
                                </span>
                            </td>

                            <td>
                                <div class="sales-date">
                                    {{ $penjualan->tanggal_transaksi->format('d-m-Y') }}
                                    <small>
                                        {{ $penjualan->tanggal_transaksi->format('H:i') }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="sales-cashier">
                                    <span class="sales-cashier-icon">👤</span>
                                    {{ $penjualan->user->name ?? '-' }}
                                </div>
                            </td>

                            <td>
                                Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($penjualan->diskon > 0)
                                    <span class="sales-discount">
                                        Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="sales-no-discount">Rp 0</span>
                                @endif
                            </td>

                            <td class="sales-total-cell">
                                Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="sales-empty">
                                <span>📭</span>
                                <strong>Data transaksi tidak ditemukan</strong>
                                <small>Coba ubah periode tanggal atau kata kunci pencarian.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($penjualans->hasPages())
            <div class="sales-pagination">
                {{ $penjualans->links() }}
            </div>
        @endif

    </div>

    <div class="sales-report-footer">
        <span>YUJIKA MART</span>
        <p>Laporan Penjualan</p>
    </div>

</div>

@endsection
