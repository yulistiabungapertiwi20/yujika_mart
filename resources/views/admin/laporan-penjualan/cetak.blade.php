@extends('layouts.admin')

@section('title', 'Cetak Laporan Penjualan')
@section('page-title', 'Cetak Laporan Penjualan')

@section('content')

@php
    $periodeAwal = request('tanggal_awal')
        ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y')
        : 'Semua tanggal';

    $periodeAkhir = request('tanggal_akhir')
        ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y')
        : 'Semua tanggal';

    // ID laporan dibuat berdasarkan isi laporan.
    $kodeLaporan = 'LPJ-' . strtoupper(substr(
        hash('sha256', implode('|', [
            $periodeAwal,
            $periodeAkhir,
            $totalTransaksi,
            $totalHarga,
            $totalDiskon,
            $totalPendapatan
        ])),
        0,
        12
    ));
@endphp

<div class="laporan-cetak-actions">
    <a href="{{ route('admin.laporan-penjualan.index', request()->query()) }}"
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
        <p>LAPORAN PENJUALAN</p>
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

    {{-- TABEL PENJUALAN --}}
    <table class="laporan-cetak-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nomor Transaksi</th>
                <th>Tanggal</th>
                <th>Nama Kasir</th>
                <th>Total Harga</th>
                <th>Diskon</th>
                <th>Total Bayar</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($penjualans as $index => $penjualan)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>{{ $penjualan->nomor_transaksi }}</td>

                    <td>
                        {{ $penjualan->tanggal_transaksi->format('d-m-Y H:i') }}
                    </td>

                    <td>{{ $penjualan->user->name ?? '-' }}</td>

                    <td>
                        Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="laporan-cetak-kosong">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <th colspan="4">Total</th>

                <th>
                    Rp {{ number_format($totalHarga, 0, ',', '.') }}
                </th>

                <th>
                    Rp {{ number_format($totalDiskon, 0, ',', '.') }}
                </th>

                <th>
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>

    {{-- RINGKASAN --}}
    <div class="laporan-cetak-ringkasan">
        <p>
            Jumlah Transaksi:
            <strong>{{ number_format($totalTransaksi, 0, ',', '.') }}</strong>
        </p>

        <p>
            Total Pendapatan:
            <strong>
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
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
        <p>Dokumen laporan penjualan</p>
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