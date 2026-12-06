@extends('public.layouts.app')

@section('title', 'Kontak Kami | YUJIKA MART')

@section('content')

{{-- HERO KONTAK --}}
<section class="contact-hero">
    <div class="container contact-hero-content">
        <div class="contact-hero-text">
            <span class="section-label">HUBUNGI KAMI</span>

            <h1>
                Kami Siap Membantu
                <span>Kebutuhan Anda.</span>
            </h1>

            <p>
                Punya pertanyaan seputar ketersediaan produk, pemesanan, atau layanan YUJIKA MART? 
                Tim kami siap memberikan informasi terbaik untuk Anda.
            </p>

            <div class="hero-actions">
                <a href="{{ route('produk.index') }}" class="btn-primary">
                    <span>Jelajahi Katalog Produk</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        </div>

        <div class="contact-hero-visual">
            <div class="visual-card-inner">
                <div class="contact-visual-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                </div>
                <span class="contact-visual-small">LAYANAN PELANGGAN</span>
                <h3>Senang Mendengar dari Anda!</h3>
                <p>
                    Terima kasih telah menjadikan YUJIKA MART sebagai mitra belanja kebutuhan sehari-hari keluarga Anda.
                </p>
                <div class="visual-status">
                    <span class="status-dot"></span>
                    <span>Melayani Setiap Hari</span>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- INFORMASI KONTAK --}}
<section class="contact-section">
    <div class="container">

        <div class="contact-heading">
            <span class="section-label">INFORMASI TOKO</span>
            <h2>Informasi Kontak & Lokasi</h2>
            <p>
                Kunjungi gerai fisik kami atau hubungi kontak resmi di bawah ini untuk mendapatkan bantuan langsung.
            </p>
        </div>

        <div class="contact-grid">

            {{-- KARTU ALAMAT --}}
            <div class="contact-card">
                <div class="contact-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                </div>

                <h3>Alamat Toko</h3>

                <p>
                    Jl. Jenderal Sudirman, Kota Prabumulih, Sumatera Selatan. Silakan kunjungi gerai kami untuk melihat langsung kelengkapan produk.
                </p>

                <div class="card-meta">
                    <span>Lokasi Strategis & Mudah Dijangkau</span>
                </div>
            </div>

            {{-- KARTU TELEPON --}}
            <div class="contact-card">
                <div class="contact-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </div>

                <h3>Telepon & WhatsApp</h3>

                <p>
                    Hubungi layanan informasi toko untuk menanyakan stok barang tertentu atau informasi harga grosir dan eceran.
                </p>

                <div class="card-meta">
                    <strong>0812-3456-7890</strong>
                </div>
            </div>

            {{-- KARTU JAM OPERASIONAL --}}
            <div class="contact-card">
                <div class="contact-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                </div>

                <h3>Jam Operasional</h3>

                <p>
                    Kami buka setiap hari untuk memastikan kebutuhan harian Anda selalu terpenuhi kapan pun dibutuhkan.
                </p>

                <div class="card-meta">
                    <strong>Senin – Minggu: 07.30 – 21.30 WIB</strong>
                </div>
            </div>

        </div>


        {{-- BANNER PENUTUP --}}
        <div class="contact-information">
            <div class="contact-information-content">
                <span class="badge-light">YUJIKA MART</span>

                <h2>Terima Kasih Telah Mengunjungi Kami</h2>

                <p>
                    Kami senang dapat menjadi bagian dari pemenuhan kebutuhan sehari-hari Anda. Telusuri berbagai pilihan sembako, minuman, makanan ringan, hingga perlengkapan rumah tangga di katalog kami.
                </p>

                <a href="{{ route('produk.index') }}" class="btn-light">
                    <span>Lihat Semua Produk</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>

            <div class="contact-information-decoration" aria-hidden="true">
                <span>YM</span>
            </div>
        </div>

    </div>
</section>

@endsection
