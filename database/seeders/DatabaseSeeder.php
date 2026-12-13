<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Default
        $adminData = [
            'name' => 'Administrator EquipLend',
            'password' => Hash::make('admin123'),
        ];

        if (Schema::hasColumn('users', 'username')) {
            $adminData['username'] = 'admin';
        }

        if (Schema::hasColumn('users', 'role')) {
            $adminData['role'] = 'admin';
        }

        User::updateOrCreate(
            ['email' => 'admin@equiplend.com'],
            $adminData
        );

        // Katalog Barang Awal (Buku, Alat Kantor, Fotografi)
        if (Schema::hasTable('items')) {
            $items = [
                [
                    'kode_barang' => 'BRG-001',
                    'nama_barang' => 'Kamera DSLR Canon EOS 80D',
                    'kategori' => 'Fotografi',
                    'stok_total' => 4,
                    'stok_tersedia' => 4,
                    'kondisi' => 'Baik',
                    'deskripsi' => 'Kamera DSLR lengkap dengan lensa kit 18-55mm, baterai, dan tas kamera.',
                ],
                [
                    'kode_barang' => 'BRG-002',
                    'nama_barang' => 'Proyektor Epson EB-X500',
                    'kategori' => 'Alat Kantor',
                    'stok_total' => 6,
                    'stok_tersedia' => 6,
                    'kondisi' => 'Baik',
                    'deskripsi' => 'Proyektor XGA 3600 lumens lengkap dengan kabel HDMI dan tas.',
                ],
                [
                    'kode_barang' => 'BRG-003',
                    'nama_barang' => 'Buku Pemrograman Web Lanjut (Laravel & React)',
                    'kategori' => 'Buku',
                    'stok_total' => 10,
                    'stok_tersedia' => 10,
                    'kondisi' => 'Baik',
                    'deskripsi' => 'Buku referensi praktikum pengembangan aplikasi web modern.',
                ],
                [
                    'kode_barang' => 'BRG-004',
                    'nama_barang' => 'Tripod Kamera Takara ECO-193A',
                    'kategori' => 'Fotografi',
                    'stok_total' => 5,
                    'stok_tersedia' => 5,
                    'kondisi' => 'Baik',
                    'deskripsi' => 'Tripod aluminium ringan untuk dokumentasi foto dan video.',
                ],
                [
                    'kode_barang' => 'BRG-005',
                    'nama_barang' => 'Wireless Presenter Logitech R400',
                    'kategori' => 'Alat Kantor',
                    'stok_total' => 8,
                    'stok_tersedia' => 8,
                    'kondisi' => 'Baik',
                    'deskripsi' => 'Pointer presentasi nirkabel dengan laser merah.',
                ],
                [
                    'kode_barang' => 'BRG-006',
                    'nama_barang' => 'Buku Basis Data Relasional & PostgreSQL',
                    'kategori' => 'Buku',
                    'stok_total' => 7,
                    'stok_tersedia' => 7,
                    'kondisi' => 'Baik',
                    'deskripsi' => 'Panduan perancangan skema database dan optimasi query.',
                ],
            ];

            foreach ($items as $item) {
                Item::updateOrCreate(
                    ['kode_barang' => $item['kode_barang']],
                    $item
                );
            }
        }
    }
}