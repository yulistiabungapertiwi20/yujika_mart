
@extends('public.layouts.app')

@section('title', 'Detail Produk | YUJIKA MART')

@section('content')

<section class="detail-section">

    <div class="container">

        <div class="breadcrumb">
            <a href="{{ route('beranda') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('produk.index') }}">Produk</a>
            <span>/</span>
            <span>{{ $produk->nama_produk }}</span>
        </div>

        <div class="detail-container">

            <div class="detail-image">

                @if($produk->foto)
                    <img
                        src="{{ asset('storage/' . $produk->foto) }}"
                        alt="{{ $produk->nama_produk }}"
                    >
                @else
                    <div class="no-image">
                        Tidak ada foto produk
                    </div>
                @endif

            </div>

            <div class="detail-info">

                <span class="detail-category">
                    {{ $produk->kategori->nama_kategori ?? 'Umum' }}
                </span>

                <h1>{{ $produk->nama_produk }}</h1>

                <p class="detail-code">
                    Kode Produk: {{ $produk->kode_produk }}
                </p>

                <div class="detail-price">
                    Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                </div>

                <div class="detail-divider"></div>

                <div class="detail-row">
                    <span>Satuan</span>
                    <strong>{{ $produk->satuan }}</strong>
                </div>

                <div class="detail-row">
                    <span>Ketersediaan</span>

                    <strong>
                        @if($produk->stok > 0)
                            <span class="stock-available">Tersedia</span>
                        @else
                            <span class="stock-empty">Stok Habis</span>
                        @endif
                    </strong>
                </div>

                <div class="detail-description">
                    <h3>Informasi Produk</h3>

                    <p>
                        Produk {{ $produk->nama_produk }}
                        merupakan salah satu produk yang tersedia
                        di YUJIKA MART.
                    </p>
                </div>

                <a href="{{ route('produk.index') }}" class="btn-back">
                    ← Kembali ke Katalog
                </a>

            </div>

        </div>

    </div>

</section>

@endsection
