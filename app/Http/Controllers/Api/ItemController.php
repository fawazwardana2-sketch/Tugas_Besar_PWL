<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Item::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'kode_barang' => ['required', 'string', 'max:255', 'unique:items,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'stok_total' => ['required', 'integer', 'min:0'],
            'stok_tersedia' => ['nullable', 'integer', 'min:0', 'lte:stok_total'],
        ]);

        $data['stok_tersedia'] = $data['stok_tersedia'] ?? $data['stok_total'];
        $item = Item::create($data);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan.',
            'data' => $item,
        ], 201);
    }

    public function update(Request $request, Item $item)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'kode_barang' => ['sometimes', 'required', 'string', 'max:255', 'unique:items,kode_barang,' . $item->id],
            'nama_barang' => ['sometimes', 'required', 'string', 'max:255'],
            'kategori' => ['sometimes', 'required', 'string', 'max:255'],
            'stok_total' => ['sometimes', 'required', 'integer', 'min:0'],
            'stok_tersedia' => ['sometimes', 'required', 'integer', 'min:0'],
        ]);

        $item->update($data);

        return response()->json([
            'message' => 'Barang berhasil diperbarui.',
            'data' => $item->fresh(),
        ]);
    }

    public function destroy(Request $request, Item $item)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($item->borrowings()->exists()) {
            return response()->json(['message' => 'Barang yang punya riwayat peminjaman tidak dapat dihapus.'], 422);
        }

        $item->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus.',
        ]);
    }
}
