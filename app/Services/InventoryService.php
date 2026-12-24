<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function save(Request $request, ?Item $item = null): Item
    {
        $required = $item ? 'sometimes|required' : 'required';
        $data = $request->validate([
            'kode_barang' => "$required|string|max:255|unique:items,kode_barang,".($item?->id ?? 'NULL'),
            'nama_barang' => "$required|string|max:255",
            'kategori' => "$required|string|max:255",
            'stok_total' => "$required|integer|min:0|max:1000000",
            'stok_tersedia' => 'nullable|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ]);

        return DB::transaction(function () use ($data, $item) {
            $item = $item ? Item::lockForUpdate()->findOrFail($item->id) : new Item(['stok_rusak' => 0, 'stok_hilang' => 0]);
            $item->fill(collect($data)->except(['stok_tersedia', 'photo'])->all());
            $peak = $item->exists ? app(LoanService::class)->peak($item, today()->toDateString(), '9999-12-30') : 0;
            $stock = $item->stok_total - $item->stok_rusak - $item->stok_hilang - $item->stok_verifikasi - $peak;
            if ($stock < 0 || (isset($data['stok_tersedia']) && (int) $data['stok_tersedia'] !== $stock)) {
                throw ValidationException::withMessages(['stok_total' => 'Stok tersedia dihitung otomatis. Periksa jumlah unit rusak, hilang, dan alokasi aktif.']);
            }
            $item->stok_tersedia = $stock;
            if (isset($data['photo'])) {
                $item->photo = $data['photo']->store('items', 'public');
            }
            $item->save();

            return $item;
        });
    }
}
