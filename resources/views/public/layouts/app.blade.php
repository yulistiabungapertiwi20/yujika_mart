<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'YUJIKA MART')</title>

    <meta name="description" content="YUJIKA MART menyediakan berbagai pilihan produk kebutuhan sehari-hari.">

    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
</head>
<body>

    {{-- NAVBAR --}}
    <header class="navbar">
        <div class="container navbar-content">

            <a href="{{ route('beranda') }}" class="logo" style="display: flex; align-items: center; gap: 10px;">
                <img 
                    src="{{ asset('LOGO.jpeg') }}" 
                    onerror="this.onerror=null; this.src='{{ asset('LOGO.jpg') }}';"
                    alt="Logo YUJIKA MART" 
                    class="logo-symbol"
                    style="width: 38px; height: 38px; object-fit: contain; border-radius: 8px; background: #ffffff; padding: 2px; border: 1px solid #e2ebe5;"
                >

                <span class="logo-name">YUJIKA <strong>MART</strong></span>
            </a>

            <button class="mobile-menu-button" type="button"
                    aria-label="Buka navigasi"
                    aria-expanded="false"
                    onclick="togglePublicMenu()">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-menu" id="publicNavigation">
                <a href="{{ route('beranda') }}"
                   class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                    Beranda
                </a>

                <a href="{{ route('produk.index') }}"
                   class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
                    Produk
                </a>

                <a href="{{ route('tentang') }}"
                   class="{{ request()->routeIs('tentang') ? 'active' : '' }}">
                    Tentang Kami
                </a>

                <a href="{{ route('kontak') }}"
                   class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                    Kontak
                </a>
            </nav>

            <a href="{{ route('login') }}" class="btn-login">
                <span class="login-icon">↗</span>
                Login Pegawai
            </a>

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer">
        <div class="container footer-content">

            <div class="footer-brand">
                <a href="{{ route('beranda') }}" class="footer-logo" style="display: flex; align-items: center; gap: 10px;">
                    <img 
    src="{{ asset('LOGO.jpeg') }}" 
    onerror="this.onerror=null; this.src='{{ asset('LOGO.jpg') }}';"
    alt="Logo YUJIKA MART" 
    class="logo-symbol"
    style="width: 52px; height: 52px; object-fit: contain; border-radius: 8px; background: #ffffff; padding: 2px; border: 1px solid #e2ebe5;"
>

                    <span>YUJIKA <strong>MART</strong></span>
                </a>

                <p>
                    Menyediakan berbagai pilihan produk kebutuhan
                    sehari-hari untuk mendukung kebutuhan Anda.
                </p>
            </div>

            <div class="footer-navigation">
                <h4>Navigasi</h4>
                <a href="{{ route('beranda') }}">Beranda</a>
                <a href="{{ route('produk.index') }}">Katalog Produk</a>
                <a href="{{ route('tentang') }}">Tentang Kami</a>
                <a href="{{ route('kontak') }}">Kontak</a>
            </div>

            <div class="footer-information">
                <h4>Informasi</h4>
                <p>YUJIKA MART</p>
                <p>Informasi produk dan ketersediaan barang dapat dilihat melalui katalog kami.</p>
            </div>

        </div>

        <div class="footer-bottom">
            <div class="container">
                <span>&copy; {{ date('Y') }} YUJIKA MART. All Rights Reserved.</span>
                <span>Website Informasi dan Katalog Produk</span>
            </div>
        </div>
    </footer>

    <script>
        function togglePublicMenu() {
            const menu = document.getElementById('publicNavigation');
            const button = document.querySelector('.mobile-menu-button');

            menu.classList.toggle('show');

            button.setAttribute(
                'aria-expanded',
                menu.classList.contains('show') ? 'true' : 'false'
            );
        }
    </script>

</body>
</html>