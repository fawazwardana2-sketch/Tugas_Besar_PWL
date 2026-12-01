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

        <button onclick="showToast('Data statistik berhasil diperbarui!')"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm border border-slate-200 shadow-xs transition-all self-start cursor-pointer">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            Refresh Data
        </button>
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
            <p class="text-3xl font-extrabold text-slate-900">45 <span class="text-base font-semibold text-slate-400">Unit</span></p>
            <p class="text-xs text-slate-500 mt-2">3 Kategori Peralatan Terdaftar</p>
        </div>

        <!-- Barang Tersedia (Hijau / Emerald) -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs hover:border-emerald-300 transition-colors">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Barang Tersedia</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
            </div>
            <p class="text-3xl font-extrabold text-emerald-600">38 <span class="text-base font-semibold text-emerald-600/60">Unit</span></p>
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
            <p class="text-3xl font-extrabold text-amber-600">5 <span class="text-base font-semibold text-amber-600/60">Unit</span></p>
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
            <p class="text-3xl font-extrabold text-rose-600">2 <span class="text-base font-semibold text-rose-600/60">Unit</span></p>
            <p class="text-xs text-slate-500 mt-2">Melewati tenggat pengembalian</p>
        </div>
    </div>

    <!-- Tabel 5 Transaksi Peminjaman Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900">5 Transaksi Peminjaman Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar pengajuan terbaru yang memerlukan pemantauan status.</p>
            </div>
            <span class="text-xs font-mono px-3 py-1.5 rounded-lg bg-slate-100 text-slate-600 self-start">Menampilkan 5 data terkini</span>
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
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-mono text-xs font-semibold text-blue-600">TRX-001</td>
                        <td class="py-4 px-6 font-semibold text-slate-900">Faisal Fajari</td>
                        <td class="py-4 px-6 text-slate-600">Sony Alpha A7 IV</td>
                        <td class="py-4 px-6 font-mono text-xs text-slate-500">2026-11-05</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">Dipinjam</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-mono text-xs font-semibold text-blue-600">TRX-002</td>
                        <td class="py-4 px-6 font-semibold text-slate-900">Fahmi Sugiharto</td>
                        <td class="py-4 px-6 text-slate-600">Proyektor Epson EB-X500</td>
                        <td class="py-4 px-6 font-mono text-xs text-slate-500">2026-11-04</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">Pending</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-mono text-xs font-semibold text-blue-600">TRX-003</td>
                        <td class="py-4 px-6 font-semibold text-slate-900">Rizal Fathan M.R</td>
                        <td class="py-4 px-6 text-slate-600">Buku Clean Code - Martin</td>
                        <td class="py-4 px-6 font-mono text-xs text-rose-600 font-semibold">2026-11-01</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">Terlambat</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-mono text-xs font-semibold text-blue-600">TRX-004</td>
                        <td class="py-4 px-6 font-semibold text-slate-900">Lukman Nur Hakim</td>
                        <td class="py-4 px-6 text-slate-600">Lensa FE 24-70mm GM</td>
                        <td class="py-4 px-6 font-mono text-xs text-slate-500">2026-11-08</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/80">Disetujui</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-mono text-xs font-semibold text-blue-600">TRX-005</td>
                        <td class="py-4 px-6 font-semibold text-slate-900">Annisa Rahma</td>
                        <td class="py-4 px-6 text-slate-600">Laser Presenter Clicker</td>
                        <td class="py-4 px-6 font-mono text-xs text-slate-500">2026-10-25</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">Dikembalikan</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection