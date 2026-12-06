
@extends('layouts.kasir')

@section('title', 'Stok Barang')
@section('page-title', 'Stok Barang')

@section('content')

<div class="stok-kasir-page">

    {{-- HEADER --}}
    <div class="stok-kasir-header">
        <div>
            <span class="stok-kasir-eyebrow">INFORMASI PERSEDIAAN</span>
            <h2>Daftar Stok Barang</h2>
            <p>Pantau ketersediaan produk dan informasi stok barang YUJIKA MART.</p>
        </div>

        <div class="stok-kasir-header-icon">
            <span>📦</span>
        </div>
    </div>

    {{-- PANEL TABEL --}}
    <div class="stok-kasir-panel">

        <div class="stok-kasir-panel-heading">
            <div>
                <h3>Data Persediaan Produk</h3>
                <p>Daftar produk yang tersedia di toko.</p>
            </div>

            <span class="stok-kasir-count">
                {{ $produks->total() }} Produk
            </span>
        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('kasir.stok.index') }}"
              method="GET"
              class="stok-kasir-search">

            <div class="stok-kasir-search-input">
                <span>⌕</span>
                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari kode atau nama produk..."
                >
            </div>

            <button type="submit">Cari Produk</button>

            @if(request('cari'))
                <a href="{{ route('kasir.stok.index') }}" class="stok-kasir-reset">
                    Reset
                </a>
            @endif
        </form>

        {{-- INFORMASI HASIL --}}
        <div class="stok-kasir-info">
            Menampilkan
            <strong>{{ $produks->count() }}</strong>
            dari
            <strong>{{ $produks->total() }}</strong>
            produk
        </div>

        {{-- TABEL --}}
        <div class="stok-kasir-table-wrapper">
            <table class="stok-kasir-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($produks as $index => $produk)
                        <tr>
                            <td class="stok-kasir-number">
                                {{ $produks->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="stok-kasir-code">
                                    {{ $produk->kode_produk }}
                                </span>
                            </td>

                            <td>
                                <strong class="stok-kasir-product-name">
                                    {{ $produk->nama_produk }}
                                </strong>
                            </td>

                            <td>
                                <span class="stok-kasir-category">
                                    {{ $produk->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>

                            <td class="stok-kasir-price">
                                Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                            </td>

                            <td>
                                <strong class="stok-kasir-stock">
                                    {{ number_format($produk->stok) }}
                                </strong>
                                <span class="stok-kasir-unit">
                                    {{ $produk->satuan }}
                                </span>
                            </td>

                            <td>
                                @if($produk->stok <= $produk->stok_minimum)
                                    <span class="stok-kasir-status menipis">
                                        <span class="status-dot"></span>
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="stok-kasir-status tersedia">
                                        <span class="status-dot"></span>
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="stok-kasir-empty">
                                <div class="stok-kasir-empty-icon">📦</div>

                                <strong>
                                    @if(request('cari'))
                                        Produk Tidak Ditemukan
                                    @else
                                        Belum Ada Data Produk
                                    @endif
                                </strong>

                                <p>
                                    @if(request('cari'))
                                        Coba periksa kembali kata kunci pencarian.
                                    @else
                                        Data produk belum tersedia.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($produks->hasPages())
            <div class="stok-kasir-pagination">
                {{ $produks->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
