# Belajar EquipLend untuk demo tugas besar

## 1. Ikuti satu transaksi

Bayangkan kamu meminjam dua dari tiga kamera. Sebelum membaca kode, coba tebak kapan stok berubah.

| Langkah | Layar dan hasil | Bagian kode yang perlu dibuka |
| --- | --- | --- |
| 1 | Tamu mengisi tanggal di katalog. Sistem menghitung stok sepanjang periode. | [KatalogController](../app/Http/Controllers/KatalogController.php) |
| 2 | Peminjam masuk dan memilih kamera. Ketika tanggal berubah, JavaScript meminta data /ketersediaan. | [Form Blade](../resources/views/peminjaman/create.blade.php) |
| 3 | Klik Kirim. Laravel mencocokkan POST /peminjaman dengan controller. Middleware auth memeriksa login. | [Rute web](../routes/web.php) |
| 4 | Periksa jumlah minimal satu, ID barang dan urutan tanggal. | [StoreLoanRequest](../app/Http/Requests/StoreLoanRequest.php) |
| 5 | Controller memanggil submit. Eloquent menyimpan status pending dan kode transaksi. Stok masih tiga. | [PeminjamanController](../app/Http/Controllers/PeminjamanController.php) dan [LoanService](../app/Services/LoanService.php) |
| 6 | Admin menyetujui. Sistem mengecek stok lagi. Tersisa satu pada periode ini. Penyerahan mengubah status tanpa memotong stok dua kali. | Metode change dan peak di LoanService |
| 7 | Satu baik dan satu rusak. Tersedia dua. Admin bisa memulihkan unit ketiga setelah perbaikan. | [Pengembalian](../app/Models/Pengembalian.php) dan [InventoryController](../app/Http/Controllers/InventoryController.php) |
| 8 | Buka nota, laporan, dan riwayat. Cocokkan kode, tanggal dan kondisi. | [Nota](../resources/views/peminjaman/show.blade.php) dan [Laporan](../resources/views/report.blade.php) |

**Latihan sederhana**. Tempatkan dua jendela berdampingan. Masuk sebagai admin di satu profil dan peminjam di profil lain. Gunakan barang demo dengan tiga unit. Setelah tiap tindakan, jelaskan perubahan status dan stok sebelum memuat ulang halaman lainnya.

## 2. Diagram aktivitas

```mermaid
flowchart TD
    A[Pilih barang dan tanggal] --> B{Stok cukup?}
    B -->|Tidak| A
    B -->|Ya| C[Pending]
    C -->|Peminjam membatalkan| X[Arsip]
    C -->|Admin menolak dengan alasan| D[Rejected]
    C -->|Admin memeriksa ulang stok| E[Approved]
    E -->|Batal sebelum diserahkan| D
    E -->|Serah terima sesuai tanggal| F[Borrowed]
    F -->|Catat baik, rusak, hilang| G[Returned]
    G --> H[Hitung ulang stok]
```

Terlambat adalah indikator saat status borrowed dan tenggat lebih awal dari hari ini. Pada pukul 23.59 di hari tenggat, transaksi masih tepat waktu. Bila terlambat, unit tetap dihitung terpakai sampai pengembalian dicatat.

## 3. Relasi data

```mermaid
erDiagram
    USERS ||--o{ PEMINJAMAN : mengajukan
    CATEGORIES ||--o{ ITEMS : mengelompokkan
    ITEMS ||--o{ PEMINJAMAN : dipinjam
    PEMINJAMAN ||--o| PENGEMBALIAN : memiliki
```

Satu transaksi mencatat satu jenis barang dengan quantity satu atau lebih. Foreign key pengembalian.peminjaman_id dibuat unik agar setiap transaksi hanya memiliki satu rekap pengembalian. Semua unit pada transaksi harus diselesaikan bersamaan. Kolom items.kategori tetap ada untuk kompatibilitas aplikasi lama dan disinkronkan dengan categories. Soft delete mengisi deleted_at sehingga riwayat pengguna yang diarsipkan masih bisa dibaca admin.

## 4. Bagaimana menghitung stok?

Misalkan pada Senin dua kamera dipesan. Pada Rabu dua kamera lain dipesan. Jika total tiga kamera, masih ada satu unit yang dapat dipinjam dari Senin sampai Rabu. Dua pesanan tadi tidak terjadi bersamaan.

Metode peak menambahkan jumlah pada tanggal mulai dan menguranginya sehari setelah tenggat. Perubahan diurutkan berdasarkan tanggal lalu dijumlahkan sambil menyimpan angka tertinggi. Angka itulah kebutuhan maksimum pada satu waktu.

**Stok periode** = total − rusak − hilang − perlu verifikasi − pemakaian tertinggi selama periode. Hasil terendah adalah nol. Stok umum disimpan saat inventaris atau transaksi berubah dan mempertimbangkan puncak reservasi aktif. Katalog dengan tanggal menghitung ulang untuk periode pilihan. Jika ada keterlambatan atau kerusakan setelah reservasi, penyerahan berikutnya diperiksa lagi.

## 5. Pertanyaan latihan

- **Mengapa pending belum memotong stok?** Admin belum menyetujui permintaan. Dua pengajuan bisa masuk. Saat salah satunya disetujui, pengajuan lain harus melewati pengecekan lagi.
- **Apa kegunaan transaksi database?** Agar penyimpanan status, rincian pengembalian dan stok berhasil bersama atau dibatalkan bersama. lockForUpdate meminta kunci baris pada mesin yang mendukungnya. SQLite mengatur penulisan secara berbeda dari MySQL. Tes pengajuan bersaing berjalan berurutan.
- **Apa bedanya web dan API?** Web memakai sesi dan mengembalikan halaman atau redirect. API memakai token dan JSON. Keduanya memanggil LoanService sehingga aturan stok tetap sama.
- **Kenapa peminjam tidak bisa melihat nota temannya meski tahu URL?** Controller memeriksa apakah pengguna adalah admin atau pemilik transaksi. QR hanya memuat URL.
- **Mengapa validasi server diperlukan jika form sudah punya batas jumlah?** Data dapat berubah setelah halaman dibuka. Server mengecek ulang stok dan izin saat menyimpan.

## 6. Jadwal latihan dua minggu

| Hari | Latihan | Target tanpa melihat catatan |
| --- | --- | --- |
| 1–2 | Jalankan aplikasi, ikuti satu rute dan gambar ERD | Jelaskan MVC dan relasi |
| 3–4 | Uji login dua role dan CRUD kategori serta barang | Jelaskan batas akses |
| 5–6 | Coba dua pengajuan bertumpang tindih dan dua yang berbeda tanggal | Hitung stok di kertas |
| 7–8 | Uji rusak, hilang, pulih, terlambat dan ditolak | Jelaskan status dan pengembalian |
| 9–10 | Coba API di Postman dan baca hasil tes | Jelaskan JSON, token dan kode HTTP |
| 11–12 | Tinjau grafik, laporan, nota dan tampilan ponsel | Cocokkan angka dengan transaksi |
| 13–14 | Rekam simulasi demo selama lima menit, perbaiki temuan, cadangkan proyek | Presentasi dan tanya jawab |

Untuk latihan pertama, buka [WorkflowTest](../tests/Feature/WorkflowTest.php) dan cari test_returns_and_recovery. Bandingkan setiap assert dengan tindakan yang kamu lakukan di layar.
