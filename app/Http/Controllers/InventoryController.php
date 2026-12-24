<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        return view('categories', ['categories' => Category::orderBy('name')->get(), 'items' => Item::where('stok_rusak', '>', 0)->orWhere('stok_verifikasi', '>', 0)->orWhere('stok_hilang', '>', 0)->get()]);
    }

    public function save(Request $request, ?Category $category = null)
    {
        $data = $request->validate(['name' => 'required|string|max:255|unique:categories,name,'.($category?->id ?? 'NULL')]);
        DB::transaction(function () use ($category, $data) {
            if (! $category) {
                Category::create($data);
            } else {
                $category->update($data);
                Item::where('category_id', $category->id)->update(['kategori' => $data['name']]);
            }
        });

        return back()->with('success', 'Kategori disimpan.');
    }

    public function delete(Category $category)
    {
        if (Item::where('category_id', $category->id)->exists()) {
            return back()->with('error', 'Kategori masih dipakai barang.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }

    public function restore(Request $request, Item $item, LoanService $service)
    {
        $data = $request->validate(['jenis' => 'required|in:stok_rusak,stok_hilang,stok_verifikasi', 'jumlah' => 'required|integer|min:1']);

        return DB::transaction(function () use ($data, $item, $service) {
            $item = Item::lockForUpdate()->findOrFail($item->id);
            $key = $data['jenis'];
            if ($data['jumlah'] > $item->$key) {
                return back()->with('error', 'Jumlah melebihi catatan inventaris.');
            }
            $item->$key -= $data['jumlah'];
            $service->refreshStock($item);

            return back()->with('success','Unit layak pakai kembali tersedia.');
        });
    }
}
