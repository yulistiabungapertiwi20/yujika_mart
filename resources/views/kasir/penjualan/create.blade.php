
@extends('layouts.kasir')

@section('title', 'Transaksi Penjualan')
@section('page-title', 'Transaksi Penjualan')

@section('content')

<div class="kasir-pos-page">

    <div class="kasir-pos-hero">
        <div>
            <span class="kasir-pos-eyebrow">YUJIKA MART POINT OF SALE</span>
            <h2>Transaksi Penjualan</h2>
            <p>Pilih barang pelanggan, atur jumlah pembelian, lalu proses pembayaran.</p>
        </div>
        <div class="kasir-pos-hero-icon">🛒</div>
    </div>

    @if(session('error'))
        <div class="kasir-pos-alert">⚠️ {{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="kasir-pos-alert">
            <strong>Periksa kembali data transaksi:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="kasir-pos-grid">

        {{-- DAFTAR BARANG --}}
        <div class="kasir-pos-panel kasir-products-panel">
            <div class="kasir-pos-panel-heading">
                <div>
                    <h3>Daftar Barang</h3>
                    <p>Pilih produk yang dibeli pelanggan.</p>
                </div>
                <span class="kasir-pos-heading-icon">📦</span>
            </div>

            <div class="kasir-table-wrapper">
                <table class="kasir-table kasir-pos-product-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produks as $produk)
                            <tr>
                                <td>
                                    <span class="kasir-pos-code">{{ $produk->kode_produk }}</span>
                                </td>
                                <td class="kasir-pos-product-name">{{ $produk->nama_produk }}</td>
                                <td class="kasir-pos-price">
                                    Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="kasir-pos-stock">
                                        {{ number_format($produk->stok, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td>
                                    <button
                                        type="button"
                                        class="kasir-pos-add-btn"
                                        onclick="tambahBarang(
                                            {{ $produk->id }},
                                            {{ Js::from($produk->nama_produk) }},
                                            {{ (float) $produk->harga_jual }},
                                            {{ $produk->stok }}
                                        )">
                                        + Tambah
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="kasir-empty">
                                        Belum ada barang dengan stok tersedia.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KERANJANG DAN PEMBAYARAN --}}
        <div class="kasir-pos-panel kasir-cart-panel">
            <div class="kasir-pos-panel-heading">
                <div>
                    <h3>Keranjang Belanja</h3>
                    <p>Periksa barang sebelum menyimpan transaksi.</p>
                </div>
                <span class="kasir-pos-heading-icon">🧺</span>
            </div>

            <form action="{{ route('kasir.penjualan.store') }}" method="POST" id="formPenjualan">
                @csrf

                <div class="kasir-table-wrapper">
                    <table class="kasir-table kasir-pos-cart-table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="keranjang">
                            <tr>
                                <td colspan="4">
                                    <div class="kasir-empty">
                                        Belum ada barang dipilih.
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="kasir-pos-payment">
                    <div class="kasir-pos-payment-heading">
                        <h3>Rincian Pembayaran</h3>
                        <span>💳</span>
                    </div>

                    <div class="kasir-pos-form-group">
                        <label for="totalTampil">Total Harga</label>
                        <input type="text" id="totalTampil" value="Rp 0" readonly>
                    </div>

                    <div class="kasir-pos-form-group">
                        <label for="diskon">Diskon (Rp)</label>
                        <input
                            type="number"
                            name="diskon"
                            id="diskon"
                            min="0"
                            value="{{ old('diskon', 0) }}"
                            oninput="hitungTotal()">
                    </div>

                    <div class="kasir-pos-total-akhir">
                        <span>Total Pembayaran</span>
                        <strong id="totalBayarTampil">Rp 0</strong>
                    </div>

                    <div class="kasir-pos-form-group">
                        <label for="jumlahBayar">Jumlah Uang Dibayar (Rp)</label>
                        <input
                            type="number"
                            name="jumlah_bayar"
                            id="jumlahBayar"
                            min="0"
                            step="1"
                            required
                            oninput="hitungKembalian()"
                            placeholder="Masukkan uang dari pelanggan">
                    </div>

                    <div class="kasir-pos-form-group">
                        <label for="kembalianTampil">Kembalian</label>
                        <input type="text" id="kembalianTampil" value="Rp 0" readonly>
                    </div>

                    <button type="submit" class="kasir-pos-submit-btn">
                        ✓ Simpan Transaksi
                    </button>

                    <p class="kasir-pos-payment-note">
                        Pastikan barang, diskon, dan pembayaran sudah benar.
                    </p>
                </div>
            </form>
        </div>

    </div>
</div>

<script>
    let keranjang = [];

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function tambahBarang(id, nama, harga, stok) {
        let barang = keranjang.find(item => item.id === id);

        if (barang) {
            if (barang.jumlah >= stok) {
                alert('Jumlah barang melebihi stok tersedia!');
                return;
            }
            barang.jumlah++;
        } else {
            keranjang.push({
                id: id,
                nama: nama,
                harga: harga,
                stok: stok,
                jumlah: 1
            });
        }

        tampilkanKeranjang();
    }

    function ubahJumlah(id, jumlah) {
        let barang = keranjang.find(item => item.id === id);
        if (!barang) return;

        jumlah = parseInt(jumlah);

        if (isNaN(jumlah) || jumlah < 1) {
            barang.jumlah = 1;
        } else if (jumlah > barang.stok) {
            alert('Jumlah melebihi stok tersedia!');
            barang.jumlah = barang.stok;
        } else {
            barang.jumlah = jumlah;
        }

        tampilkanKeranjang();
    }

    function hapusBarang(id) {
        keranjang = keranjang.filter(item => item.id !== id);
        tampilkanKeranjang();
    }

    function tampilkanKeranjang() {
        let tbody = document.getElementById('keranjang');
        tbody.innerHTML = '';

        if (keranjang.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4">
                        <div class="kasir-empty">Belum ada barang dipilih.</div>
                    </td>
                </tr>
            `;
        }

        keranjang.forEach(item => {
            let subtotal = item.harga * item.jumlah;
            let tr = document.createElement('tr');

            let tdNama = document.createElement('td');
            tdNama.textContent = item.nama;

            let tdJumlah = document.createElement('td');

            let inputJumlah = document.createElement('input');
            inputJumlah.type = 'number';
            inputJumlah.min = 1;
            inputJumlah.max = item.stok;
            inputJumlah.value = item.jumlah;
            inputJumlah.className = 'kasir-pos-jumlah';

            inputJumlah.addEventListener('change', function () {
                ubahJumlah(item.id, this.value);
            });

            let inputProduk = document.createElement('input');
            inputProduk.type = 'hidden';
            inputProduk.name = 'produk_id[]';
            inputProduk.value = item.id;

            let inputJumlahHidden = document.createElement('input');
            inputJumlahHidden.type = 'hidden';
            inputJumlahHidden.name = 'jumlah[]';
            inputJumlahHidden.value = item.jumlah;

            tdJumlah.append(inputJumlah, inputProduk, inputJumlahHidden);

            let tdSubtotal = document.createElement('td');
            tdSubtotal.textContent = formatRupiah(subtotal);

            let tdAksi = document.createElement('td');
            let tombolHapus = document.createElement('button');
            tombolHapus.type = 'button';
            tombolHapus.className = 'kasir-pos-remove-btn';
            tombolHapus.textContent = 'Hapus';

            tombolHapus.addEventListener('click', function () {
                hapusBarang(item.id);
            });

            tdAksi.appendChild(tombolHapus);
            tr.append(tdNama, tdJumlah, tdSubtotal, tdAksi);
            tbody.appendChild(tr);
        });

        hitungTotal();
    }

    function hitungTotal() {
        let total = keranjang.reduce(
            (sum, item) => sum + (item.harga * item.jumlah), 0
        );

        let diskon = Number(document.getElementById('diskon').value) || 0;
        let totalBayar = Math.max(0, total - diskon);

        document.getElementById('totalTampil').value = formatRupiah(total);
        document.getElementById('totalBayarTampil').textContent =
            formatRupiah(totalBayar);

        hitungKembalian();
    }

    function hitungKembalian() {
        let total = keranjang.reduce(
            (sum, item) => sum + (item.harga * item.jumlah), 0
        );

        let diskon = Number(document.getElementById('diskon').value) || 0;
        let uang = Number(document.getElementById('jumlahBayar').value) || 0;

        let totalBayar = Math.max(0, total - diskon);
        let kembalian = Math.max(0, uang - totalBayar);

        document.getElementById('kembalianTampil').value =
            formatRupiah(kembalian);
    }

    document.getElementById('formPenjualan').addEventListener('submit', function (event) {
        if (keranjang.length === 0) {
            event.preventDefault();
            alert('Silakan pilih barang terlebih dahulu!');
            return;
        }

        let total = keranjang.reduce(
            (sum, item) => sum + (item.harga * item.jumlah), 0
        );

        let diskon = Number(document.getElementById('diskon').value) || 0;
        let uang = Number(document.getElementById('jumlahBayar').value) || 0;

        if (diskon > total) {
            event.preventDefault();
            alert('Diskon tidak boleh melebihi total harga!');
            return;
        }

        if (uang < total - diskon) {
            event.preventDefault();
            alert('Uang pembayaran masih kurang!');
        }
    });
</script>

@endsection
