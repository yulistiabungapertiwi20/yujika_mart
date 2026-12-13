
@extends('layouts.admin')

@section('title', 'Cetak Laporan Pembelian')
@section('page-title', 'Cetak Laporan Pembelian')

@section('content')

@php
    $periodeAwal = request('tanggal_mulai')
        ? \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d-m-Y')
        : 'Semua tanggal';

    $periodeAkhir = request('tanggal_selesai')
        ? \Carbon\Carbon::parse(request('tanggal_selesai'))->format('d-m-Y')
        : 'Semua tanggal';

    // ID laporan dibuat berdasarkan isi laporan.
    $kodeLaporan = 'LPM-' . strtoupper(substr(
        hash('sha256', implode('|', [
            $periodeAwal,
            $periodeAkhir,
            $totalTransaksi,
            $totalBarangMasuk,
            $totalNilaiPembelian
        ])),
        0,
        12
    ));
@endphp

<div class="laporan-cetak-actions">
    <a href="{{ route('admin.laporan-pembelian.index', request()->query()) }}"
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
        <p>LAPORAN PEMBELIAN</p>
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

    {{-- TABEL PEMBELIAN --}}
    <table class="laporan-cetak-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>No. Penerimaan</th>
                <th>Nama Barang</th>
                <th>Supplier</th>
                <th>Jumlah</th>
                <th>Harga Beli</th>
                <th>Total Pembelian</th>
                <th>Petugas</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($stokMasuks as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $item->tanggal_masuk->format('d-m-Y') }}
                    </td>

                    <td>{{ $item->nomor_penerimaan }}</td>

                    <td>
                        {{ $item->produk->nama_produk ?? '-' }}
                    </td>

                    <td>
                        {{ $item->supplier->nama_supplier ?? '-' }}
                    </td>

                    <td>
                        {{ number_format($item->jumlah, 0, ',', '.') }}
                        {{ $item->produk->satuan ?? '' }}
                    </td>

                    <td>
                        Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                    </td>

                    <td>
                        Rp {{ number_format($item->jumlah * $item->harga_beli, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $item->user->name ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="laporan-cetak-kosong">
                        Tidak ada data pembelian pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <th colspan="5">Total</th>

                <th>
                    {{ number_format($totalBarangMasuk, 0, ',', '.') }}
                </th>

                <th>-</th>

                <th>
                    Rp {{ number_format($totalNilaiPembelian, 0, ',', '.') }}
                </th>

                <th></th>
            </tr>
        </tfoot>
    </table>

    {{-- RINGKASAN --}}
    <div class="laporan-cetak-ringkasan">
        <p>
            Jumlah Transaksi:
            <strong>
                {{ number_format($totalTransaksi, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            Total Barang Masuk:
            <strong>
                {{ number_format($totalBarangMasuk, 0, ',', '.') }}
            </strong>
        </p>

        <p>
            Total Nilai Pembelian:
            <strong>
                Rp {{ number_format($totalNilaiPembelian, 0, ',', '.') }}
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
        <p>Dokumen laporan pembelian</p>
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
