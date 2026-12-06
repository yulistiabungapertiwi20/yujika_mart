
@extends('layouts.admin')

@section('title', 'Laporan Persediaan')
@section('page-title', 'Laporan Persediaan')

@section('content')

<div class="inventory-report-page">

    {{-- HEADER --}}
    <div class="inventory-report-hero">
        <div>
            <span class="inventory-report-eyebrow">LAPORAN INVENTARIS TOKO</span>
            <h2>Laporan Persediaan Barang</h2>
            <p>
                Pantau jumlah stok, nilai persediaan, dan kondisi ketersediaan
                seluruh produk YUJIKA MART.
            </p>
        </div>
        <div class="inventory-report-hero-icon">📦</div>
    </div>

    {{-- RINGKASAN --}}
    <div class="inventory-report-heading">
        <div>
            <h3>Ringkasan Persediaan</h3>
            <p>Informasi berdasarkan data produk yang ditampilkan</p>
        </div>
    </div>

    <div class="inventory-summary-grid">

        <div class="inventory-summary-card">
            <div class="inventory-summary-icon summary-products">📦</div>
            <div>
                <span>Total Jenis Produk</span>
                <h3>{{ number_format($totalJenisProduk, 0, ',', '.') }}</h3>
                <small>Jenis produk terdaftar</small>
            </div>
        </div>

        <div class="inventory-summary-card">
            <div class="inventory-summary-icon summary-stock">🗃️</div>
            <div>
                <span>Total Stok Barang</span>
                <h3>{{ number_format($totalStok, 0, ',', '.') }}</h3>
                <small>Jumlah seluruh stok</small>
            </div>
        </div>

        <div class="inventory-summary-card">
            <div class="inventory-summary-icon summary-value">💰</div>
            <div>
                <span>Nilai Persediaan</span>
                <h3 class="inventory-value">
                    Rp {{ number_format($totalNilaiPersediaan, 0, ',', '.') }}
                </h3>
                <small>Berdasarkan harga beli</small>
            </div>
        </div>

        <div class="inventory-summary-card">
            <div class="inventory-summary-icon summary-warning">⚠️</div>
            <div>
                <span>Produk Stok Minimum</span>
                <h3>{{ number_format($totalStokMinimum, 0, ',', '.') }}</h3>
                <small>Perlu diperiksa atau diisi ulang</small>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="inventory-report-panel">

        <div class="inventory-panel-heading">
            <div>
                <h3>🔎 Pencarian dan Filter</h3>
                <p>Temukan produk berdasarkan kode, nama, atau kondisi stok.</p>
            </div>
        </div>

        <form action="{{ route('admin.laporan-stok.index') }}"
              method="GET"
              class="inventory-filter-form">

            <div class="inventory-filter-field">
                <label for="cari">Cari Produk</label>
                <input
                    type="text"
                    id="cari"
                    name="cari"
                    placeholder="Masukkan kode atau nama produk..."
                    value="{{ request('cari') }}"
                >
            </div>

            <div class="inventory-filter-field">
                <label for="filter">Kondisi Persediaan</label>
                <select name="filter" id="filter">
                    <option value="">Semua Produk</option>
                    <option value="stok_minimum"
                        {{ request('filter') == 'stok_minimum' ? 'selected' : '' }}>
                        Stok Minimum
                    </option>
                </select>
            </div>

            <div class="inventory-filter-actions">
                <button type="submit" class="inventory-btn-search">
                    <span>⌕</span> Terapkan
                </button>

                <a href="{{ route('admin.laporan-stok.index') }}"
                   class="inventory-btn-reset">
                    Reset
                </a>
            </div>

        </form>

        <div class="inventory-filter-footer">
            <span>💡 Gunakan filter stok minimum untuk melihat produk yang perlu diisi ulang.</span>
        </div>

    </div>

    {{-- TABEL PERSEDIAAN --}}
    <div class="inventory-report-panel inventory-table-panel">

        <div class="inventory-panel-heading inventory-table-heading">
            <div>
                <h3>Daftar Persediaan Barang</h3>
                <p>Rincian stok dan nilai persediaan setiap produk.</p>
            </div>

            <a href="{{ route('admin.laporan-stok.cetak', request()->query()) }}"
               class="inventory-btn-print"
               target="_blank">
                <span>🖨️</span> Cetak Laporan
            </a>
        </div>

        <div class="inventory-table-info">
            <span>
                Menampilkan
                <strong>{{ $produks->count() }}</strong>
                data pada halaman ini
            </span>
            @if(request('cari') || request('filter'))
                <span class="inventory-filter-active">
                    Filter sedang digunakan
                </span>
            @endif
        </div>

        <div class="inventory-table-wrapper">
            <table class="inventory-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>
                        <th>Stok Minimum</th>
                        <th>Harga Beli</th>
                        <th>Nilai Persediaan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produks as $index => $produk)
                        <tr>
                            <td>{{ $produks->firstItem() + $index }}</td>

                            <td>
                                <span class="inventory-product-code">
                                    {{ $produk->kode_produk }}
                                </span>
                            </td>

                            <td class="inventory-product-name">
                                {{ $produk->nama_produk }}
                            </td>

                            <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>

                            <td>{{ $produk->supplier->nama_supplier ?? '-' }}</td>

                            <td>
                                <strong class="{{ $produk->stok <= $produk->stok_minimum ? 'inventory-stock-danger' : 'inventory-stock-safe' }}">
                                    {{ number_format($produk->stok, 0, ',', '.') }}
                                </strong>
                                <small class="inventory-unit">{{ $produk->satuan }}</small>
                            </td>

                            <td>{{ number_format($produk->stok_minimum, 0, ',', '.') }}</td>

                            <td>
                                Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}
                            </td>

                            <td class="inventory-value-cell">
                                Rp {{ number_format($produk->stok * $produk->harga_beli, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($produk->stok <= $produk->stok_minimum)
                                    <span class="inventory-status inventory-status-low">
                                        ● Stok Minimum
                                    </span>
                                @else
                                    <span class="inventory-status inventory-status-safe">
                                        ● Stok Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="inventory-empty">
                                <span>📭</span>
                                <strong>Data persediaan tidak ditemukan</strong>
                                <small>Coba ubah kata kunci pencarian atau filter.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($produks->hasPages())
            <div class="inventory-pagination">
                {{ $produks->links() }}
            </div>
        @endif

    </div>

    <div class="inventory-report-footer">
        <span>YUJIKA MART</span>
        <p>Laporan Persediaan Barang</p>
    </div>

</div>

@endsection
