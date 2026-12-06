@extends('public.layouts.app')

@section('title', 'Tentang Kami | YUJIKA MART')

@section('content')

<!-- HERO TENTANG KAMI -->
<section class="about-hero">
    <div class="container about-hero-inner">
        <!-- LOGO YUJIKA MART DARI FOLDER PUBLIC -->
        <div class="about-brand-logo">
            <div class="logo-icon-box" style="background: #ffffff; border: 1px solid #e2ebe5; overflow: hidden; padding: 3px;">
                <img
                    src="{{ asset('LOGO.jpeg') }}"
                    onerror="this.onerror=null; this.src='{{ asset('LOGO.jpg') }}';"
                    alt="Logo YUJIKA MART"
                    style="width: 100%; height: 100%; object-fit: contain; border-radius: 8px;"
                >
            </div>
            <div class="logo-text-wrap">
                <span class="logo-main">YUJIKA <span>MART</span></span>
                <span class="logo-tagline">Mitra Belanja Harian Keluarga</span>
            </div>
        </div>

        <span class="section-label">TENTANG KAMI</span>

        <h1>
            Mengenal Lebih Dekat
            <span>YUJIKA MART</span>
        </h1>

        <p>
            Pusat perbelanjaan kebutuhan sehari-hari yang mengutamakan kelengkapan produk, 
            keterbukaan informasi harga, dan pelayanan ramah bagi masyarakat.
        </p>
    </div>
</section>


<!-- PROFIL TOKO -->
<section class="about-section">
    <div class="container about-content">

        <!-- KARTU LOGO PADA BAGIAN PROFIL -->
        <div class="about-image" style="background: #ffffff; border: 1px solid #dce6e0; border-radius: 18px; padding: 36px; display: flex; align-items: center; justify-content: center; min-height: 360px; box-shadow: 0 18px 38px rgba(23, 77, 54, 0.08);">
            <img
                src="{{ asset('LOGO.jpeg') }}"
                onerror="this.onerror=null; this.src='{{ asset('LOGO.jpg') }}';"
                alt="Profil Logo YUJIKA MART"
                style="width: 100%; max-width: 280px; height: auto; object-fit: contain; border-radius: 12px; box-shadow: none; border: none;"
            >
            <div class="image-badge">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span>Kualitas & Harga Terjangkau</span>
            </div>
        </div>

        <div class="about-text">
            <span class="section-label">PROFIL TOKO</span>

            <h2>Selamat Datang di YUJIKA MART</h2>

            <p>
                <strong>YUJIKA MART</strong> hadir sebagai solusi belanja kebutuhan pokok dan 
                perlengkapan rumah tangga sehari-hari bagi masyarakat sekitar. Kami berkomitmen 
                menyediakan produk-produk berkualitas yang tertata rapi dan mudah ditemukan.
            </p>

            <p>
                Melalui sistem informasi berbasis web ini, pelanggan dapat dengan mudah 
                mengecek ketersediaan produk, kategori barang, hingga rincian harga secara 
                transparan sebelum berkunjung langsung ke toko kami.
            </p>

            <div class="about-highlights">
                <div class="highlight-item">
                    <strong>100%</strong>
                    <span>Produk Pilihan</span>
                </div>
                <div class="highlight-divider"></div>
                <div class="highlight-item">
                    <strong>Transparan</strong>
                    <span>Informasi Harga</span>
                </div>
                <div class="highlight-divider"></div>
                <div class="highlight-item">
                    <strong>Setiap Hari</strong>
                    <span>Siap Melayani</span>
                </div>
            </div>
        </div>

    </div>
</section>


<!-- KEUNGGULAN -->
<section class="about-feature">
    <div class="container">

        <div class="section-heading centered">
            <span class="section-label">KEUNGGULAN KAMI</span>
            <h2>Mengapa Memilih YUJIKA MART?</h2>
            <p>Komitmen kami untuk memberikan pengalaman berbelanja yang nyaman dan terpercaya.</p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </div>
                    <h3>Pilihan Produk Lengkap</h3>
                </div>
                <p>
                    Menyediakan berbagai kategori kebutuhan sehari-hari mulai dari sembako, minuman, makanan ringan, hingga perlengkapan mandi.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                            <line x1="7" y1="7" x2="7.01" y2="7"></line>
                        </svg>
                    </div>
                    <h3>Informasi Harga Jelas</h3>
                </div>
                <p>
                    Pelanggan dapat mengecek informasi harga satuan produk secara akurat dan transparan langsung melalui katalog website.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-card-header">
                    <div class="feature-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                    </div>
                    <h3>Mudah Dikunjungi</h3>
                </div>
                <p>
                    Lokasi gerai yang strategis dan nyaman memudahkan pelanggan untuk berbelanja kebutuhan harian secara langsung.
                </p>
            </div>

        </div>

    </div>
</section>

@endsection
