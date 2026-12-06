
@extends('public.layouts.app')

@section('title', 'Beranda | YUJIKA MART')

@section('content')

{{-- HERO --}}
<section class="home-hero">
    <div class="container home-hero-content">

        <div class="hero-copy">
            <span class="hero-label">
                <span class="hero-label-dot"></span>
                SELAMAT DATANG DI YUJIKA MART
            </span>

            <h1>
                Kebutuhan Harian Anda,
                <span>Lebih Mudah Ditemukan.</span>
            </h1>

            <p>
                Temukan berbagai pilihan produk kebutuhan sehari-hari
                melalui katalog produk YUJIKA MART.
            </p>

            <div class="hero-actions">
                <a href="{{ route('produk.index') }}" class="btn-primary">
                    Jelajahi Produk
                    <span>→</span>
                </a>

                <a href="{{ route('tentang') }}" class="btn-secondary">
                    Tentang Toko
                </a>
            </div>

            <div class="hero-note">
                <span class="hero-note-line"></span>
                Pilihan produk untuk kebutuhan sehari-hari
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-image-frame">
                <img
                    src="https://images.unsplash.com/photo-1542838132-92c53300491e?w=1100"
                    alt="Berbagai produk kebutuhan sehari-hari"
                >
            </div>

            <div class="hero-image-caption">
                <span class="caption-mark">Y</span>
                <div>
                    <strong>YUJIKA MART</strong>
                    <small>Belanja kebutuhan sehari-hari</small>
                </div>
            </div>
        </div>

    </div>
</section>


{{-- KEUNGGULAN / INFORMASI SINGKAT --}}
<section class="benefit-strip">
    <div class="container benefit-grid">

        <div class="benefit-item">
            <div class="benefit-icon">01</div>
            <div>
                <strong>Beragam Pilihan Produk</strong>
                <p>Berbagai kategori kebutuhan harian</p>
            </div>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">02</div>
            <div>
                <strong>Informasi Produk</strong>
                <p>Detail produk dan harga jual</p>
            </div>
        </div>

        <div class="benefit-item">
            <div class="benefit-icon">03</div>
            <div>
                <strong>Informasi Ketersediaan</strong>
                <p>Lihat informasi stok produk</p>
            </div>
        </div>

    </div>
</section>


{{-- KATEGORI --}}
<section class="public-section category-section">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-eyebrow">JELAJAHI KATALOG</span>
                <h2>Kategori Produk</h2>
                <p>Temukan produk berdasarkan kategori kebutuhan Anda.</p>
            </div>

            <a href="{{ route('produk.index') }}" class="section-link">
                Lihat Katalog <span>→</span>
            </a>
        </div>

        <div class="category-grid">

            @forelse($kategoris as $kategori)
                <a href="{{ route('produk.index') }}" class="category-card">
                    <div class="category-card-icon">
                        <span>{{ strtoupper(substr($kategori->nama_kategori, 0, 1)) }}</span>
                    </div>

                    <div class="category-card-info">
                        <h3>{{ $kategori->nama_kategori }}</h3>
                        <span>Lihat produk <b>→</b></span>
                    </div>
                </a>
            @empty
                <div class="public-empty">
                    <p>Belum ada kategori produk yang tersedia.</p>
                </div>
            @endforelse

        </div>

    </div>
</section>


{{-- PRODUK --}}
<section class="public-section featured-section">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-eyebrow">PILIHAN DARI TOKO KAMI</span>
                <h2>Produk YUJIKA MART</h2>
                <p>Lihat berbagai produk yang tersedia di toko kami.</p>
            </div>

            <a href="{{ route('produk.index') }}" class="section-link">
                Lihat Semua Produk <span>→</span>
            </a>
        </div>

        <div class="product-grid">

            @forelse($produks as $produk)
                <article class="product-card">

                    <a href="{{ route('produk.detail', $produk->id) }}"
                       class="product-image">

                        @if($produk->foto)
                            <img
                                src="{{ asset('storage/' . $produk->foto) }}"
                                alt="{{ $produk->nama_produk }}"
                                loading="lazy"
                            >
                        @else
                            <div class="product-no-image">
                                <span>Y</span>
                                <small>Foto belum tersedia</small>
                            </div>
                        @endif

                    </a>

                    <div class="product-info">

                        <span class="product-category">
                            {{ $produk->kategori->nama_kategori ?? 'Umum' }}
                        </span>

                        <h3>
                            <a href="{{ route('produk.detail', $produk->id) }}">
                                {{ $produk->nama_produk }}
                            </a>
                        </h3>

                        <div class="product-price">
                            Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                        </div>

                        <div class="product-bottom">
                            <span class="product-unit">
                                Satuan: {{ $produk->satuan }}
                            </span>

                            <a href="{{ route('produk.detail', $produk->id) }}"
                               class="product-detail-link">
                                Detail <span>→</span>
                            </a>
                        </div>

                    </div>
                </article>
            @empty
                <div class="public-empty">
                    <p>Belum ada produk yang tersedia.</p>
                </div>
            @endforelse

        </div>

    </div>
</section>


{{-- INFORMASI TOKO --}}
<section class="store-information">
    <div class="container store-information-content">

        <div class="store-information-mark">
            <svg viewBox="0 0 52 52" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M7 11H13L18 34H39L45 17H16"
                      fill="none" stroke="currentColor"
                      stroke-width="3.5" stroke-linecap="round"
                      stroke-linejoin="round"/>
                <path d="M20 24H40"
                      stroke="currentColor" stroke-width="2.5"
                      stroke-linecap="round"/>
                <circle cx="22" cy="42" r="3.2" fill="currentColor"/>
                <circle cx="37" cy="42" r="3.2" fill="currentColor"/>
                <path d="M27 14C29 7 37 5 44 6C43 14 37 20 27 20C26 18 26 16 27 14Z"
                      fill="#76bd43"/>
            </svg>
        </div>

        <div class="store-information-text">
            <span class="section-eyebrow">TENTANG YUJIKA MART</span>
            <h2>Kebutuhan Anda, Menjadi Prioritas Kami.</h2>
            <p>
                YUJIKA MART menyediakan berbagai pilihan barang
                kebutuhan sehari-hari. Melalui website ini, Anda dapat
                melihat informasi kategori, produk, dan harga yang tersedia.
            </p>
        </div>

        <a href="{{ route('tentang') }}" class="store-information-button">
            Mengenal Kami <span>→</span>
        </a>

    </div>
</section>

@endsection
