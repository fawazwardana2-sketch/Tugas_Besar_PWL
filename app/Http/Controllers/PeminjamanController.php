<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    private function ensurePeminjam()
    {
        if (strtolower(auth()->user()->role ?? '') === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return null;
    }

    public function dashboard()
    {
        if ($redirect = $this->ensurePeminjam()) {
            return $redirect;
        }

        $userId = auth()->id();
        $hasTables = Schema::hasTable('items') && Schema::hasTable('borrowings');

        $stats = [
            'menunggu' => 0,
            'dipinjam' => 0,
            'terlambat' => 0,
            'selesai' => 0,
        ];

        $recentBorrowings = collect();
        $availableItems = collect();

        if ($hasTables) {
            $myBorrowings = Borrowing::with('item')
                ->where('user_id', $userId)
                ->latest()
                ->get();

            $stats['menunggu'] = $myBorrowings->where('status', 'Pending')->count();
            $stats['dipinjam'] = $myBorrowings->whereIn('status', ['Approved', 'Borrowed'])->count();
            $stats['terlambat'] = $myBorrowings->filter(fn ($b) => $b->isOverdue())->count();
            $stats['selesai'] = $myBorrowings->where('status', 'Returned')->count();

            $recentBorrowings = $myBorrowings->take(5);
            $availableItems = Item::where('stok_tersedia', '>', 0)
                ->orderBy('nama_barang')
                ->take(6)
                ->get();
        }

        return view('pages.peminjam.dashboard', compact('stats', 'recentBorrowings', 'availableItems'));
    }

    public function peminjaman(Request $request)
    {
        if ($redirect = $this->ensurePeminjam()) {
            return $redirect;
        }

        $hasTables = Schema::hasTable('items') && Schema::hasTable('borrowings');
        $items = collect();
        $myBorrowings = collect();

        if ($hasTables) {
            $itemQuery = Item::query();

            if ($request->filled('search')) {
                $search = $request->search;
                $itemQuery->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            }

            if ($request->filled('kategori') && $request->kategori !== 'Semua') {
                $itemQuery->where('kategori', $request->kategori);
            }

            $items = $itemQuery->orderBy('nama_barang')->get();

            $myBorrowings = Borrowing::with('item')
                ->where('user_id', auth()->id())
                ->latest()
                ->get();
        }

        return view('pages.peminjam.peminjaman', compact('items', 'myBorrowings'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->ensurePeminjam()) {
            return $redirect;
        }

        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_tenggat' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'max:255'],
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($validated['jumlah'] > $item->stok_tersedia) {
            return back()
                ->withErrors(['jumlah' => "Stok tersedia untuk {$item->nama_barang} hanya {$item->stok_tersedia} unit."])
                ->withInput();
        }

        $kodeTrx = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        Borrowing::create([
            'kode_trx' => $kodeTrx,
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'jumlah' => $validated['jumlah'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_tenggat' => $validated['tanggal_tenggat'],
            'status' => 'Pending',
            'keperluan' => $validated['keperluan'],
        ]);

        return redirect()
            ->route('peminjaman')
            ->with('success', "Pengajuan peminjaman ({$kodeTrx}) berhasil dikirim dan menunggu persetujuan Admin.");
    }

    public function cancel($id)
    {
        if ($redirect = $this->ensurePeminjam()) {
            return $redirect;
        }

        $borrowing = Borrowing::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($borrowing->status !== 'Pending') {
            return back()->withErrors(['error' => 'Hanya pengajuan berstatus Pending yang dapat dibatalkan.']);
        }

        $borrowing->delete();

        return redirect()
            ->route('peminjaman')
            ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }
}