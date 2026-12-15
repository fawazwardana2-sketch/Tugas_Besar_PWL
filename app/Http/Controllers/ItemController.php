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
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category')->toString());
        }

        $items = $query->latest()->get();
        $categories = Item::distinct()->orderBy('category')->pluck('category');

        return view('items.index', compact('items', 'categories'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menambahkan barang.');
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:items,code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'available_stock' => ['nullable', 'integer', 'min:0', 'lte:total_stock'],
        ]);

        $data['available_stock'] = $data['available_stock'] ?? $data['total_stock'];
        Item::create($data);

        return back()->with('success', 'Barang berhasil ditambahkan ke katalog.');
    }

    public function update(Request $request, Item $item)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat mengubah data barang.');
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:items,code,' . $item->id],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'available_stock' => ['required', 'integer', 'min:0', 'lte:total_stock'],
        ]);

        $item->update($data);

        return back()->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Hanya Admin yang dapat menghapus barang.');
        }

        $item->delete();

        return back()->with('success', 'Barang berhasil dihapus dari katalog.');
    }
}
