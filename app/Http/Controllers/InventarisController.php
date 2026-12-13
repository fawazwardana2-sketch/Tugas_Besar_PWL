<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class InventarisApiController extends Controller
{
    // ==================== REST API: DATA BARANG (CRUD) ====================

    // GET /api/barang (Tampil semua data barang)
    public function indexBarang(Request $request)
    {
        $query = Item::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar inventaris barang berhasil diambil.',
            'total' => $items->count(),
            'data' => $items,
        ], 200);
    }

    // GET /api/barang/{id} (Tampil detail 1 barang)
    public function showBarang($id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail barang berhasil diambil.',
            'data' => $item,
        ], 200);
    }

    // POST /api/barang (Tambah data barang baru)
    public function storeBarang(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_barang' => ['required', 'string', 'max:50', 'unique:items,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Buku,Alat Kantor,Fotografi'],
            'stok_total' => ['required', 'integer', 'min:1'],
            'kondisi' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        $item = Item::create([
            'kode_barang' => strtoupper($validated['kode_barang']),
            'nama_barang' => $validated['nama_barang'],
            'kategori' => $validated['kategori'],
            'stok_total' => $validated['stok_total'],
            'stok_tersedia' => $validated['stok_total'],
            'kondisi' => $validated['kondisi'] ?? 'Baik',
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil ditambahkan.',
            'data' => $item,
        ], 201);
    }

    // PUT /api/barang/{id} (Update data barang)
    public function updateBarang(Request $request, $id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_barang' => ['sometimes', 'required', 'string', 'max:50', 'unique:items,kode_barang,' . $item->id],
            'nama_barang' => ['sometimes', 'required', 'string', 'max:255'],
            'kategori' => ['sometimes', 'required', 'in:Buku,Alat Kantor,Fotografi'],
            'stok_total' => ['sometimes', 'required', 'integer', 'min:1'],
            'kondisi' => ['sometimes', 'required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();

        if (isset($validated['stok_total'])) {
            $sedangDipinjam = max(0, $item->stok_total - $item->stok_tersedia);
            if ($validated['stok_total'] < $sedangDipinjam) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok total tidak boleh kurang dari jumlah yang sedang dipinjam ({$sedangDipinjam} unit).",
                ], 422);
            }
            $validated['stok_tersedia'] = $validated['stok_total'] - $sedangDipinjam;
        }

        if (isset($validated['kode_barang'])) {
            $validated['kode_barang'] = strtoupper($validated['kode_barang']);
        }

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil diperbarui.',
            'data' => $item->fresh(),
        ], 200);
    }

    // DELETE /api/barang/{id} (Hapus data barang)
    public function destroyBarang($id)
    {
        $item = Item::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Data barang tidak ditemukan.',
            ], 404);
        }

        if ($item->borrowings()->whereIn('status', ['Approved', 'Borrowed'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak dapat dihapus karena masih ada unit yang sedang dipinjam.',
            ], 409);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil dihapus.',
        ], 200);
    }

    // ==================== REST API: DATA PEMINJAMAN (CRUD) ====================

    // GET /api/peminjaman (Tampil semua transaksi peminjaman)
    public function indexPeminjaman(Request $request)
    {
        $query = Borrowing::with(['user:id,name,email', 'item:id,kode_barang,nama_barang,kategori'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar transaksi peminjaman berhasil diambil.',
            'total' => $borrowings->count(),
            'data' => $borrowings,
        ], 200);
    }

    // POST /api/peminjaman (Tambah pengajuan peminjaman baru)
    public function storePeminjaman(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'exists:users,id'],
            'item_id' => ['required', 'exists:items,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_tenggat' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keperluan' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $item = Item::findOrFail($validated['item_id']);

        if ($validated['jumlah'] > $item->stok_tersedia) {
            return response()->json([
                'success' => false,
                'message' => "Stok tersedia tidak mencukupi (tersisa {$item->stok_tersedia} unit).",
            ], 422);
        }

        $borrowing = Borrowing::create([
            'kode_trx' => 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => $validated['user_id'],
            'item_id' => $item->id,
            'jumlah' => $validated['jumlah'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_tenggat' => $validated['tanggal_tenggat'],
            'status' => 'Pending',
            'keperluan' => $validated['keperluan'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi peminjaman berhasil dibuat.',
            'data' => $borrowing->load(['user:id,name,email', 'item:id,kode_barang,nama_barang']),
        ], 201);
    }

    // PUT/PATCH /api/peminjaman/{id} (Update status peminjaman)
    public function updatePeminjaman(Request $request, $id)
    {
        $borrowing = Borrowing::with('item')->find($id);

        if (!$borrowing) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi peminjaman tidak ditemukan.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => ['required', 'in:Pending,Approved,Borrowed,Returned,Rejected'],
            'kondisi_kembali' => ['nullable', 'string', 'max:100'],
            'catatan_admin' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $validated = $validator->validated();
        $item = $borrowing->item;
        $oldStatus = $borrowing->status;
        $newStatus = $validated['status'];

        if ($oldStatus === 'Pending' && in_array($newStatus, ['Approved', 'Borrowed'], true)) {
            if ($item->stok_tersedia < $borrowing->jumlah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tersedia tidak mencukupi untuk menyetujui peminjaman ini.',
                ], 422);
            }
            $item->decrement('stok_tersedia', $borrowing->jumlah);
        }

        if (in_array($oldStatus, ['Approved', 'Borrowed'], true) && $newStatus === 'Returned') {
            $newStok = min($item->stok_total, $item->stok_tersedia + $borrowing->jumlah);
            $item->update([
                'stok_tersedia' => $newStok,
                'kondisi' => $validated['kondisi_kembali'] ?: $item->kondisi,
            ]);
            $borrowing->tanggal_kembali = now()->toDateString();
            $borrowing->kondisi_kembali = $validated['kondisi_kembali'] ?? 'Baik';
        }

        if (in_array($oldStatus, ['Approved', 'Borrowed'], true) && $newStatus === 'Rejected') {
            $newStok = min($item->stok_total, $item->stok_tersedia + $borrowing->jumlah);
            $item->update(['stok_tersedia' => $newStok]);
        }

        $borrowing->status = $newStatus;
        if (!empty($validated['catatan_admin'])) {
            $borrowing->catatan_admin = $validated['catatan_admin'];
        }
        $borrowing->save();

        return response()->json([
            'success' => true,
            'message' => "Status transaksi berhasil diperbarui menjadi {$newStatus}.",
            'data' => $borrowing->fresh(['user:id,name,email', 'item:id,kode_barang,nama_barang']),
        ], 200);
    }

    // DELETE /api/peminjaman/{id} (Hapus transaksi peminjaman)
    public function destroyPeminjaman($id)
    {
        $borrowing = Borrowing::with('item')->find($id);

        if (!$borrowing) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi peminjaman tidak ditemukan.',
            ], 404);
        }

        if ($borrowing->item && in_array($borrowing->status, ['Approved', 'Borrowed'], true)) {
            $newStok = min($borrowing->item->stok_total, $borrowing->item->stok_tersedia + $borrowing->jumlah);
            $borrowing->item->update(['stok_tersedia' => $newStok]);
        }

        $borrowing->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi peminjaman berhasil dihapus.',
        ], 200);
    }
}