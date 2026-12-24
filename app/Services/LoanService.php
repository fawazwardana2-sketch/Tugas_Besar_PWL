<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public const ACTIVE = ['approved', 'borrowed'];

    // Hitung jumlah maksimum unit terpakai pada hari yang sama, termasuk hari kembali.
    public function peak(Item $item, string $start, string $end, ?int $except = null): int
    {
        $events = [];
        $loans = $item->relationLoaded('borrowings') ? $item->borrowings : $item->borrowings()->whereIn('status', self::ACTIVE)->get();
        foreach ($loans as $loan) {
            if ($loan->id === $except || ! in_array($loan->status, self::ACTIVE, true)) {
                continue;
            }
            $from = max($start, $loan->borrow_date->toDateString());
            $until = $loan->is_overdue ? $end : min($end, $loan->due_date->toDateString());
            if ($from > $until) {
                continue;
            }
            $after = date('Y-m-d', strtotime($until.' +1 day'));
            $events[$from] = ($events[$from] ?? 0) + $loan->quantity;
            $events[$after] = ($events[$after] ?? 0) - $loan->quantity;
        }
        ksort($events);
        $current = $peak = 0;
        foreach ($events as $delta) {
            $current += $delta;
            $peak = max($peak, $current);
        }

        return $peak;
    }

    public function available(Item $item, string $start, string $end, ?int $except = null): int
    {
        return max(0, $item->stok_total - $item->stok_rusak - $item->stok_hilang - $item->stok_verifikasi - $this->peak($item, $start, $end, $except));
    }

    public function refreshStock(Item $item): void
    {
        $item->stok_tersedia = $this->available($item, today()->toDateString(), '9999-12-30');
        $item->save();
    }

    public function submit(array $data, User $actor): Peminjaman
    {
        return DB::transaction(function () use ($data, $actor) {
            $user = User::lockForUpdate()->findOrFail($actor->isAdmin() ? ($data['user_id'] ?? $actor->id) : $actor->id);
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);
            $stock = $this->available($item, $data['borrow_date'], $data['due_date']);
            if ($stock < $data['quantity']) {
                throw ValidationException::withMessages(['quantity' => "Hanya $stock unit tersedia pada periode tersebut."]);
            }

            return Peminjaman::create(array_merge($data, [
                'user_id' => $user->id, 'status' => 'pending', 'transaction_code' => 'TRX-'.strtoupper(Str::random(8)),
            ]));
        });
    }

    public function change(Peminjaman $loan, array $data): Peminjaman
    {
        return DB::transaction(function () use ($loan, $data) {
            $item = Item::lockForUpdate()->findOrFail($loan->item_id);
            $loan = Peminjaman::lockForUpdate()->findOrFail($loan->id);
            $next = $data['status'];
            $allowed = ['pending' => ['approved', 'rejected'], 'approved' => ['borrowed', 'rejected'], 'borrowed' => ['returned']];
            if (! in_array($next, $allowed[$loan->status] ?? [], true)) {
                throw ValidationException::withMessages(['status' => 'Urutan status tidak valid. Muat ulang transaksi.']);
            }
            if (in_array($next, self::ACTIVE, true)) {
                if ($loan->due_date->lt(today()) || ($next === 'borrowed' && $loan->borrow_date->gt(today()))) {
                    throw ValidationException::withMessages(['status' => 'Periksa tanggal. Serah terima hanya selama periode pinjam dan pengajuan kedaluwarsa harus ditolak.']);
                }
                $available = $this->available($item, max(today(), $loan->borrow_date)->toDateString(), $loan->due_date->toDateString(), $loan->id);
                if ($available < $loan->quantity) {
                    throw ValidationException::withMessages(['status' => 'Stok periode ini tidak cukup. Cek transaksi terlambat atau barang rusak.']);
                }
            }
            if ($next === 'returned') {
                $counts = ['baik' => 0, 'rusak' => 0, 'hilang' => 0];
                if (isset($data['return_condition'])) {
                    $counts[$data['return_condition']] = $loan->quantity;
                } else {
                    foreach ($counts as $key => $value) {
                        $counts[$key] = (int) ($data[$key] ?? 0);
                    }
                }
                if (array_sum($counts) !== $loan->quantity) {
                    throw ValidationException::withMessages(['baik' => "Total pengembalian harus $loan->quantity unit."]);
                }
                $loan->pengembalian()->create($counts);
                $loan->return_condition = count(array_filter($counts)) === 1 ? array_key_first(array_filter($counts)) : null;
                $loan->return_date = today();
                $item->stok_rusak += $counts['rusak'];
                $item->stok_hilang += $counts['hilang'];
            }
            $loan->alasan = $next === 'rejected' ? $data['alasan'] : null;
            $loan->status = $next;
            $loan->read_at = null;
            $loan->save();
            $this->refreshStock($item);

            return $loan->load('pengembalian');
        });
    }

    public function cancel(Peminjaman $loan, User $actor): void
    {
        DB::transaction(function () use ($loan, $actor) {
            $loan = Peminjaman::lockForUpdate()->findOrFail($loan->id);
            abort_unless($actor->isAdmin() || $actor->id === $loan->user_id, 403);
            if ($loan->status !== 'pending') {
                throw ValidationException::withMessages(['status' => 'Hanya pengajuan pending yang bisa dibatalkan.']);
            }
            $loan->delete();
        });
    }
}
