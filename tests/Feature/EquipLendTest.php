<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EquipLendTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'username' => 'admintest',
            'nim' => '2550081114',
            'email' => 'admin@test.unjani.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    private function createPeminjam(): User
    {
        return User::create([
            'name' => 'Peminjam Test',
            'username' => 'peminjamtest',
            'nim' => '2550081072',
            'email' => 'peminjam@test.unjani.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'peminjam',
        ]);
    }

    public function test_public_pages_and_katalog_filters_return_200(): void
    {
        Item::create([
            'kode_barang' => 'EQ-CAM-01',
            'nama_barang' => 'Sony Alpha A7 IV',
            'kategori' => 'Fotografi',
            'stok_total' => 5,
            'stok_tersedia' => 3,
        ]);

        Item::create([
            'kode_barang' => 'EQ-BOK-01',
            'nama_barang' => 'Buku Clean Code',
            'kategori' => 'Buku',
            'stok_total' => 2,
            'stok_tersedia' => 0,
        ]);

        $this->get('/')->assertOk()->assertSee('Sony Alpha A7 IV')->assertSee('Buku Clean Code');
        $this->get('/?kategori=Fotografi')->assertOk()->assertSee('Sony Alpha A7 IV')->assertDontSee('Buku Clean Code');
        $this->get('/?status=Tersedia')->assertOk()->assertSee('Sony Alpha A7 IV')->assertDontSee('Buku Clean Code');
        $this->get('/?q=Clean')->assertOk()->assertSee('Buku Clean Code')->assertDontSee('Sony Alpha A7 IV');
        $this->get('/about')->assertOk()->assertSee('/api/v1/login');
        $this->get('/login')->assertOk()->assertSee('Masuk ke EquipLend');
        $this->get('/register')->assertOk()->assertSee('Buat akun EquipLend');
    }

    public function test_auth_login_register_and_logout(): void
    {
        $admin = $this->createAdmin();
        $peminjam = $this->createPeminjam();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));
        $this->post('/logout')->assertRedirect(route('katalog'));

        $this->post('/login', [
            'email' => $peminjam->username,
            'password' => 'password123',
        ])->assertRedirect(route('katalog'));
        $this->post('/logout')->assertRedirect(route('katalog'));

        $this->post('/register', [
            'name' => 'User Baru',
            'username' => 'userbaru',
            'email' => 'baru@test.example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('katalog'));

        $this->assertDatabaseHas('users', ['email' => 'baru@test.example.com', 'role' => 'peminjam']);
    }

    public function test_dashboard_renders_for_both_roles(): void
    {
        $admin = $this->createAdmin();
        $peminjam = $this->createPeminjam();

        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Total Transaksi Peminjaman Tercatat');
        $this->actingAs($peminjam)->get('/dashboard')->assertOk()->assertSee('Dashboard Saya');
    }

    public function test_item_crud_and_role_restriction(): void
    {
        $admin = $this->createAdmin();
        $peminjam = $this->createPeminjam();

        $this->actingAs($peminjam)->post('/items', [
            'kode_barang' => 'EQ-TST-01',
            'nama_barang' => 'Tripod',
            'kategori' => 'Fotografi',
            'stok_total' => 2,
        ])->assertSessionHas('error');
        $this->assertDatabaseMissing('items', ['kode_barang' => 'EQ-TST-01']);

        $this->actingAs($admin)->post('/items', [
            'kode_barang' => 'EQ-TST-01',
            'nama_barang' => 'Tripod',
            'kategori' => 'Fotografi',
            'stok_total' => 4,
        ])->assertSessionHas('success');

        $item = Item::where('kode_barang', 'EQ-TST-01')->firstOrFail();

        $this->actingAs($admin)->put("/items/{$item->id}", [
            'kode_barang' => 'EQ-TST-01',
            'nama_barang' => 'Tripod Pro',
            'kategori' => 'Fotografi',
            'stok_total' => 5,
            'stok_tersedia' => 5,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('items', ['id' => $item->id, 'nama_barang' => 'Tripod Pro']);

        $this->actingAs($admin)->delete("/items/{$item->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_borrowing_workflow_updates_stock_and_authorization(): void
    {
        $admin = $this->createAdmin();
        $peminjam = $this->createPeminjam();
        $otherUser = User::create([
            'name' => 'User Lain',
            'username' => 'userlain',
            'email' => 'lain@test.unjani.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'peminjam',
        ]);

        $item = Item::create([
            'kode_barang' => 'EQ-CAM-01',
            'nama_barang' => 'Sony Alpha A7 IV',
            'kategori' => 'Fotografi',
            'stok_total' => 5,
            'stok_tersedia' => 5,
        ]);

        $this->actingAs($peminjam)->get('/peminjaman/create')->assertOk()->assertSee('Ajukan Peminjaman Barang');

        $this->actingAs($peminjam)->post('/peminjaman', [
            'item_id' => $item->id,
            'quantity' => 2,
            'borrow_date' => now()->toDateString(),
            'due_date' => now()->addDays(3)->toDateString(),
        ])->assertRedirect();

        $trx = Peminjaman::firstOrFail();
        $this->assertEquals('pending', $trx->status);
        $this->assertEquals(5, $item->fresh()->stok_tersedia);

        $this->actingAs($peminjam)->get("/peminjaman/{$trx->id}")
            ->assertOk()
            ->assertSee($trx->transaction_code)
            ->assertSee('Bukti Pengajuan Peminjaman')
            ->assertSee('Menunggu persetujuan')
            ->assertDontSee('Belum dikembalikan')
            ->assertDontSee('Cetak Nota');
        $this->actingAs($otherUser)->get("/peminjaman/{$trx->id}")->assertForbidden();

        // Approve -> stock decrements
        $this->actingAs($admin)->patch("/peminjaman/{$trx->id}/status", [
            'status' => 'approved',
        ])->assertSessionHas('success');
        $this->assertEquals(3, $item->fresh()->stok_tersedia);

        // Handover (borrowed) -> stock stays 3 and official receipt becomes printable
        $this->actingAs($admin)->patch("/peminjaman/{$trx->id}/status", [
            'status' => 'borrowed',
        ])->assertSessionHas('success');
        $this->assertEquals(3, $item->fresh()->stok_tersedia);
        $this->actingAs($peminjam)->get("/peminjaman/{$trx->id}")
            ->assertOk()
            ->assertSee('Nota Peminjaman Peralatan')
            ->assertSee('Belum dikembalikan')
            ->assertSee('Cetak Nota');

        // Return -> stock restores to 5
        $this->actingAs($admin)->patch("/peminjaman/{$trx->id}/status", [
            'status' => 'returned',
            'return_condition' => 'baik',
        ])->assertSessionHas('success');
        $this->assertEquals(5, $item->fresh()->stok_tersedia);
        $this->assertEquals('baik', $trx->fresh()->return_condition);
    }

    public function test_users_management_and_profile_update(): void
    {
        $admin = $this->createAdmin();
        $peminjam = $this->createPeminjam();

        $this->actingAs($peminjam)->get('/users')->assertForbidden();
        $this->actingAs($admin)->get('/users')->assertOk()->assertSee($peminjam->email);

        $this->actingAs($admin)->patch("/users/{$peminjam->id}/role", [
            'role' => 'admin',
        ])->assertSessionHas('success');
        $this->assertEquals('admin', $peminjam->fresh()->role);

        $this->actingAs($peminjam)->put('/profile', [
            'name' => 'Peminjam Updated',
            'username' => 'peminjamupdated',
            'email' => 'peminjam@test.unjani.ac.id',
        ])->assertSessionHas('success');
        $this->assertEquals('Peminjam Updated', $peminjam->fresh()->name);
    }

    public function test_rest_api_endpoints_and_patch_status(): void
    {
        $admin = $this->createAdmin();
        $item = Item::create([
            'kode_barang' => 'EQ-OFF-01',
            'nama_barang' => 'Proyektor Epson EB-X500',
            'kategori' => 'Alat Kantor',
            'stok_total' => 4,
            'stok_tersedia' => 4,
        ]);

        $loginRes = $this->postJson('/api/v1/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['access_token', 'token_type', 'user']);

        $token = $loginRes->json('access_token');

        $this->withToken($token)->getJson('/api/v1/items')
            ->assertOk()
            ->assertJsonFragment(['kode_barang' => 'EQ-OFF-01']);

        $createRes = $this->withToken($token)->postJson('/api/v1/borrowings', [
            'item_id' => $item->id,
            'quantity' => 1,
            'borrow_date' => now()->toDateString(),
            'due_date' => now()->addDays(2)->toDateString(),
        ])->assertCreated();

        $borrowingId = $createRes->json('data.id');

        // Verify PATCH works (in addition to PUT)
        $this->withToken($token)->patchJson("/api/v1/borrowings/{$borrowingId}/status", [
            'status' => 'approved',
        ])->assertOk()->assertJsonPath('data.status', 'approved');

        $this->assertEquals(3, $item->fresh()->stok_tersedia);
    }
}
