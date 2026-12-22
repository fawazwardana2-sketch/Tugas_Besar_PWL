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
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%")
                    ->orWhere('category', 'like', "%{$q}%");
            });
        }

        if ($kategori !== '') {
            $query->where('category', $kategori);
        }

        if ($status === 'Tersedia') {
            $query->where('available_stock', '>', 0);
        }

        $items = $query->orderBy('category')->orderBy('name')->get();
        $categories = Item::distinct()->orderBy('category')->pluck('category');
        $totalItems = Item::count();
        $totalAvailable = (int) Item::sum('available_stock');

        $previewItems = Item::orderBy('category')->orderBy('name')->take(5)->get();
        $categorySummary = Item::selectRaw('category, COUNT(*) as jenis_count, SUM(total_stock) as total_unit, SUM(available_stock) as available_unit')
            ->groupBy('category')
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
