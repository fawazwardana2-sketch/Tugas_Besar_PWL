<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user:id,name,nim,email', 'item:id,kode_barang,nama_barang,kategori']);

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return response()->json([
            'data' => $query->latest()->get(),
        ]);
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
            return response()->json([
                'message' => "Stok tersedia untuk {$item->nama_barang} hanya {$item->stok_tersedia} unit.",
            ], 422);
        }

        $peminjaman = Peminjaman::create([
            'transaction_code' => 'TRX-' . strtoupper(Str::random(6)),
            'user_id' => $request->user()->id,
            'item_id' => $data['item_id'],
            'quantity' => $data['quantity'],
            'borrow_date' => $data['borrow_date'],
            'due_date' => $data['due_date'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Pengajuan peminjaman berhasil dikirim.',
            'data' => $peminjaman->load(['user:id,name,nim', 'item:id,kode_barang,nama_barang,kategori']),
        ], 201);
    }

    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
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
                    $errorMessage = "Stok {$item->nama_barang} tidak mencukupi.";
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
            return response()->json(['message' => $errorMessage], 422);
        }

        return response()->json([
            'message' => 'Status peminjaman berhasil diperbarui.',
            'data' => $peminjaman->fresh(['user:id,name,nim', 'item:id,kode_barang,nama_barang,kategori']),
        ]);
    }

    public function destroy(Request $request, Peminjaman $peminjaman)
    {
        $user = $request->user();
        $isOwner = $peminjaman->user_id === $user->id;

        if ($user->role !== 'admin' && !($isOwner && $peminjaman->status === 'pending')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if (in_array($peminjaman->status, ['approved', 'borrowed'], true)) {
            return response()->json(['message' => 'Transaksi aktif tidak dapat dihapus sebelum dikembalikan.'], 422);
        }

        $peminjaman->delete();

        return response()->json(['message' => 'Transaksi peminjaman berhasil dihapus.']);
    }
}
