
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | YUJIKA MART</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            YUJIKA <span>MART</span>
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
    ▣ &nbsp; Data Barang
</a>
           <a href="{{ route('admin.supplier.index') }}"
   class="{{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}">
    ▣ &nbsp; Data Barang
</a>

            <div class="menu-title">Transaksi</div>

            <span class="menu-disabled">＋ &nbsp; Barang Masuk</span>
            <span class="menu-disabled">− &nbsp; Barang Keluar</span>
            <span class="menu-disabled">▣ &nbsp; Penjualan</span>

            <div class="menu-title">Laporan</div>

            <span class="menu-disabled">▤ &nbsp; Laporan</span>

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

            <h3>@yield('page-title')</h3>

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

</body>
</html>
