# EquipLend

Aplikasi peminjaman peralatan kampus untuk tugas besar Pemrograman Web Lanjut. Laravel 13 menangani halaman Blade dan REST API v1. Keduanya menggunakan aturan peminjaman yang sama.

**Mulai belajar** lewat [alur kode dan latihan presentasi](dokumentasi/panduan-belajar.md). Untuk mencoba API, impor [koleksi Postman](dokumentasi/EquipLend.postman_collection.json).

## Menjalankan proyek

Gunakan PHP 8.3 atau lebih baru dengan PDO SQLite, Composer, Node.js yang kompatibel dengan Vite 8, dan npm. Perintah berikut memakai PowerShell di folder proyek.

```powershell
composer install
if (!(Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}
npm.cmd ci
npm.cmd run build
php artisan migrate
php artisan serve
```

Pastikan `DB_CONNECTION=sqlite` di .env. Zona waktu bawaan adalah Asia/Jakarta dan dapat diatur melalui APP_TIMEZONE. Jika memakai database lain, sesuaikan .env sebelum migrasi. Cadangkan database lama sebelum memperbarui skema. Jalankan `php artisan db:seed` hanya pada database demo baru karena seeder bisa memperbarui akun dan barang contoh. Jangan menjalankan migrate:fresh pada data yang ingin disimpan.

Buka [katalog lokal](http://127.0.0.1:8000). Setelah instalasi pertama, cukup jalankan `php artisan serve`. Untuk mengubah gaya atau JavaScript, jalankan `npm.cmd run dev` di terminal lain atau ulangi build. Foto unggahan dilayani melalui rute /foto sehingga tidak perlu membuat symlink.

## Menu dan peran

| Peran | Akses |
| --- | --- |
| Tamu | Katalog, pencarian, tanggal, login, pendaftaran dan halaman tim |
| Peminjam | Pengajuan dan pembatalan pending, bukti, riwayat sendiri, profil, kalender dan notifikasi |
| Admin | Inventaris, persetujuan, serah terima, pemulihan stok, kategori, akun, laporan dan kalender semua transaksi |

Menu **Kategori & kondisi** menampung unit rusak, hilang, dan selisih stok lama yang perlu diverifikasi. Pulihkan hanya unit yang sudah diperiksa dan layak dipakai. Kolom stok total mencakup semua unit yang tercatat, termasuk yang hilang.

Menu **Laporan** memfilter tanggal mulai pinjam, termasuk kedua batas periode. Terapkan filter sebelum mengunduh Excel. Untuk PDF pilih Cetak lalu Simpan sebagai PDF di browser. QR pada nota membuka halaman transaksi dengan pemeriksaan izin. Alamat 127.0.0.1 hanya berfungsi di perangkat yang menjalankan server.

## Pengujian

```powershell
php artisan test
php artisan route:list --except-vendor
```

PHPUnit menggunakan SQLite di memori sesuai phpunit.xml. Tes ada di [EquipLendTest](tests/Feature/EquipLendTest.php) dan [WorkflowTest](tests/Feature/WorkflowTest.php). Pastikan aset Vite sudah dibangun sebelum menjalankan tes halaman. Uji juga tampilan ponsel dan hasil cetak pada perangkat presentasi.

## API

Awalan endpoint adalah `/api/v1`. Login dan register menghasilkan token Sanctum. Permintaan berikutnya memakai header `Accept: application/json` dan `Authorization: Bearer <token>`.

1. Impor koleksi ke Postman. Isi email atau username di variabel email, serta password akun demo di nilai lokal. Jangan bagikan token atau kata sandi.
2. Jalankan Masuk, lalu Daftar barang. Isi itemId dengan ID angka barang demo, quantity, mulai dan akhir dalam format YYYY-MM-DD.
3. Jalankan Ajukan peminjaman. Koleksi menyimpan loanId. Masuk lagi sebagai admin untuk persetujuan, penyerahan, dan pengembalian. Untuk demo pada hari yang sama, gunakan tanggal mulai hari ini.
4. Pilih satu skenario pengembalian. Gunakan return_condition jika seluruh unit sama atau isi jumlah baik, rusak, hilang jika campuran. Penolakan membutuhkan alasan.
5. Jalankan Keluar. Gunakan permintaan edit dan hapus hanya pada data uji yang sesuai. Jangan menjalankan seluruh koleksi sekaligus karena skenarionya bercabang.

Daftar lengkap endpoint ada di [routes/api.php](routes/api.php). HTTP 401 berarti sesi API belum valid, 403 berarti akses ditolak, dan 422 berarti ada input atau proses yang tidak valid.
