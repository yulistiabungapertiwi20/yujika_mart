# YUJIKA MART
### Sistem Informasi Penjualan dan Persediaan Barang Berbasis Web

<p align="center">
  <strong>Aplikasi Point of Sale (POS) dan Manajemen Persediaan Barang</strong>
</p>

## 1. Identitas Proyek

| Keterangan | Informasi |
|---|---|
| Nama Aplikasi | YUJIKA MART |
| Jenis Aplikasi | Sistem Informasi Penjualan dan Persediaan Barang |
| Mata Kuliah | Pemrograman Web |
| Framework | Laravel |
| Bahasa Pemrograman | PHP |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript, Blade |
| Versi Laravel | 13.44.1 |
| Versi PHP | 8.3.33 |
| Hosting | InfinityFree |

### Identitas Kelompok

| No. | Nama Anggota | NIM | Peran |
|---|---|---|---|
| 1. | Yulistia Bunga Peri=tiwi | 2024220013| Project Coordinator |
| 2. | Jechika Anatasya| 2024220002 | Backend / Database |
| 3. | Nuri Julia Batavia | 202422001| Frontend / UI |

## 2. Deskripsi Aplikasi

YUJIKA MART merupakan aplikasi berbasis web yang dirancang untuk membantu pengelolaan penjualan dan persediaan barang pada toko YUJIKA MART.

Aplikasi ini menyediakan sistem pengelolaan data barang, kategori, supplier, pencatatan stok masuk, stok keluar, transaksi penjualan, serta penyajian laporan. Dengan adanya aplikasi ini, proses pengelolaan persediaan dan pencatatan transaksi diharapkan menjadi lebih terstruktur, efektif, dan mudah dipantau.

Aplikasi memiliki dua jenis pengguna internal, yaitu Admin/Kepala Toko dan Kasir. Selain itu, tersedia halaman publik yang memungkinkan pengunjung melihat katalog produk tanpa harus melakukan login.

## 3. Tujuan Aplikasi

1. Membantu pengelolaan data barang dan kategori produk.
2. Mempermudah pencatatan barang masuk dan barang keluar.
3. Membantu proses transaksi penjualan melalui fitur kasir.
4. Mempermudah pemantauan jumlah persediaan barang.
5. Menyediakan laporan penjualan, pembelian, dan persediaan.
6. Membantu penyajian informasi produk kepada pengunjung melalui katalog publik.

## 4. Fitur Aplikasi

### A. Halaman Publik

- Halaman beranda YUJIKA MART.
- Menampilkan katalog produk.
- Menampilkan detail produk.
- Halaman tentang YUJIKA MART.
- Halaman kontak.
- Pengunjung dapat melihat produk tanpa akun pelanggan.

### B. Admin / Kepala Toko

- Login dan logout.
- Dashboard administrator.
- Manajemen data pengguna.
- Manajemen kategori barang.
- Manajemen data barang.
- Manajemen data supplier.
- Pencatatan stok masuk.
- Pencatatan stok keluar.
- Melihat informasi stok barang.
- Melihat riwayat transaksi.
- Laporan penjualan.
- Laporan pembelian.
- Laporan stok barang.
- Fitur pencarian dan filter laporan.
- Mencetak laporan.

### C. Kasir

- Login dan logout.
- Dashboard kasir.
- Melakukan transaksi penjualan.
- Mencetak struk penjualan.
- Melihat riwayat transaksi.
- Melihat informasi stok barang.

## 5. Hak Akses Pengguna

| Fitur | Admin / Kepala Toko | Kasir | Pengunjung |
|---|:---:|:---:|:---:|
| Dashboard | ✓ | ✓ | - |
| Data Pengguna | ✓ | - | - |
| Data Kategori | ✓ | - | - |
| Data Barang | ✓ | - | - |
| Data Supplier | ✓ | - | - |
| Stok Masuk | ✓ | - | - |
| Stok Keluar | ✓ | - | - |
| Transaksi Penjualan | - | ✓ | - |
| Riwayat Transaksi | ✓ | ✓ | - |
| Informasi Stok | ✓ | ✓ | - |
| Laporan Penjualan | ✓ | - | - |
| Laporan Pembelian | ✓ | - | - |
| Laporan Persediaan | ✓ | - | - |
| Katalog Produk | - | - | ✓ |
| Detail Produk | - | - | ✓ |

## 6. Teknologi yang Digunakan

Aplikasi YUJIKA MART dikembangkan menggunakan teknologi berikut:

- **Laravel 13** – Framework pengembangan aplikasi web.
- **PHP 8.3** – Bahasa pemrograman backend.
- **MySQL** – Sistem manajemen basis data.
- **Blade** – Template engine Laravel.
- **HTML5** – Struktur halaman web.
- **CSS3** – Pengaturan tampilan dan desain antarmuka.
- **JavaScript** – Interaksi pada halaman web.
- **Composer** – Pengelolaan dependensi PHP.
- **Git dan GitHub** – Pengelolaan versi dan penyimpanan source code.

## 7. Kebutuhan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

1. PHP versi 8.3 atau lebih baru yang kompatibel.
2. Composer.
3. MySQL atau MariaDB.
4. Web server lokal seperti Laragon atau XAMPP.
5. Git.
6. Visual Studio Code atau editor kode lainnya.
7. Browser seperti Google Chrome atau Microsoft Edge.

## 8. Cara Instalasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi pada komputer lokal.

### Langkah 1 – Clone Repository

Buka terminal atau Command Prompt, kemudian jalankan:

```bash
git clone https://github.com/USERNAME/NAMA-REPOSITORY.git
```

Masuk ke folder proyek:

```bash
cd NAMA-REPOSITORY
```

### Langkah 2 – Install Dependensi

Jalankan perintah:

```bash
composer install
```

### Langkah 3 – Konfigurasi Environment

Salin file konfigurasi contoh:

```bash
copy .env.example .env
```

Buka file `.env`, kemudian sesuaikan konfigurasi database:

```env
APP_NAME="YUJIKA MART"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=yujika_mart
DB_USERNAME=ISI_USERNAME_DATABASE
DB_PASSWORD=ISI_PASSWORD_DATABASE
```

Sesuaikan username dan password database dengan konfigurasi MySQL pada komputer masing-masing.

### Langkah 4 – Membuat Application Key

Jalankan:

```bash
php artisan key:generate
```

### Langkah 5 – Membuat Database

Buka phpMyAdmin, kemudian buat database dengan nama:

```text
yujika_mart
```

### Langkah 6 – Menjalankan Migration

Jalankan:

```bash
php artisan migrate
```

Jika proyek menyediakan seeder untuk data awal atau akun demonstrasi, jalankan juga:

```bash
php artisan db:seed
```

### Langkah 7 – Membuat Storage Link

Jalankan:

```bash
php artisan storage:link
```

### Langkah 8 – Menjalankan Aplikasi

Jalankan perintah:

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```

Untuk masuk ke halaman login pegawai:

```text
http://127.0.0.1:8000/login
```

## 9. Akun Demo Aplikasi

Aplikasi memiliki dua hak akses utama, yaitu Admin/Kepala Toko dan Kasir.

**Gunakan akun demonstrasi khusus untuk keperluan pengujian dan presentasi. Jangan memasukkan password akun produksi ke repository publik.**

| Role | Email / Username | Password |
|---|---|---|
| Admin / Kepala Toko | admin@yujikamart.com | AdminYujika123! |
| Kasir | jesika@gmail.com| jesika123 |

Halaman login:

https://yujikamart.site.je/login

Catatan: Pastikan kedua akun demonstrasi sudah dibuat dan dapat digunakan pada aplikasi yang dipublikasikan sebelum README dibagikan.

## 10. Link Aplikasi dan Repository

| Keterangan | Tautan |
|---|---|
| Website YUJIKA MART | https://yujikamart.site.je |
| Halaman Login Pegawai | https://yujikamart.site.je/login |
| GitHub Repository |https://github.com/yulistiabungapertiwi20/yujika_mart.git|

## 11. Struktur Umum Aplikasi

Berikut beberapa direktori penting dalam proyek Laravel:

```text
yujika_mart/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── public/
│   ├── css/
│   ├── images/
│   └── index.php
│
├── resources/
│   └── views/
│       ├── admin/
│       ├── kasir/
│       └── public/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 12. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan fitur aplikasi dapat berjalan sesuai kebutuhan.

Beberapa pengujian yang dilakukan meliputi:

1. Pengujian login menggunakan akun yang valid.
2. Pengujian penolakan login dengan kredensial yang salah.
3. Pengujian pembatasan hak akses Admin dan Kasir.
4. Pengujian tambah, tampil, ubah, dan hapus data.
5. Pengujian pencatatan stok masuk dan stok keluar.
6. Pengujian transaksi penjualan.
7. Pengujian pencarian dan filter data.
8. Pengujian laporan penjualan, pembelian, dan persediaan.
9. Pengujian cetak laporan dan struk.
10. Pengujian tampilan aplikasi pada desktop dan ponsel.

## 13. Keamanan Aplikasi

Beberapa hal yang perlu diperhatikan dalam penggunaan dan pengembangan aplikasi:

- Password pengguna disimpan menggunakan mekanisme hashing Laravel.
- Halaman internal dilindungi dengan autentikasi.
- Hak akses dibedakan berdasarkan role pengguna.
- Formulir menggunakan validasi input.
- Menggunakan perlindungan CSRF bawaan Laravel.
- File `.env` tidak disertakan dalam repository publik.
- Informasi password, token, dan konfigurasi rahasia tidak dibagikan secara terbuka.

## 14. Penutup

YUJIKA MART merupakan proyek aplikasi web yang dikembangkan untuk memenuhi tugas mata kuliah Pemrograman Web menggunakan framework Laravel.

Melalui aplikasi ini, diharapkan proses pengelolaan penjualan dan persediaan barang dapat dilakukan dengan lebih terstruktur serta memberikan kemudahan bagi Admin/Kepala Toko, Kasir, dan pengunjung dalam memperoleh informasi produk.

---

**YUJIKA MART – Sistem Informasi Penjualan dan Persediaan Barang Berbasis Web**

Dikembangkan sebagai proyek mata kuliah Pemrograman Web – Framework Laravel.