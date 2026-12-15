<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = (int) Item::sum('total_stock');
        $totalKategori = Item::distinct('category')->count('category');
        $barangTersedia = (int) Item::sum('available_stock');
        $sedangDipinjam = (int) Peminjaman::whereIn('status', ['approved', 'borrowed'])->sum('quantity');
        $terlambat = (int) Peminjaman::where('status', 'borrowed')
            ->whereDate('due_date', '<', today())
            ->sum('quantity');

        $recentTransactions = Peminjaman::with(['user', 'item'])
            ->latest()
            ->take(5)
            ->get();

        $categoryStats = Item::selectRaw('category, COUNT(*) as jenis_count, SUM(total_stock) as total_unit, SUM(available_stock) as available_unit')
            ->groupBy('category')
            ->orderByDesc('total_unit')
            ->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'barangTersedia',
            'sedangDipinjam',
            'terlambat',
            'recentTransactions',
            'categoryStats'
        ));
    }
}
