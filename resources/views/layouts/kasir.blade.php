
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | YUJIKA MART</title>

    <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
</head>
<body>

<div class="kasir-wrapper">

    <aside class="kasir-sidebar">

        <div class="kasir-logo">
            YUJIKA <span>MART</span>
            <small>POINT OF SALE</small>
        </div>

        <div class="kasir-menu-title">MENU KASIR</div>

        <nav class="kasir-menu">

            <a href="{{ route('kasir.dashboard') }}"
               class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                ▦ &nbsp; Dashboard
            </a>

            <div class="kasir-menu-title">TRANSAKSI</div>

           <a href="{{ route('kasir.penjualan.create') }}"
   class="{{ request()->routeIs('kasir.penjualan.*') ? 'active' : '' }}">
    ▣ &nbsp; Penjualan
</a>

<a href="{{ route('kasir.penjualan.riwayat') }}"
   class="{{ request()->routeIs('kasir.penjualan.riwayat') ? 'active' : '' }}">
    ▤ &nbsp; Riwayat Transaksi
</a>
            <div class="kasir-menu-title">INFORMASI</div>

          <a href="{{ route('kasir.stok.index') }}"
   class="{{ request()->routeIs('kasir.stok.*') ? 'active' : '' }}">
    ▦ &nbsp; Stok Barang
</a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="kasir-logout">
            @csrf
            <button type="submit">↪ &nbsp; Logout</button>
        </form>

    </aside>

    <main class="kasir-main">

        <header class="kasir-topbar">
            <h3>@yield('page-title')</h3>

            <div class="kasir-user">
                <strong>{{ Auth::user()->name }}</strong>
                <span>Kasir</span>
            </div>
        </header>

        <section class="kasir-content">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
