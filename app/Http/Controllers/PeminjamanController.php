<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'item']);

        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('nim', 'like', "%{$search}%");
                  })
                  ->orWhereHas('item', function ($iq) use ($search) {
                      $iq->where('nama_barang', 'like', "%{$search}%")
                         ->orWhere('kategori', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $status = $request->string('status')->toString();
            if ($status === 'overdue') {
                $query->where('status', 'borrowed')->whereDate('due_date', '<', today());
            } else {
                $query->where('status', $status);
            }
        }

        $borrowings = $query->latest()->get();
        $availableItems = Item::where('stok_tersedia', '>', 0)->orderBy('nama_barang')->get();

        return view('peminjaman.index', compact('borrowings', 'availableItems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
        ]);

        $item = Item::findOrFail($data['item_id']);
        if ($item->stok_tersedia < $data['quantity']) {
            return back()->withInput()->with('error', "Stok tersedia untuk {$item->nama_barang} hanya {$item->stok_tersedia} unit.");
        }

        Peminjaman::create([
            'transaction_code' => 'TRX-' . strtoupper(Str::random(6)),
            'user_id' => Auth::id(),
            'item_id' => $data['item_id'],
            'quantity' => $data['quantity'],
            'borrow_date' => $data['borrow_date'],
            'due_date' => $data['due_date'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan Admin.');
    }

    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat mengubah status peminjaman.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,borrowed,returned,rejected'],
            'return_condition' => ['nullable', 'in:baik,rusak,hilang'],
        ]);

        $oldStatus = $peminjaman->status;
        $newStatus = $data['status'];

        $errorMessage = null;

        DB::transaction(function () use ($peminjaman, $data, $oldStatus, $newStatus, &$errorMessage) {
            $item = Item::lockForUpdate()->find($peminjaman->item_id);

            $wasHoldingStock = in_array($oldStatus, ['approved', 'borrowed'], true);
            $willHoldStock = in_array($newStatus, ['approved', 'borrowed'], true);

            if (!$wasHoldingStock && $willHoldStock && $item) {
                if ($item->stok_tersedia < $peminjaman->quantity) {
                    $errorMessage = "Stok {$item->nama_barang} tidak mencukupi (tersedia {$item->stok_tersedia} unit).";
                    return;
                }
                $item->decrement('stok_tersedia', $peminjaman->quantity);
            } elseif ($wasHoldingStock && !$willHoldStock && $item) {
                $newStock = min($item->stok_total, $item->stok_tersedia + $peminjaman->quantity);
                $item->update(['stok_tersedia' => $newStock]);
            }

            $peminjaman->update([
                'status' => $newStatus,
                'return_condition' => $newStatus === 'returned'
                    ? ($data['return_condition'] ?? 'baik')
                    : $peminjaman->return_condition,
                'return_date' => $newStatus === 'returned'
                    ? now()->toDateString()
                    : $peminjaman->return_date,
            ]);
        });

        if ($errorMessage) {
            return back()->with('error', $errorMessage);
        }

        return back()->with('success', "Status transaksi {$peminjaman->transaction_code} berhasil diperbarui.");
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $user = Auth::user();
        $isOwner = $peminjaman->user_id === $user->id;

        if ($user->role !== 'admin' && !($isOwner && $peminjaman->status === 'pending')) {
            return back()->with('error', 'Anda tidak memiliki izin membatalkan transaksi ini.');
        }

        if (in_array($peminjaman->status, ['approved', 'borrowed'], true)) {
            return back()->with('error', 'Transaksi yang sedang disetujui/dipinjam tidak dapat dihapus sebelum dikembalikan.');
        }

        $peminjaman->delete();

        return back()->with('success', 'Transaksi peminjaman berhasil dibatalkan/dihapus.');
    }
}
