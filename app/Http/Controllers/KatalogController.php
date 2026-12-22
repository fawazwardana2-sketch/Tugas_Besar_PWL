<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $status = trim((string) $request->query('status', ''));
        $borrowDate = trim((string) $request->query('borrow_date', ''));
        $dueDate = trim((string) $request->query('due_date', ''));

        $query = Item::query();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('kode_barang', 'like', "%{$q}%")
                    ->orWhere('nama_barang', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%");
            });
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        if ($status === 'Tersedia') {
            $query->where('stok_tersedia', '>', 0);
        }

        $items = $query->orderBy('kategori')->orderBy('nama_barang')->get();
        $categories = Item::distinct()->orderBy('kategori')->pluck('kategori');
        $totalItems = Item::count();
        $totalAvailable = (int) Item::sum('stok_tersedia');

        $previewItems = $items->take(5);
        $categorySummary = Item::selectRaw('kategori, COUNT(*) as jenis_count, SUM(stok_total) as total_unit, SUM(stok_tersedia) as available_unit')
            ->groupBy('kategori')
            ->orderByDesc('total_unit')
            ->get();
        $flowStats = [
            'pending' => Peminjaman::where('status', 'pending')->count(),
            'approved' => Peminjaman::where('status', 'approved')->count(),
            'borrowed' => Peminjaman::where('status', 'borrowed')->count(),
            'returned' => Peminjaman::where('status', 'returned')->count(),
        ];

        return view('katalog.index', compact(
            'items',
            'categories',
            'q',
            'kategori',
            'status',
            'borrowDate',
            'dueDate',
            'totalItems',
            'totalAvailable',
            'previewItems',
            'categorySummary',
            'flowStats'
        ));
    }
}
