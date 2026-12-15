<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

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
            ['code' => 'EQ-CAM-01', 'name' => 'Sony Alpha A7 IV', 'category' => 'Fotografi', 'total_stock' => 5, 'available_stock' => 3],
            ['code' => 'EQ-CAM-02', 'name' => 'Lensa FE 24-70mm GM', 'category' => 'Fotografi', 'total_stock' => 4, 'available_stock' => 3],
            ['code' => 'EQ-OFF-01', 'name' => 'Proyektor Epson EB-X500', 'category' => 'Alat Kantor', 'total_stock' => 8, 'available_stock' => 6],
            ['code' => 'EQ-OFF-02', 'name' => 'Laser Presenter Clicker', 'category' => 'Alat Kantor', 'total_stock' => 12, 'available_stock' => 11],
            ['code' => 'EQ-BOK-01', 'name' => 'Buku Clean Code - Robert C. Martin', 'category' => 'Buku', 'total_stock' => 10, 'available_stock' => 9],
            ['code' => 'EQ-BOK-02', 'name' => 'Buku Design Patterns (GoF)', 'category' => 'Buku', 'total_stock' => 6, 'available_stock' => 6],
        ];

        $seededItems = [];
        foreach ($items as $itemData) {
            $seededItems[$itemData['code']] = Item::updateOrCreate(
                ['code' => $itemData['code']],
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
            Peminjaman::updateOrCreate(
                ['transaction_code' => $trx['transaction_code']],
                $trx
            );
        }
    }
}
