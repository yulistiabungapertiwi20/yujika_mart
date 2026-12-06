
@extends('public.layouts.app')

@section('title', 'Katalog Produk | YUJIKA MART')

@section('content')

<section class="catalog-section">

    <div class="container">

        <div class="catalog-heading">
            <span class="section-label">PRODUK YUJIKA MART</span>
            <h1>Katalog Produk</h1>
            <p>Temukan berbagai kebutuhan sehari-hari yang tersedia di toko kami.</p>
        </div>

        <!-- PENCARIAN DAN FILTER -->

        <form action="{{ route('produk.index') }}" method="GET" class="filter-form">

            <input
                type="text"
                name="cari"
                placeholder="Cari nama atau kode produk..."
                value="{{ request('cari') }}"
            >

            <select name="kategori">

                <option value="">Semua Kategori</option>

                @foreach($kategoris as $kategori)

                    <option
                        value="{{ $kategori->id }}"
                        {{ request('kategori') == $kategori->id ? 'selected' : '' }}
                    >
                        {{ $kategori->nama_kategori }}
                    </option>

                @endforeach

            </select>

            <button type="submit">Cari Produk</button>

            <a href="{{ route('produk.index') }}" class="btn-reset">
                Reset
            </a>

        </form>


        <!-- DAFTAR PRODUK -->

        <div class="catalog-info">
            Menampilkan {{ $produks->count() }} dari {{ $produks->total() }} produk
        </div>

        <div class="product-grid">

            @forelse($produks as $produk)

                <div class="product-card">

                    <div class="product-image">

                        @if($produk->foto)

                            <img
                                src="{{ asset('storage/' . $produk->foto) }}"
                                alt="{{ $produk->nama_produk }}"
                            >

                        @else

                            <div class="no-image">
                                Tidak ada foto
                            </div>

                        @endif

                    </div>

                    <div class="product-info">

                        <span class="product-category">
                            {{ $produk->kategori->nama_kategori ?? 'Umum' }}
                        </span>

                        <h3>{{ $produk->nama_produk }}</h3>

                        <p class="product-price">
                            Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                        </p>

                        <span class="product-unit">
                            Satuan: {{ $produk->satuan }}
                        </span>

                        <a
                            href="{{ route('produk.detail', $produk->id) }}"
                            class="btn-detail"
                        >
                            Lihat Detail
                        </a>

                    </div>

                </div>

            @empty

                <div class="empty-product">
                    <h3>Produk Tidak Ditemukan</h3>
                    <p>Silakan coba kata kunci atau kategori lainnya.</p>
                </div>

            @endforelse

        </div>

        <div class="pagination-wrapper">
            {{ $produks->links() }}
        </div>

    </div>

</section>

@endsection
