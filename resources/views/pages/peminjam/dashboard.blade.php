@extends('layouts.app')

@section('title', 'Dashboard Peminjam - EquipLend')
@section('header', 'Dashboard Peminjam')

@section('content')
<div class="space-y-6">
    <!-- Banner Sambutan & Aksi Cepat -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Selamat Datang, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-slate-500 mt-1">
                Cek ketersediaan peralatan dan pantau status pengajuan peminjaman Anda.
            </p>
        </div>
        <a href="{{ route('peminjaman') }}"
           class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition shrink-0">
            + Ajukan Peminjaman Barang
        </a>
    </div>

    <!-- 4 Kartu Ringkasan Status Peminjaman Pribadi -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Menunggu Persetujuan</p>
            <p class="text-2xl font-bold text-amber-600 mt-2">{{ $stats['menunggu'] }} Pengajuan</p>
            <p class="text-xs text-slate-400 mt-1">Menunggu verifikasi Admin</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Peminjaman Aktif</p>
            <p class="text-2xl font-bold text-indigo-600 mt-2">{{ $stats['dipinjam'] }} Transaksi</p>
            <p class="text-xs text-slate-400 mt-1">Disetujui / sedang dipinjam</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Terlambat (Overdue)</p>
            <p class="text-2xl font-bold text-red-600 mt-2">{{ $stats['terlambat'] }} Transaksi</p>
            <p class="text-xs text-slate-400 mt-1">Segera kembalikan ke pengelola</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Riwayat Selesai</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $stats['selesai'] }} Transaksi</p>
            <p class="text-xs text-slate-400 mt-1">Barang sudah dikembalikan</p>
        </div>
    </div>

    <!-- Katalog Barang Siap Pinjam -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Barang Tersedia untuk Dipinjam</h3>
                <p class="text-xs text-slate-500">Inventaris dengan stok ready saat ini</p>
            </div>
            <a href="{{ route('peminjaman') }}" class="text-xs font-semibold text-slate-900 hover:underline">
                Lihat Semua Katalog &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse ($availableItems as $item)
                <div class="rounded-xl border border-slate-200 p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700">
                                {{ $item->kategori }}
                            </span>
                            <span class="text-xs font-semibold text-emerald-600">
                                Stok: {{ $item->stok_tersedia }}/{{ $item->stok_total }}
                            </span>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">{{ $item->nama_barang }}</h4>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $item->deskripsi ?? 'Tersedia untuk kegiatan akademik/operasional.' }}</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[11px] text-slate-400">{{ $item->kode_barang }}</span>
                        <a href="{{ route('peminjaman', ['item_id' => $item->id]) }}"
                           class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                            Pinjam Barang &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500 col-span-3">Belum ada katalog barang tersedia.</p>
            @endforelse
        </div>
    </div>

    <!-- Riwayat Peminjaman Terbaru Saya -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">5 Pengajuan Peminjaman Terakhir Anda</h3>
            <a href="{{ route('peminjaman') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                Kelola Semua &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Kode TRX</th>
                        <th class="px-6 py-3">Nama Barang</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Tgl Pinjam</th>
                        <th class="px-6 py-3">Tenggat</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($recentBorrowings as $trx)
                        @php
                            $overdue = $trx->isOverdue();
                            $badgeClass = match(true) {
                                $overdue => 'bg-red-100 text-red-700',
                                $trx->status === 'Pending' => 'bg-amber-100 text-amber-800',
                                $trx->status === 'Approved' => 'bg-blue-100 text-blue-700',
                                $trx->status === 'Borrowed' => 'bg-indigo-100 text-indigo-700',
                                $trx->status === 'Returned' => 'bg-emerald-100 text-emerald-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr>
                            <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-700">{{ $trx->kode_trx }}</td>
                            <td class="px-6 py-3.5 font-medium text-slate-900">{{ $trx->item->nama_barang ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $trx->jumlah }} unit</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $trx->tanggal_pinjam }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $trx->tanggal_tenggat }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $overdue ? 'Terlambat' : $trx->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                                Anda belum memiliki riwayat peminjaman barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection