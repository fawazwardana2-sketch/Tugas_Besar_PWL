@extends('layouts.app')

@section('title', 'Dashboard Ringkasan Inventaris — EquipLend')
@section('breadcrumb', 'Dashboard / Ringkasan Inventaris')

@section('content')
    <!-- Header Section dengan Visual Hierarchy Jelas -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Ringkasan Inventaris</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau ketersediaan stok barang dan sirkulasi peminjaman peralatan secara real-time.</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm border border-slate-200 shadow-xs transition-all self-start">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            Refresh Data
        </a>
    </div>

    <!-- 4 Kartu Statistik KPI (Semantic Colors & Whitespace) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Barang -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:border-blue-300 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Barang</span>
                <span class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-extrabold text-slate-900">{{ $totalBarang }} <span class="text-base font-semibold text-slate-400">Unit</span></p>
            <p class="text-xs text-slate-500 mt-2">{{ $totalKategori }} Kategori Peralatan Terdaftar</p>
        </div>

        <!-- Barang Tersedia (Hijau / Emerald) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:border-emerald-300 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Barang Tersedia</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-extrabold text-emerald-600">{{ $barangTersedia }} <span class="text-base font-semibold text-emerald-600/60">Unit</span></p>
            <p class="text-xs text-slate-500 mt-2">Siap untuk diajukan peminjaman</p>
        </div>

        <!-- Sedang Dipinjam (Kuning / Amber) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:border-amber-300 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Sedang Dipinjam</span>
                <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-extrabold text-amber-600">{{ $sedangDipinjam }} <span class="text-base font-semibold text-amber-600/60">Unit</span></p>
            <p class="text-xs text-slate-500 mt-2">Transaksi peminjaman aktif</p>
        </div>

        <!-- Terlambat / Overdue (Merah / Rose) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:border-rose-300 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Terlambat (Overdue)</span>
                <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-extrabold text-rose-600">{{ $terlambat }} <span class="text-base font-semibold text-rose-600/60">Unit</span></p>
            <p class="text-xs text-slate-500 mt-2">Melewati tenggat pengembalian</p>
        </div>
    </div>

    <!-- Statistik Kategori Barang -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Statistik Kategori Barang</h2>
                <p class="text-xs text-slate-500">Distribusi ketersediaan unit berdasarkan kategori inventaris.</p>
            </div>
            <a href="{{ route('items.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Kelola Katalog Barang →</a>
        </div>

        @if ($categoryStats->isEmpty())
            <p class="text-sm text-slate-500">Belum ada data barang terdaftar.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($categoryStats as $cat)
                    @php
                        $pct = $cat->total_unit > 0 ? round(($cat->available_unit / $cat->total_unit) * 100) : 0;
                    @endphp
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-sm font-bold text-slate-900">{{ $cat->kategori }}</span>
                            <span class="text-xs font-mono text-slate-500">{{ $cat->jenis_count }} jenis</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-600 mb-2">
                            <span>Tersedia: <strong>{{ $cat->available_unit }}</strong> / {{ $cat->total_unit }} unit</span>
                            <span class="font-mono font-semibold text-blue-600">{{ $pct }}%</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden">
                            <div class="h-full rounded-full bg-blue-600" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Tabel 5 Transaksi Peminjaman Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">5 Transaksi Peminjaman Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pengajuan terbaru yang memerlukan pemantauan status.</p>
            </div>
            <a href="{{ route('peminjaman.index') }}" class="text-xs font-semibold px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 self-start transition-colors">
                Lihat Semua Data →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-6">Kode TRX</th>
                        <th class="py-3.5 px-6">Nama Peminjam</th>
                        <th class="py-3.5 px-6">Nama Barang</th>
                        <th class="py-3.5 px-6">Tenggat</th>
                        <th class="py-3.5 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($recentTransactions as $trx)
                        @php
                            $isOverdue = $trx->is_overdue;
                            $badgeClass = match (true) {
                                $isOverdue => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                $trx->status === 'borrowed' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                                $trx->status === 'pending' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                $trx->status === 'approved' => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
                                $trx->status === 'returned' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                default => 'bg-slate-100 text-slate-700 border-slate-200/80',
                            };
                            $badgeLabel = $isOverdue ? 'Terlambat' : match ($trx->status) {
                                'pending' => 'Pending',
                                'approved' => 'Disetujui',
                                'borrowed' => 'Dipinjam',
                                'returned' => 'Dikembalikan',
                                'rejected' => 'Ditolak',
                                default => ucfirst($trx->status),
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-blue-600">{{ $trx->transaction_code }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-900">{{ $trx->user?->name ?? '-' }}</td>
                            <td class="py-4 px-6 text-slate-600">{{ $trx->item?->nama_barang ?? '-' }} ({{ $trx->quantity }}x)</td>
                            <td class="py-4 px-6 font-mono text-xs {{ $isOverdue ? 'text-rose-600 font-semibold' : 'text-slate-500' }}">
                                {{ $trx->due_date?->format('Y-m-d') }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-6 text-center text-sm text-slate-500">
                                Belum ada transaksi peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection