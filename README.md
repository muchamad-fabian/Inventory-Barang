# Inventory-Barang
<p><b><i>Source Code Web Application Inventory Barang Di Bangun Menggunakan Php sebagai Backend Dan Admin Sb 2 Sebagai Frontend, Application ini di buat oleh Faiz Nurullah selaku diri saya sendiri,Sengaja saya open source karena hanya sebagai media belajar saja tidak untuk di perjualbelikan oleh pihak mana pun.</i></b><br></p>
<b><i>Fitur-Fitur Application:</i></b><br>
<b><i>-Sistem Login Sebagai Admin</i></b><br>
<b><i>-Create Data Produk Penjualan</i></b><br>
<b><i>-Edit Data Produk Penjualan</i></b><br>
<b><i>-Delete Data Produk Penjualan</i></b><br>
<b><i>Menginput Produk Terjual</i></b><br>
<b><i>Mengedit Produk Terjual</i></b><br>
<b><i>Menghapus Produk Terjual</i></b><br>
<b><i>Eksport Data Penjualan Ke Excel</i></b><br>
<b><i>-Pengecekan Doubel Data Produk</i></b><br>
<b><i>-Pengecekan Data Kosong</i></b><br>
<b><i>-Fitur Searching Data Produk</i></b><br>
<b><i>-Menghitung Keuntungan,Modal,Jumlah Stock Barang,Dan Jumlah Barang</i></b><br>


<b><i>Cara Menginstall:</i></b><br>
<b><i>-Kalian Hanya Tinggal Mengeskport file database.sql ke server kalian + Harus membuat 1 admin secara manual</i></b><br>

<img src="https://i.postimg.cc/hjWz5DMR/Admin-Dashboard.png">

## Unit Test Dan Integration Test Dengan PHPUnit

Project ini sudah disiapkan unit test dan integration test pada folder `tests`.

### Cakupan Unit Test

1. Login admin (validasi hash password dan username trim).
2. Dashboard summary (modal, revenue, stock, jumlah barang).
3. Data barang:
	- validasi input,
	- cek duplikasi,
	- gagal/sukses tambah data,
	- update data modal saat sukses.
4. Data penjualan:
	- validasi input,
	- cek produk tidak ditemukan,
	- cek stok tidak cukup,
	- alur transaksi sukses (commit),
	- alur transaksi gagal (rollback),
	- update data penjualan.
5. Ganti password:
	- password lama salah,
	- konfirmasi password tidak sama,
	- update password sukses.
6. Context topbar (fallback data default dan data dari repository).
7. Export laporan excel (render tabel export).
8. Router (dispatch route terdaftar dan 404 route tidak ditemukan).
9. Setting profile:
	- validasi id/nama,
	- validasi ekstensi file,
	- validasi folder target,
	- sukses update profile.

### Cakupan Integration Test

1. Alur auth + ganti password dengan repository PDO nyata (database test in-memory):
	- login awal sukses,
	- ganti password sukses,
	- login password lama gagal,
	- login password baru sukses.
2. Alur sales lintas fitur dengan repository + service nyata:
	- create product,
	- create sale,
	- stok berkurang,
	- revenue bertambah,
	- validasi sale gagal saat stok tidak cukup.
3. Integrasi dashboard + report export:
	- summary dashboard sesuai data transaksi,
	- output report excel berisi data transaksi yang sama.

File integration test:

1. `tests/Integration/AuthPasswordIntegrationTest.php`
2. `tests/Integration/SalesFlowIntegrationTest.php`
3. `tests/Integration/DashboardReportIntegrationTest.php`

### File Konfigurasi Test

1. `composer.json`
2. `phpunit.xml`
3. `tests/bootstrap.php`

### Cara Menjalankan Unit Test

1. Install dependency Composer:

```bash
composer install
```

2. Jalankan seluruh unit test:

```bash
composer test
```

2a. Jalankan hanya unit test:

```bash
vendor/bin/phpunit --configuration phpunit.xml tests/Unit
```

2b. Jalankan hanya integration test:

```bash
vendor/bin/phpunit --configuration phpunit.xml tests/Integration
```

3. Atau jalankan langsung dengan PHPUnit:

```bash
vendor/bin/phpunit --configuration phpunit.xml
```

4. Jalankan satu file test tertentu (contoh):

```bash
vendor/bin/phpunit tests/Unit/Service/SaleServiceTest.php
```

### Catatan Lingkungan

1. Gunakan PHP 8.0 atau lebih baru.
2. Pastikan Composer terpasang.
3. Jika ada error ekstensi PHP saat install PHPUnit, aktifkan ekstensi yang diminta oleh Composer/PHPUnit (misal: `mbstring`, `xml`, `dom`).
