
@extends('layouts.admin')

@section('title', 'Cetak Laporan Stok')
@section('page-title', 'Cetak Laporan Stok')

@section('content')

@php
    $periodeAwal = request('tanggal_awal')
        ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y')
        : 'Semua tanggal';

    $periodeAkhir = request('tanggal_akhir')
        ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y')
        : 'Semua tanggal';

    // ID laporan dibuat berdasarkan isi laporan.
    $kodeLaporan = 'LPS-' . strtoupper(substr(
        hash('sha256', implode('|', [
            $periodeAwal,
            $periodeAkhir,
            $totalJenisProduk,
            $totalStok,
            $totalNilaiPersediaan,
            $totalStokMinimum
        ])),
        0,
        12
    ));
@endphp

<div class="laporan-cetak-actions">
    <a href="{{ route('admin.laporan-stok.index', request()->query()) }}"
       class="btn-reset">
        Kembali
    </a>

    <button type="button"
            class="btn-search"
            onclick="cetakLaporan()">
        Cetak Laporan
    </button>
</div>

<div class="laporan-cetak">

    {{-- HEADER LAPORAN --}}
    <div class="laporan-cetak-header">
        <h1>YUJIKA MART</h1>
        <p>LAPORAN PERSEDIAAN</p>
        <hr>
    </div>

    {{-- INFORMASI LAPORAN --}}
    <div class="laporan-cetak-informasi">
        <div>
            <p>
                <strong>Periode:</strong>
                {{ $periodeAwal }} sampai {{ $periodeAkhir }}
            </p>

            <p>
                <strong>Kode Laporan:</strong>
                {{ $kodeLaporan }}
            </p>
        </div>

        <div class="laporan-cetak-tanggal">
            <strong>Tanggal Cetak:</strong>
            {{ now()->format('d-m-Y H:i') }}
        </div>
    </div>

    {{-- TABEL PERSEDIAAN --}}
    <table class="laporan-cetak-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Supplier</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
                <th>Harga Beli</th>
                <th>Nilai Persediaan</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($produks as $index => $produk)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $produk->kode_produk }}</td>

                    <td>{{ $produk->nama_produk }}</td>

                    <td>
                        {{ $produk->kategori->nama_kategori ?? '-' }}
                    </td>

                    <td>
                        {{ $produk->supplier->nama_supplier ?? '-' }}
                    </td>

                    <td>
                        {{ number_format($produk->stok, 0, ',', '.') }}
                        {{ $produk->satuan }}
                    </td>

                    <td>
                        {{ number_format($produk->stok_minimum, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($produk->stok * $produk->harga_beli, 0, ',', '.') }}
                    </td>

                    <td>
                        @if ($produk->stok <= $produk->stok_minimum)
                            <span class="status-minimum">
                                Stok Minimum
                            </span>
                        @else
                            <span class="status-aman">
                                Stok Aman
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="laporan-cetak-kosong">
                        Tidak ada data stok barang.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- RINGKASAN --}}
    <div class="laporan-cetak-ringkasan">
        <p>
            Total Jenis Produk:
            <strong>
                {{ number_format($totalJenisProduk, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            Total Stok Barang:
            <strong>
                {{ number_format($totalStok, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            Nilai Persediaan:
            <strong>
                Rp {{ number_format($totalNilaiPersediaan, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            Produk Stok Minimum:
            <strong>
                {{ number_format($totalStokMinimum, 0, ',', '.') }}
            </strong>
        </p>
    </div>

    {{-- PENGESAHAN KEPALA TOKO --}}
    <div class="laporan-cetak-pengesahan">
        <div class="laporan-cetak-ttd">
            <p>Kepala Toko</p>

            <div id="qrLaporan"></div>

            <h3>YUJIKA_MART</h3>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="laporan-cetak-footer">
        <p>YUJIKA MART</p>
        <p>Dokumen laporan persediaan</p>
    </div>

</div>

{{-- GENERATOR QR CODE --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>

const urlTandaTangan = "{{ asset('ttd.jpg') }}";

function buatQRCode() {
    const tempatQR = document.getElementById('qrLaporan');

    if (!tempatQR || tempatQR.dataset.generated === 'true') {
        return;
    }

    if (typeof QRCode === 'undefined') {
        tempatQR.innerHTML =
            '<span class="qr-error">QR Code gagal dimuat.</span>';
        return;
    }

    tempatQR.innerHTML = '';

    new QRCode(tempatQR, {
        text: urlTandaTangan,
        width: 150,
        height: 150,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    tempatQR.dataset.generated = 'true';
}

function cetakLaporan() {
    buatQRCode();

    if (typeof QRCode === 'undefined') {
        alert('QR Code belum berhasil dimuat.');
        return;
    }

    window.print();
}

document.addEventListener('DOMContentLoaded', function () {
    buatQRCode();
});

</script>

@endsection
