<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | YUJIKA MART</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=3">
</head>
<body>

<div class="wrapper">

    <!-- OVERLAY GELAP UNTUK HP -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="tutupSidebar()"></div>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="adminSidebar">

        <div class="sidebar-header">
            <div class="logo">
                YUJIKA <span>MART</span>
            </div>
            <button type="button" class="btn-close-sidebar" onclick="tutupSidebar()">✕</button>
        </div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                ▦ &nbsp; Dashboard
            </a>

            <div class="menu-title">Master Data</div>

            <a href="{{ route('admin.pengguna.index') }}"
               class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                ♙ &nbsp; Data Pengguna
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                ▤ &nbsp; Kategori Barang
            </a>
           
            <a href="{{ route('admin.produk.index') }}"
               class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">

                <span>📦 &nbsp; Data Barang</span>

                @php
                    $jumlahStokMenipis = \App\Models\Produk::whereColumn(
                        'stok',
                        '<=',
                        'stok_minimum'
                    )->count();
                @endphp

                @if ($jumlahStokMenipis > 0)
                    <span class="badge-stok-sidebar">
                        {{ $jumlahStokMenipis }}
                    </span>
                @endif

            </a>

            <a href="{{ route('admin.supplier.index') }}"
               class="{{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}">
                ▣ &nbsp; Data Supplier
            </a>

            <div class="menu-title">Transaksi</div>

            <a href="{{ route('admin.stok-masuk.index') }}"
               class="{{ request()->routeIs('admin.stok-masuk.*') ? 'active' : '' }}">
               ＋ &nbsp; Stok Masuk
            </a>
            
            <a href="{{ route('admin.stok-keluar.index') }}"
               class="{{ request()->routeIs('admin.stok-keluar.*') ? 'active' : '' }}">
                − &nbsp; Stok Keluar
            </a>
            
            <div class="menu-title">Laporan</div>

            <a href="{{ route('admin.laporan-penjualan.index') }}"
               class="{{ request()->routeIs('admin.laporan-penjualan.*') ? 'active' : '' }}">
                ▤ &nbsp; Laporan Penjualan
            </a>

            <a href="{{ route('admin.laporan-pembelian.index') }}"
               class="{{ request()->routeIs('admin.laporan-pembelian.*') ? 'active' : '' }}">
                ▣ &nbsp; Laporan Pembelian
            </a>

            <a href="{{ route('admin.laporan-stok.index') }}"
               class="{{ request()->routeIs('admin.laporan-stok.*') ? 'active' : '' }}">
                ▥ &nbsp; Laporan Persediaan
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button type="submit" class="logout-button">
                ↪ &nbsp; Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">

            <div class="topbar-left">
                <button type="button" class="btn-toggle-sidebar" onclick="bukaSidebar()" aria-label="Buka Menu">
                    ☰
                </button>
                <h3>@yield('page-title')</h3>
            </div>

            <div class="user-info">
                <strong>{{ Auth::user()->name }}</strong>
                <span>Administrator</span>
            </div>

        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

<script>
    function bukaSidebar() {
        document.getElementById('adminSidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('show');
    }

    function tutupSidebar() {
        document.getElementById('adminSidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }
</script>

</body>
</html>