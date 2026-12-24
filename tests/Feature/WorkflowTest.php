<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $member;

    private Item $item;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(today()->setTime(12, 0));
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->member = User::factory()->create();
        $this->item = Item::create(['kode_barang' => 'CAM', 'nama_barang' => 'Kamera', 'kategori' => 'Studio', 'stok_total' => 3, 'stok_tersedia' => 3]);
    }

    private function requestLoan(int $from = 0, int $until = 1): Peminjaman
    {
        $this->actingAs($this->member)->post('/peminjaman', [
            'item_id' => $this->item->id, 'quantity' => 2,
            'borrow_date' => today()->addDays($from)->toDateString(),
            'due_date' => today()->addDays($until)->toDateString(),
        ])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->actingAs($this->admin);

        return Peminjaman::latest('id')->firstOrFail();
    }

    private function setStatus(Peminjaman $loan, string $status, array $fields = [])
    {
        return $this->patch("/peminjaman/$loan->id/status", ['status' => $status] + $fields);
    }

    public function test_admin_actions_follow_status_and_keep_archiving_on_the_detail_page(): void
    {
        $loan = $this->requestLoan();
        $this->get('/peminjaman')->assertOk()
            ->assertSee('Setujui')->assertSee('Tolak pengajuan')
            ->assertSee('id="reject-'.$loan->id.'"', false)
            ->assertDontSee('Arsipkan pengajuan');
        $this->get("/peminjaman/$loan->id")->assertOk()->assertSee('Arsipkan pengajuan');
        $this->setStatus($loan, 'rejected', ['alasan' => '   '])->assertSessionHasErrors('alasan');
        $this->setStatus($loan, 'approved')->assertSessionHas('success');
        $this->get('/peminjaman')->assertOk()->assertSee('Serahkan')
            ->assertSee('Batalkan persetujuan')->assertDontSee('Tolak pengajuan');
        $this->setStatus($loan, 'borrowed')->assertSessionHas('success');
        $this->get('/peminjaman')->assertOk()->assertSee('Catat pengembalian')
            ->assertDontSee('Batalkan persetujuan');
        $this->actingAs($this->member)->get("/peminjaman/$loan->id")
            ->assertOk()->assertDontSee('data-loan-dialog');
    }

    public static function conditions(): array
    {
        return [[2, 0, 0], [0, 2, 0], [0, 0, 2], [1, 0, 1], [0, 1, 1]];
    }

    #[DataProvider('conditions')]
    public function test_returns_and_recovery(int $baik, int $rusak, int $hilang): void
    {
        $loan = $this->requestLoan();
        $this->setStatus($loan, 'approved')->assertSessionHas('success');
        $this->setStatus($loan, 'borrowed')->assertSessionHas('success');
        $this->setStatus($loan, 'returned', ['baik' => 3])->assertSessionHasErrors('baik');
        $this->assertSame(1, $this->item->fresh()->stok_tersedia);
        $this->patchJson("/api/v1/borrowings/$loan->id/status", ['status' => 'returned'] + compact('baik', 'rusak', 'hilang'))->assertOk()->assertJsonPath('data.pengembalian.hilang', $hilang);
        $this->assertDatabaseHas('items', ['stok_tersedia' => 1 + $baik, 'stok_rusak' => $rusak, 'stok_hilang' => $hilang]);
        $this->setStatus($loan, 'returned', ['baik' => 2])->assertSessionHasErrors('status');
        $this->get("/peminjaman/$loan->id")->assertOk()->assertSee("Rusak $rusak");
        foreach (['stok_rusak' => $rusak, 'stok_hilang' => $hilang] as $jenis => $jumlah) {
            if ($jumlah) {
                $this->post('/pemulihan/'.$this->item->id, compact('jenis', 'jumlah'))->assertSessionHas('success');
            }
        }
        $this->assertSame(3, $this->item->fresh()->stok_tersedia);
    }

    public function test_dates_competing_requests_and_permissions(): void
    {
        $a = $this->requestLoan();
        $b = $this->requestLoan(1, 2);
        $this->setStatus($a, 'returned', ['baik' => 2])->assertSessionHasErrors('status');
        $this->setStatus($a, 'approved')->assertSessionHas('success');
        $this->setStatus($b, 'approved')->assertSessionHasErrors('status');
        $c = $this->requestLoan(2, 3);
        $this->setStatus($c, 'approved')->assertSessionHas('success');
        $this->setStatus($c, 'borrowed')->assertSessionHasErrors('status');
        $this->assertEquals(1, $this->item->fresh()->stok_tersedia);
        $dates = ['borrow_date' => today()->addDays(4)->toDateString(), 'due_date' => today()->addDays(5)->toDateString()];
        $this->getJson('/ketersediaan?'.http_build_query($dates))->assertOk()->assertJsonPath((string) $this->item->id, 3);
        $this->get('/?'.http_build_query($dates))->assertOk()->assertSee('Kamera');
        $this->setStatus($b, 'rejected')->assertSessionHasErrors('alasan');
        $this->setStatus($b, 'rejected', ['alasan' => 'Jadwal bentrok'])->assertSessionHas('success');
        $this->actingAs($this->member)->get('/notifikasi')->assertOk()->assertSee('Jadwal bentrok');
        $this->get('/laporan')->assertForbidden();
        $this->get('/kategori')->assertForbidden();
        $this->patchJson("/api/v1/borrowings/$a->id/status", ['status' => 'borrowed'])->assertForbidden();
        $this->actingAs(User::factory()->create())->get("/peminjaman/$a->id")->assertForbidden();
        $this->get('/kalender')->assertOk()->assertDontSee('Kamera');
    }

    public function test_due_date_and_archiving(): void
    {
        $loan = $this->requestLoan(0, 0);
        $this->setStatus($loan, 'approved')->assertSessionHas('success');
        $this->setStatus($loan, 'borrowed')->assertSessionHas('success');
        $this->travelTo(today()->setTime(23, 59));
        $this->getJson('/api/v1/borrowings')->assertJsonPath('data.0.is_overdue', false);
        $this->get('/peminjaman?status=overdue')->assertOk()->assertDontSee($loan->transaction_code);
        $this->travel(2)->minutes();
        $this->getJson('/api/v1/borrowings')->assertJsonPath('data.0.is_overdue', true);
        $this->get('/peminjaman?status=overdue')->assertOk()->assertSee($loan->transaction_code);
        $this->delete('/users/'.$this->member->id)->assertSessionHas('error');
        $this->setStatus($loan, 'returned', ['return_condition' => 'baik'])->assertSessionHas('success');
        $this->delete('/users/'.$this->member->id)->assertSessionHas('success');
        $this->assertSoftDeleted($this->member);
        $this->get("/peminjaman/$loan->id")->assertOk()->assertSee($this->member->name);
    }

    public function test_admin_pages_and_inventory(): void
    {
        $loan = $this->requestLoan();
        $this->setStatus($loan, 'approved')->assertSessionHas('success');
        $this->putJson('/api/v1/items/'.$this->item->id, ['stok_total' => 1])->assertUnprocessable();
        foreach (['/laporan', '/kategori', '/kalender', '/dashboard', '/items', '/peminjaman', '/notifikasi'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->put('/kategori/'.$this->item->category_id, ['name' => 'Multimedia'])->assertSessionHas('success');
        $this->assertEquals('Multimedia', $this->item->fresh()->kategori);
        $this->delete('/kategori/'.$this->item->category_id)->assertSessionHas('error');
        Storage::fake('public');
        $photo = UploadedFile::fake()->createWithContent('kamera.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));
        $this->post('/items/'.$this->item->id,['_method' => 'PUT', 'photo' => $photo])->assertSessionHas('success');
        $this->get($this->item->fresh()->image_url)->assertOk();
    }

    public function test_late_return_blocks_handover_and_admin_can_release_reservation(): void
    {
        $first = $this->requestLoan(0, 0);
        $this->setStatus($first, 'approved')->assertSessionHas('success');
        $this->setStatus($first, 'borrowed')->assertSessionHas('success');
        $next = $this->requestLoan(1, 2);
        $this->setStatus($next, 'approved')->assertSessionHas('success');
        $this->travel(1)->day();
        $this->setStatus($next, 'borrowed')->assertSessionHasErrors('status');
        $this->setStatus($next, 'rejected', ['alasan' => 'Unit belum kembali'])->assertSessionHas('success');
        $this->assertEquals(1, $this->item->fresh()->stok_tersedia);
    }

    public function test_member_cancellation_preserves_history_and_does_not_touch_stock(): void
    {
        $loan = $this->requestLoan();
        $this->actingAs(User::factory()->create())->delete("/peminjaman/$loan->id")->assertForbidden();
        $this->actingAs($this->member)->delete("/peminjaman/$loan->id")->assertSessionHas('success');
        $this->assertSoftDeleted($loan);
        $this->assertSame(3, $this->item->fresh()->stok_tersedia);
    }

    public function test_seeded_demo_and_period_report(): void
    {
        $this->seed();
        $this->assertDatabaseMissing('items', ['category_id' => null]);
        $this->actingAs($this->admin)->get('/laporan?start='.today()->subDays(30)->toDateString().'&end='.today()->toDateString())->assertOk()->assertSee('Unduh Excel');
        $this->assertDatabaseHas('pengembalian', ['baik' => 1]);
    }
}
