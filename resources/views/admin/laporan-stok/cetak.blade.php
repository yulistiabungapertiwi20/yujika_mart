
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Laporan Stok | YUJIKA MART</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #26352c;
            background: #f4f7f5;
            margin: 0;
            padding: 25px;
        }

        .cetak-container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
        }

        .cetak-actions {
            max-width: 1200px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cetak {
            background: #238052;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-kembali {
            background: #64748b;
            color: white;
            padding: 10px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .header-laporan {
            text-align: center;
            border-bottom: 2px solid #238052;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header-laporan h1 {
            color: #174d36;
            margin: 0 0 8px;
            font-size: 25px;
        }

        .header-laporan p {
            margin: 4px 0;
            font-size: 13px;
        }

        .judul-laporan {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul-laporan h2 {
            font-size: 19px;
            margin-bottom: 5px;
        }

        .judul-laporan p {
            font-size: 13px;
            color: #666;
        }

        .ringkasan {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 25px;
        }

        .ringkasan-item {
            border: 1px solid #dce7df;
            padding: 15px;
            border-radius: 7px;
        }

        .ringkasan-item p {
            font-size: 12px;
            color: #777;
            margin: 0 0 8px;
        }

        .ringkasan-item h3 {
            font-size: 17px;
            color: #174d36;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        th, td {
            border: 1px solid #d8dfda;
            padding: 9px 7px;
            text-align: left;
        }

        th {
            background: #e8f2ec;
            color: #174d36;
            text-align: center;
        }

        td.angka {
            text-align: right;
            white-space: nowrap;
        }

        .status-minimum {
            color: #c0392b;
            font-weight: bold;
        }

        .status-aman {
            color: #238052;
            font-weight: bold;
        }

        .footer-laporan {
            margin-top: 35px;
            text-align: right;
            font-size: 12px;
        }

        @media print {
            @page {
                size: landscape;
                margin: 12mm;
            }

            body {
                background: white;
                padding: 0;
            }

            .cetak-actions {
                display: none;
            }

            .cetak-container {
                max-width: none;
                padding: 0;
                border-radius: 0;
            }

            .ringkasan {
                grid-template-columns: repeat(4, 1fr);
            }

            table {
                font-size: 9px;
            }

            th, td {
                padding: 6px 5px;
            }
        }
    </style>
</head>

<body>

    <div class="cetak-actions">
        <a href="{{ route('admin.laporan-stok.index', request()->query()) }}"
           class="btn-kembali">
            Kembali
        </a>

        <button onclick="window.print()" class="btn-cetak">
            Cetak Laporan
        </button>
    </div>

    <div class="cetak-container">

        <div class="header-laporan">
            <h1>YUJIKA MART</h1>
            <p>SISTEM INFORMASI PENJUALAN DAN PERSEDIAAN BARANG</p>
        </div>

        <div class="judul-laporan">
            <h2>LAPORAN PERSEDIAAN</h2>
            <p>
                Dicetak pada:
                {{ now()->translatedFormat('d F Y, H:i') }}
            </p>
        </div>

        <div class="ringkasan">

            <div class="ringkasan-item">
                <p>Total Jenis Produk</p>
                <h3>{{ number_format($totalJenisProduk, 0, ',', '.') }}</h3>
            </div>

            <div class="ringkasan-item">
                <p>Total Stok Barang</p>
                <h3>{{ number_format($totalStok, 0, ',', '.') }}</h3>
            </div>

            <div class="ringkasan-item">
                <p>Nilai Persediaan</p>
                <h3>Rp {{ number_format($totalNilaiPersediaan, 0, ',', '.') }}</h3>
            </div>

            <div class="ringkasan-item">
                <p>Produk Stok Minimum</p>
                <h3>{{ number_format($totalStokMinimum, 0, ',', '.') }}</h3>
            </div>

        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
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
                        <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $produk->supplier->nama_supplier ?? '-' }}</td>
                        <td class="angka">
                            {{ number_format($produk->stok, 0, ',', '.') }}
                            {{ $produk->satuan }}
                        </td>
                        <td class="angka">
                            {{ number_format($produk->stok_minimum, 0, ',', '.') }}
                        </td>
                        <td class="angka">
                            Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}
                        </td>
                        <td class="angka">
                            Rp {{ number_format($produk->stok * $produk->harga_beli, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($produk->stok <= $produk->stok_minimum)
                                <span class="status-minimum">Stok Minimum</span>
                            @else
                                <span class="status-aman">Stok Aman</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align:center;">
                            Tidak ada data stok barang.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer-laporan">
            <p>YUJIKA MART</p>
            <br><br>
            <p>Admin / Kepala Toko</p>
        </div>

    </div>

</body>
</html>
