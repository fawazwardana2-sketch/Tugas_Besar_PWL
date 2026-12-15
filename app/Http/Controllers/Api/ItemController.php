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
            'code' => ['required', 'string', 'max:50', 'unique:items,code'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'available_stock' => ['nullable', 'integer', 'min:0', 'lte:total_stock'],
        ]);

        $data['available_stock'] = $data['available_stock'] ?? $data['total_stock'];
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
            'code' => ['sometimes', 'required', 'string', 'max:50', 'unique:items,code,' . $item->id],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', 'string', 'max:100'],
            'total_stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'available_stock' => ['sometimes', 'required', 'integer', 'min:0'],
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

        $item->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus.',
        ]);
    }
}
