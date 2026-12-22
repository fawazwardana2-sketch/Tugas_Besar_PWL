<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = (int) Item::sum('stok_total');
        $totalKategori = Item::distinct('kategori')->count('kategori');
        $barangTersedia = (int) Item::sum('stok_tersedia');
        $sedangDipinjam = (int) Peminjaman::whereIn('status', ['approved', 'borrowed'])->sum('quantity');
        $terlambat = (int) Peminjaman::where('status', 'borrowed')
            ->whereDate('due_date', '<', today())
            ->sum('quantity');

        $recentTransactions = Peminjaman::with(['user', 'item'])
            ->latest()
            ->take(5)
            ->get();

        $categoryStats = Item::selectRaw('kategori, COUNT(*) as jenis_count, SUM(stok_total) as total_unit, SUM(stok_tersedia) as available_unit')
            ->groupBy('kategori')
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
