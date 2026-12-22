<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalBarang = (int) Item::sum('stok_total');
        $totalKategori = Item::distinct('kategori')->count('kategori');
        $barangTersedia = (int) Item::sum('stok_tersedia');
        $sedangDipinjam = (int) Peminjaman::whereIn('status', ['approved', 'borrowed'])->sum('quantity');
        $terlambat = (int) Peminjaman::where('status', 'borrowed')
            ->whereDate('due_date', '<', today())
            ->sum('quantity');

        $totalTransaksi = Peminjaman::count();
        $pendingCount = Peminjaman::where('status', 'pending')->count();
        $returnedCount = Peminjaman::where('status', 'returned')->count();
        $totalUsers = User::count();

        $recentTransactions = Peminjaman::with(['user', 'item'])
            ->latest()
            ->take(5)
            ->get();

        $categoryStats = Item::selectRaw('kategori, COUNT(*) as jenis_count, SUM(stok_total) as total_unit, SUM(stok_tersedia) as available_unit')
            ->groupBy('kategori')
            ->orderByDesc('total_unit')
            ->get();

        $lowStockItems = Item::where('stok_tersedia', '<=', 1)
            ->orderBy('stok_tersedia')
            ->orderBy('nama_barang')
            ->take(6)
            ->get();

        // Data khusus peminjam
        $myBase = Peminjaman::where('user_id', $user->id);
        $myTotal = (clone $myBase)->count();
        $myActive = (clone $myBase)->whereIn('status', ['approved', 'borrowed'])->count();
        $myPending = (clone $myBase)->where('status', 'pending')->count();
        $myOverdue = (clone $myBase)->where('status', 'borrowed')->whereDate('due_date', '<', today())->count();
        $myRecent = Peminjaman::with(['item'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'barangTersedia',
            'sedangDipinjam',
            'terlambat',
            'totalTransaksi',
            'pendingCount',
            'returnedCount',
            'totalUsers',
            'recentTransactions',
            'categoryStats',
            'lowStockItems',
            'myTotal',
            'myActive',
            'myPending',
            'myOverdue',
            'myRecent'
        ));
    }
}
