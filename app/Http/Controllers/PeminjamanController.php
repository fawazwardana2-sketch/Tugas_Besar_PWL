<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $baseQuery = Peminjaman::query();

        if (!$user->isAdmin()) {
            $baseQuery->where('user_id', $user->id);
        }

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'active' => (clone $baseQuery)->whereIn('status', ['approved', 'borrowed'])->count(),
            'overdue' => (clone $baseQuery)->where('status', 'borrowed')->whereDate('due_date', '<', today())->count(),
            'returned' => (clone $baseQuery)->where('status', 'returned')->count(),
        ];

        $query = Peminjaman::with(['user', 'item']);

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('transaction_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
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

        return view('peminjaman.index', compact('borrowings', 'availableItems', 'summary'));
    }

    public function create(Request $request)
    {
        $items = Item::orderBy('kategori')->orderBy('nama_barang')->get();
        $users = Auth::user()->isAdmin() ? User::orderBy('name')->get() : collect();
        $selectedItemId = $request->query('item_id');
        $borrowDate = $request->query('borrow_date', date('Y-m-d'));
        $dueDate = $request->query('due_date', date('Y-m-d', strtotime('+3 days')));

        return view('peminjaman.create', compact('items', 'users', 'selectedItemId', 'borrowDate', 'dueDate'));
    }

    public function store(Request $request)
    {
        $rules = [
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'borrow_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrow_date'],
        ];

        if (Auth::user()->isAdmin()) {
            $rules['user_id'] = ['nullable', 'exists:users,id'];
        }

        $data = $request->validate($rules);

        $item = Item::findOrFail($data['item_id']);
        if ($item->stok_tersedia < $data['quantity']) {
            return back()->withInput()->with('error', "Stok tersedia untuk {$item->nama_barang} hanya {$item->stok_tersedia} unit.");
        }

        $borrowerId = (Auth::user()->isAdmin() && !empty($data['user_id']))
            ? (int) $data['user_id']
            : Auth::id();

        $peminjaman = Peminjaman::create([
            'transaction_code' => 'TRX-' . strtoupper(Str::random(6)),
            'user_id' => $borrowerId,
            'item_id' => $data['item_id'],
            'quantity' => $data['quantity'],
            'borrow_date' => $data['borrow_date'],
            'due_date' => $data['due_date'],
            'status' => 'pending',
        ]);

        return redirect()->route('peminjaman.show', $peminjaman)
            ->with('success', "Pengajuan {$peminjaman->transaction_code} berhasil dikirim dan menunggu persetujuan Admin.");
    }

    public function show(Peminjaman $peminjaman)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $peminjaman->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki izin melihat bukti peminjaman ini.');
        }

        $peminjaman->load(['user', 'item']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    public function updateStatus(Request $request, Peminjaman $peminjaman)
    {
        if (!Auth::user()->isAdmin()) {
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

        if (!$user->isAdmin() && !($isOwner && $peminjaman->status === 'pending')) {
            return back()->with('error', 'Anda tidak memiliki izin membatalkan transaksi ini.');
        }

        if (in_array($peminjaman->status, ['approved', 'borrowed'], true)) {
            return back()->with('error', 'Transaksi yang sedang disetujui/dipinjam tidak dapat dihapus sebelum dikembalikan.');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dibatalkan/dihapus.');
    }
}
