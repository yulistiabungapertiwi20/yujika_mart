
@extends('layouts.admin')

@section('title', 'Laporan Pembelian')
@section('page-title', 'Laporan Pembelian')

@section('content')

<div class="purchase-report-page">

    {{-- HEADER --}}
    <div class="purchase-report-hero">
        <div>
            <span class="purchase-report-eyebrow">LAPORAN PENERIMAAN BARANG</span>
            <h2>Laporan Pembelian</h2>
            <p>
                Pantau transaksi pembelian, jumlah barang masuk,
                dan nilai pembelian dari supplier YUJIKA MART.
            </p>
        </div>

        <div class="purchase-report-hero-icon">📦</div>
    </div>

    {{-- RINGKASAN --}}
    <div class="purchase-report-heading">
        <div>
            <h3>Ringkasan Pembelian</h3>
            <p>Informasi keseluruhan penerimaan barang berdasarkan filter laporan.</p>
        </div>
    </div>

    <div class="purchase-summary-grid">

        <div class="purchase-summary-card">
            <div class="purchase-summary-icon purchase-icon-transaction">🧾</div>
            <div>
                <span>Total Transaksi Pembelian</span>
                <h3>{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
                <small>Jumlah penerimaan barang</small>
            </div>
        </div>

        <div class="purchase-summary-card">
            <div class="purchase-summary-icon purchase-icon-stock">📦</div>
            <div>
                <span>Total Barang Masuk</span>
                <h3>{{ number_format($totalBarangMasuk, 0, ',', '.') }}</h3>
                <small>Akumulasi barang diterima</small>
            </div>
        </div>

        <div class="purchase-summary-card">
            <div class="purchase-summary-icon purchase-icon-value">💰</div>
            <div>
                <span>Total Nilai Pembelian</span>
                <h3 class="purchase-value-number">
                    Rp {{ number_format($totalNilaiPembelian, 0, ',', '.') }}
                </h3>
                <small>Jumlah dikali harga beli</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="purchase-report-panel">

        <div class="purchase-panel-heading">
            <div>
                <h3>🔎 Filter Laporan Pembelian</h3>
                <p>Pilih periode dan masukkan kata kunci untuk mencari transaksi.</p>
            </div>
        </div>

        <form action="{{ route('admin.laporan-pembelian.index') }}"
              method="GET"
              class="purchase-filter-form">

            <div class="purchase-filter-field">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                >
            </div>

            <div class="purchase-filter-field">
                <label for="tanggal_akhir">Tanggal Akhir</label>
                <input
                    type="date"
                    id="tanggal_akhir"
                    name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                >
            </div>

            <div class="purchase-filter-field">
                <label for="cari">Kata Kunci</label>
                <input
                    type="text"
                    id="cari"
                    name="cari"
                    placeholder="Nomor, produk, supplier..."
                    value="{{ request('cari') }}"
                >
            </div>

            <div class="purchase-filter-actions">
                <button type="submit" class="purchase-btn-search">
                    <span>⌕</span> Terapkan
                </button>

                <a href="{{ route('admin.laporan-pembelian.index') }}"
                   class="purchase-btn-reset">
                    Reset
                </a>
            </div>

        </form>

        <div class="purchase-filter-footer">
            <span>💡 Gunakan tanggal mulai dan akhir untuk membatasi periode pembelian.</span>
        </div>

    </div>

    {{-- TABEL PEMBELIAN --}}
    <div class="purchase-report-panel purchase-table-panel">

        <div class="purchase-panel-heading purchase-table-heading">
            <div>
                <h3>Daftar Transaksi Pembelian</h3>
                <p>Rincian penerimaan barang dari supplier YUJIKA MART.</p>
            </div>

            <a href="{{ route('admin.laporan-pembelian.cetak', request()->query()) }}"
               class="purchase-btn-print"
               target="_blank">
                <span>🖨️</span> Cetak Laporan
            </a>
        </div>

        <div class="purchase-table-info">
            <span>
                Menampilkan
                <strong>{{ $stokMasuks->count() }}</strong>
                transaksi pada halaman ini
            </span>

            @if(request('tanggal_mulai') || request('tanggal_akhir') || request('cari'))
                <span class="purchase-filter-active">
                    Filter sedang digunakan
                </span>
            @endif
        </div>

        <div class="purchase-table-wrapper">

            <table class="purchase-report-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Nomor Penerimaan</th>
                        <th>Nama Produk</th>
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
                            <td>{{ $stokMasuks->firstItem() + $index }}</td>

                            <td>
                                <div class="purchase-date">
                                    {{ $item->tanggal_masuk
                                        ? $item->tanggal_masuk->format('d/m/Y')
                                        : '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="purchase-receipt-code">
                                    {{ $item->nomor_penerimaan }}
                                </span>
                            </td>

                            <td class="purchase-product-name">
                                {{ $item->produk->nama_produk ?? '-' }}
                            </td>

                            <td>
                                <div class="purchase-supplier">
                                    <span>🏢</span>
                                    {{ $item->supplier->nama_supplier ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <strong class="purchase-quantity">
                                    {{ number_format($item->jumlah, 0, ',', '.') }}
                                </strong>
                                <span class="purchase-unit">
                                    {{ $item->produk->satuan ?? '' }}
                                </span>
                            </td>

                            <td>
                                Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                            </td>

                            <td class="purchase-total-cell">
                                Rp {{ number_format($item->jumlah * $item->harga_beli, 0, ',', '.') }}
                            </td>

                            <td>
                                <div class="purchase-officer">
                                    <span>👤</span>
                                    {{ $item->user->name ?? '-' }}
                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="purchase-empty">
                                <span>📭</span>
                                <strong>Data pembelian tidak ditemukan</strong>
                                <small>Coba ubah periode tanggal atau kata kunci pencarian.</small>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if ($stokMasuks->hasPages())
            <div class="purchase-pagination">
                {{ $stokMasuks->links() }}
            </div>
        @endif

    </div>

    <div class="purchase-report-footer">
        <span>YUJIKA MART</span>
        <p>Laporan Pembelian</p>
    </div>

</div>

@endsection
