<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\LoanService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminGiya = User::updateOrCreate(
            ['email' => 'giya.cania@unjani.ac.id'],
            [
                'name' => 'Giya Cania Manggara',
                'username' => 'giya',
                'nim' => '2550081114',
                'role' => 'admin',
                'password' => Hash::make('kelompok3unjani'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'fawaz@unjani.ac.id'],
            [
                'name' => 'Mochamad Fawaz Rizqi Wardana',
                'username' => 'fawaz',
                'nim' => '2550081108',
                'role' => 'admin',
                'password' => Hash::make('kelompok3unjani'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'hafiz@unjani.ac.id'],
            [
                'name' => 'Muhammad Hafiz Firasyan',
                'username' => 'hafiz',
                'nim' => '2550081097',
                'role' => 'admin',
                'password' => Hash::make('kelompok3unjani'),
            ]
        );

        $peminjamAnisa = User::updateOrCreate(
            ['email' => 'anisa@unjani.ac.id'],
            [
                'name' => 'Anisa Syawal Lina',
                'username' => 'anisa',
                'nim' => '2550081072',
                'role' => 'peminjam',
                'password' => Hash::make('kelompok3unjani'),
            ]
        );

        $items = [
            ['kode_barang' => 'EQ-CAM-01', 'nama_barang' => 'Sony Alpha A7 IV', 'kategori' => 'Fotografi', 'stok_total' => 5, 'stok_tersedia' => 3],
            ['kode_barang' => 'EQ-CAM-02', 'nama_barang' => 'Lensa FE 24-70mm GM', 'kategori' => 'Fotografi', 'stok_total' => 4, 'stok_tersedia' => 3],
            ['kode_barang' => 'EQ-OFF-01', 'nama_barang' => 'Proyektor Epson EB-X500', 'kategori' => 'Alat Kantor', 'stok_total' => 8, 'stok_tersedia' => 6],
            ['kode_barang' => 'EQ-OFF-02', 'nama_barang' => 'Laser Presenter Clicker', 'kategori' => 'Alat Kantor', 'stok_total' => 12, 'stok_tersedia' => 11],
            ['kode_barang' => 'EQ-BOK-01', 'nama_barang' => 'Buku Clean Code - Robert C. Martin', 'kategori' => 'Buku', 'stok_total' => 10, 'stok_tersedia' => 9],
            ['kode_barang' => 'EQ-BOK-02', 'nama_barang' => 'Buku Design Patterns (GoF)', 'kategori' => 'Buku', 'stok_total' => 6, 'stok_tersedia' => 6],
        ];

        $seededItems = [];
        foreach ($items as $itemData) {
            $seededItems[$itemData['kode_barang']] = Item::updateOrCreate(
                ['kode_barang' => $itemData['kode_barang']],
                $itemData
            );
        }

        $transactions = [
            [
                'transaction_code' => 'TRX-001',
                'user_id' => $peminjamAnisa->id,
                'item_id' => $seededItems['EQ-CAM-01']->id,
                'quantity' => 1,
                'borrow_date' => now()->subDays(2)->toDateString(),
                'due_date' => now()->addDays(3)->toDateString(),
                'return_date' => null,
                'status' => 'borrowed',
                'return_condition' => null,
            ],
            [
                'transaction_code' => 'TRX-002',
                'user_id' => $peminjamAnisa->id,
                'item_id' => $seededItems['EQ-OFF-01']->id,
                'quantity' => 1,
                'borrow_date' => now()->toDateString(),
                'due_date' => now()->addDays(4)->toDateString(),
                'return_date' => null,
                'status' => 'pending',
                'return_condition' => null,
            ],
            [
                'transaction_code' => 'TRX-003',
                'user_id' => $peminjamAnisa->id,
                'item_id' => $seededItems['EQ-BOK-01']->id,
                'quantity' => 1,
                'borrow_date' => now()->subDays(7)->toDateString(),
                'due_date' => now()->subDays(1)->toDateString(),
                'return_date' => null,
                'status' => 'borrowed',
                'return_condition' => null,
            ],
            [
                'transaction_code' => 'TRX-004',
                'user_id' => $adminGiya->id,
                'item_id' => $seededItems['EQ-CAM-02']->id,
                'quantity' => 1,
                'borrow_date' => now()->toDateString(),
                'due_date' => now()->addDays(5)->toDateString(),
                'return_date' => null,
                'status' => 'approved',
                'return_condition' => null,
            ],
            [
                'transaction_code' => 'TRX-005',
                'user_id' => $peminjamAnisa->id,
                'item_id' => $seededItems['EQ-OFF-02']->id,
                'quantity' => 1,
                'borrow_date' => now()->subDays(10)->toDateString(),
                'due_date' => now()->subDays(5)->toDateString(),
                'return_date' => now()->subDays(6)->toDateString(),
                'status' => 'returned',
                'return_condition' => 'baik',
            ],
        ];

        foreach ($transactions as $trx) {
            $loan = Peminjaman::updateOrCreate(
                ['transaction_code' => $trx['transaction_code']],
                $trx
            );
            if ($loan->status === 'returned') {
                $loan->pengembalian()->updateOrCreate([], ['baik' => $loan->quantity, 'rusak' => 0, 'hilang' => 0]);
            }
        }
        foreach ($seededItems as $item) {
            app(LoanService::class)->refreshStock($item);
        }
    }
}
