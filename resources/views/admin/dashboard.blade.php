
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('page-title', 'Dashboard')

@section('content')

<div class="welcome">
    <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>

    <p>
        Berikut adalah ringkasan informasi pengelolaan
        YUJIKA MART.
    </p>
</div>

<div class="stats-grid">

    <div class="stat-card">
        <div class="label">Total Pengguna</div>
        <div class="number">{{ $totalPengguna }}</div>
        <div class="description">Admin dan Kasir</div>
    </div>

    <div class="stat-card">
        <div class="label">Total Kategori</div>
        <div class="number">{{ $totalKategori }}</div>
        <div class="description">Kategori barang</div>
    </div>

    <div class="stat-card">
        <div class="label">Total Produk</div>
        <div class="number">{{ $totalProduk }}</div>
        <div class="description">Produk terdaftar</div>
    </div>

    <div class="stat-card">
        <div class="label">Total Supplier</div>
        <div class="number">{{ $totalSupplier }}</div>
        <div class="description">Pemasok barang</div>
    </div>

    <div class="stat-card">
        <div class="label">Total Transaksi</div>
        <div class="number">{{ $totalPenjualan }}</div>
        <div class="description">Transaksi penjualan</div>
    </div>

    <div class="stat-card">
        <div class="label">Total Stok Barang</div>
        <div class="number">{{ number_format($totalStok) }}</div>
        <div class="description">Akumulasi stok seluruh produk</div>
    </div>

</div>

<div class="panel">

    <h3>Informasi Aktivitas</h3>

    <div class="empty-state">
        Aktivitas transaksi akan ditampilkan di sini
        setelah fitur penjualan selesai dibuat.
    </div>

</div>

@endsection
