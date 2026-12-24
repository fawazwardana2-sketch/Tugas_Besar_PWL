<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Services\LoanService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));
        $status = trim((string) $request->query('status', ''));
        $borrowDate = trim((string) $request->query('borrow_date', ''));
        $dueDate = trim((string) $request->query('due_date', ''));

        $request->validate(['borrow_date' => 'nullable|required_with:due_date|date_format:Y-m-d|after_or_equal:today', 'due_date' => 'nullable|required_with:borrow_date|date_format:Y-m-d|after_or_equal:borrow_date|before:9999-12-31']);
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

        if (! $borrowDate && $status === 'Tersedia') {
            $query->where('stok_tersedia', '>', 0);
        }

        $query->orderBy('kategori')->orderBy('nama_barang')->orderBy('id');
        if ($borrowDate) {
            // Filter tanggal bergantung pada puncak pemakaian setiap barang.
            $items = $query->with(['borrowings' => fn ($q) => $q->whereIn('status', LoanService::ACTIVE)])->get();
            foreach ($items as $item) {
                $item->stok_tersedia = app(LoanService::class)->available($item, $borrowDate, $dueDate);
            }
            if ($status === 'Tersedia') {
                $items = $items->where('stok_tersedia', '>', 0)->values();
            }
            $page = Paginator::resolveCurrentPage();
            $items = new LengthAwarePaginator($items->forPage($page, 12), $items->count(), 12, $page, ['path' => url('/')]);
        } else {
            $items = $query->paginate(12);
        }
        $items->withQueryString()->fragment('inventaris');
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
