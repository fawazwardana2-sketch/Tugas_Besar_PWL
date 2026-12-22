<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori')->toString());
        }

        $items = $query->latest()->get();
        $categories = Item::distinct()->orderBy('kategori')->pluck('kategori');

        return view('items.index', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menambahkan barang.');
        }

        $data = $request->validate([
            'kode_barang' => ['required', 'string', 'max:255', 'unique:items,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'stok_total' => ['required', 'integer', 'min:0'],
            'stok_tersedia' => ['nullable', 'integer', 'min:0', 'lte:stok_total'],
        ]);

        $data['stok_tersedia'] = $data['stok_tersedia'] ?? $data['stok_total'];
        Item::create($data);

        return back()->with('success', 'Barang berhasil ditambahkan ke katalog.');
    }

    public function update(Request $request, Item $item)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat mengubah data barang.');
        }

        $data = $request->validate([
            'kode_barang' => ['required', 'string', 'max:255', 'unique:items,kode_barang,' . $item->id],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'stok_total' => ['required', 'integer', 'min:0'],
            'stok_tersedia' => ['required', 'integer', 'min:0', 'lte:stok_total'],
        ]);

        $item->update($data);

        return back()->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menghapus barang.');
        }

        if ($item->borrowings()->exists()) {
            return back()->with('error', 'Barang yang punya riwayat peminjaman tidak dapat dihapus.');
        }

        $item->delete();

        return back()->with('success', 'Barang berhasil dihapus dari katalog.');
    }
}
