<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (strtolower(auth()->user()->role ?? '') !== 'admin') {
            abort(403, 'Akses khusus Administrator.');
        }
    }

    public function dashboard()
    {
        $this->authorizeAdmin();

        $hasTables = Schema::hasTable('items') && Schema::hasTable('borrowings');

        $stats = [
            'total_barang' => 0,
            'barang_tersedia' => 0,
            'sedang_dipinjam' => 0,
            'terlambat' => 0,
        ];

        $kategoriStats = [
            'Buku' => 0,
            'Alat Kantor' => 0,
            'Fotografi' => 0,
        ];

        $recentTransactions = collect();

        if ($hasTables) {
            $items = Item::all();
            $borrowings = Borrowing::with(['user', 'item'])->latest()->get();

            $stats['total_barang'] = $items->sum('stok_total');
            $stats['barang_tersedia'] = $items->sum('stok_tersedia');
            $stats['sedang_dipinjam'] = $borrowings->whereIn('status', ['Approved', 'Borrowed'])->sum('jumlah');
            $stats['terlambat'] = $borrowings->filter(fn ($b) => $b->isOverdue())->count();

            foreach (['Buku', 'Alat Kantor', 'Fotografi'] as $kat) {
                $kategoriStats[$kat] = $items->where('kategori', $kat)->sum('stok_total');
            }

            $recentTransactions = $borrowings->take(5);
        }

        return view('pages.admin.dashboard', compact('stats', 'kategoriStats', 'recentTransactions'));
    }

    // ==================== CRUD INVENTARIS BARANG ====================

    public function barang(Request $request)
    {
        $this->authorizeAdmin();

        $items = collect();

        if (Schema::hasTable('items')) {
            $query = Item::query();

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            }

            if ($request->filled('kategori') && $request->kategori !== 'Semua') {
                $query->where('kategori', $request->kategori);
            }

            $items = $query->latest()->get();
        }

        return view('pages.admin.barang', compact('items'));
    }

    public function storeBarang(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', 'unique:items,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Buku,Alat Kantor,Fotografi'],
            'stok_total' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Item::create([
            'kode_barang' => strtoupper($validated['kode_barang']),
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'stok_total' => $validated['stok_total'],
            'stok_tersedia' => $validated['stok_total'],
            'kondisi' => $validated['kondisi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()
            ->route('admin.barang')
            ->with('success', 'Inventaris barang baru berhasil ditambahkan.');
    }

    public function updateBarang(Request $request, $id)
    {
        $this->authorizeAdmin();

        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', 'unique:items,kode_barang,' . $item->id],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Buku,Alat Kantor,Fotografi'],
            'stok_total' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $sedangDipinjam = max(0, $item->stok_total - $item->stok_tersedia);
        if ($validated['stok_total'] < $sedangDipinjam) {
            return back()->withErrors([
                'stok_total' => "Stok total tidak boleh kurang dari jumlah unit yang sedang dipinjam ({$sedangDipinjam} unit).",
            ]);
        }

        $item->update([
            'kode_barang' => strtoupper($validated['kode_barang']),
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'stok_total' => $validated['stok_total'],
            'stok_tersedia' => $validated['stok_total'] - $sedangDipinjam,
            'kondisi' => $validated['kondisi'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()
            ->route('admin.barang')
            ->with('success', 'Detail inventaris barang berhasil diperbarui.');
    }

    public function destroyBarang($id)
    {
        $this->authorizeAdmin();

        $item = Item::findOrFail($id);

        $aktif = $item->borrowings()->whereIn('status', ['Approved', 'Borrowed'])->exists();
        if ($aktif) {
            return back()->withErrors([
                'error' => 'Barang tidak dapat dihapus karena masih ada unit yang sedang dipinjam.',
            ]);
        }

        $item->delete();

        return redirect()
            ->route('admin.barang')
            ->with('success', 'Data barang berhasil dihapus dari inventaris.');
    }

    // ==================== CRUD TRANSAKSI PEMINJAMAN ====================

    public function peminjaman(Request $request)
    {
        $this->authorizeAdmin();

        $borrowings = collect();
        $peminjamList = collect();
        $items = collect();

        if (Schema::hasTable('borrowings') && Schema::hasTable('items')) {
            $query = Borrowing::with(['user', 'item'])->latest();

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('kode_trx', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('item', fn ($i) => $i->where('nama_barang', 'like', "%{$search}%"));
                });
            }

            if ($request->filled('status') && $request->status !== 'Semua') {
                if ($request->status === 'Overdue') {
                    $query->whereIn('status', ['Approved', 'Borrowed'])
                          ->whereDate('tanggal_tenggat', '<', now()->toDateString());
                } else {
                    $query->where('status', $request->status);
                }
            }

            $borrowings = $query->get();

            $peminjamList = User::where(function ($q) {
                $q->whereNull('role')->orWhereRaw('LOWER(role) != ?', ['admin']);
            })->orderBy('name')->get();

            $items = Item::where('stok_tersedia', '>', 0)->orderBy('nama_barang')->get();
        }

        return view('pages.admin.peminjaman', compact('borrowings', 'peminjamList', 'items'));
    }

    public function storePeminjaman(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'item_id' => ['required', 'exists:items,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_tenggat' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'status' => ['required', 'in:Pending,Approved,Borrowed'],
            'keperluan' => ['nullable', 'string', 'max:255'],
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($validated['jumlah'] > $item->stok_tersedia) {
            return back()->withErrors([
                'jumlah' => "Stok tersedia tidak mencukupi (tersisa {$item->stok_tersedia} unit).",
            ]);
        }

        if (in_array($validated['status'], ['Approved', 'Borrowed'], true)) {
            $item->decrement('stok_tersedia', $validated['jumlah']);
        }

        Borrowing::create([
            'kode_trx' => 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => $validated['user_id'],
            'item_id' => $item->id,
            'jumlah' => $validated['jumlah'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_tenggat' => $validated['tanggal_tenggat'],
            'status' => $validated['status'],
            'keperluan' => $validated['keperluan'] ?? 'Input langsung oleh Admin',
        ]);

        return redirect()
            ->route('admin.peminjaman')
            ->with('success', 'Transaksi peminjaman baru berhasil dicatat.');
    }

    public function updateStatus(Request $request, $id)
    {
        $this->authorizeAdmin();

        $borrowing = Borrowing::with('item')->findOrFail($id);
        $item = $borrowing->item;

        $validated = $request->validate([
            'status' => ['required', 'in:Approved,Borrowed,Returned,Rejected'],
            'kondisi_kembali' => ['nullable', 'string', 'max:100'],
            'catatan_admin' => ['nullable', 'string', 'max:255'],
        ]);

        $oldStatus = $borrowing->status;
        $newStatus = $validated['status'];

        // Pending -> Approved atau Borrowed: kurangi stok tersedia
        if ($oldStatus === 'Pending' && in_array($newStatus, ['Approved', 'Borrowed'], true)) {
            if ($item->stok_tersedia < $borrowing->jumlah) {
                return back()->withErrors(['error' => 'Stok barang saat ini tidak mencukupi untuk menyetujui pengajuan ini.']);
            }
            $item->decrement('stok_tersedia', $borrowing->jumlah);
        }

        // Approved/Borrowed -> Returned: kembalikan stok tersedia & catat kondisi
        if (in_array($oldStatus, ['Approved', 'Borrowed'], true) && $newStatus === 'Returned') {
            $newStok = min($item->stok_total, $item->stok_tersedia + $borrowing->jumlah);
            $item->update([
                'stok_tersedia' => $newStok,
                'kondisi' => $validated['kondisi_kembali'] ?: $item->kondisi,
            ]);
            $borrowing->tanggal_kembali = now()->toDateString();
            $borrowing->kondisi_kembali = $validated['kondisi_kembali'] ?? 'Baik';
        }

        // Approved/Borrowed -> Rejected: pulihkan stok
        if (in_array($oldStatus, ['Approved', 'Borrowed'], true) && $newStatus === 'Rejected') {
            $newStok = min($item->stok_total, $item->stok_tersedia + $borrowing->jumlah);
            $item->update(['stok_tersedia' => $newStok]);
        }

        $borrowing->status = $newStatus;
        if (!empty($validated['catatan_admin'])) {
            $borrowing->catatan_admin = $validated['catatan_admin'];
        }
        $borrowing->save();

        return back()->with('success', "Status transaksi {$borrowing->kode_trx} diperbarui menjadi {$newStatus}.");
    }

    public function destroyPeminjaman($id)
    {
        $this->authorizeAdmin();

        $borrowing = Borrowing::with('item')->findOrFail($id);

        if ($borrowing->item && in_array($borrowing->status, ['Approved', 'Borrowed'], true)) {
            $newStok = min($borrowing->item->stok_total, $borrowing->item->stok_tersedia + $borrowing->jumlah);
            $borrowing->item->update(['stok_tersedia' => $newStok]);
        }

        $borrowing->delete();

        return redirect()
            ->route('admin.peminjaman')
            ->with('success', 'Data transaksi peminjaman berhasil dihapus.');
    }
}