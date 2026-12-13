@extends('layouts.app')

@section('title', 'Dashboard Admin - EquipLend')
@section('header', 'Dashboard Ringkasan Inventaris')

@section('content')
<div class="space-y-6">
    <!-- Header Dashboard Sesuai Wireframe Proposal -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Dashboard Ringkasan Inventaris</h1>
            <p class="text-sm text-slate-500">Pantau status barang dan sirkulasi peminjaman secara cepat</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.barang') }}"
               class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                + Kelola Barang
            </a>
            <a href="{{ route('admin.dashboard') }}"
               class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition">
                Refresh Data
            </a>
        </div>
    </div>

    <!-- 4 Kartu Statistik Utama Sesuai Proposal -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Barang</p>
            <p class="text-2xl font-bold text-slate-900 mt-2">{{ $stats['total_barang'] }} Unit</p>
            <p class="text-xs text-slate-400 mt-1">Seluruh aset terdaftar</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Barang Tersedia</p>
            <p class="text-2xl font-bold text-emerald-600 mt-2">{{ $stats['barang_tersedia'] }} Unit</p>
            <p class="text-xs text-slate-400 mt-1">Siap dipinjam peminjam</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Sedang Dipinjam</p>
            <p class="text-2xl font-bold text-indigo-600 mt-2">{{ $stats['sedang_dipinjam'] }} Unit</p>
            <p class="text-xs text-slate-400 mt-1">Status Approved / Borrowed</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Terlambat (Overdue)</p>
            <p class="text-2xl font-bold text-red-600 mt-2">{{ $stats['terlambat'] }} Transaksi</p>
            <p class="text-xs text-slate-400 mt-1">Melewati batas pengembalian</p>
        </div>
    </div>

    <!-- Distribusi Statistik Kategori Barang Sesuai Proposal (Buku, Alat Kantor, Fotografi) -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h3 class="text-base font-bold text-slate-900 mb-1">Statistik Kategori Barang</h3>
        <p class="text-xs text-slate-500 mb-4">Distribusi inventaris berdasarkan kategori di EquipLend</p>

        @php
            $maxUnit = max(1, array_sum($kategoriStats));
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($kategoriStats as $kategori => $jumlahUnit)
                @php
                    $persen = round(($jumlahUnit / $maxUnit) * 100);
                @endphp
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="flex items-center justify-between text-sm font-semibold text-slate-800 mb-2">
                        <span>{{ $kategori }}</span>
                        <span>{{ $jumlahUnit }} Unit ({{ $persen }}%)</span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-slate-900 rounded-full" style="width: {{ $persen }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tabel 5 Transaksi Peminjaman Terbaru Sesuai Proposal -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">5 Transaksi Peminjaman Terbaru</h3>
                <p class="text-xs text-slate-500">Transaksi terbaru yang membutuhkan verifikasi maupun pemantauan Admin</p>
            </div>
            <a href="{{ route('admin.peminjaman') }}" class="text-xs font-semibold text-slate-900 hover:underline">
                Lihat Semua Data &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Kode TRX</th>
                        <th class="px-6 py-3">Nama Peminjam</th>
                        <th class="px-6 py-3">Nama Barang</th>
                        <th class="px-6 py-3">Tenggat</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Verifikasi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($recentTransactions as $trx)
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
                            <td class="px-6 py-3.5 font-medium text-slate-900">{{ $trx->user->name ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $trx->item->nama_barang ?? '-' }} ({{ $trx->jumlah }})</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $trx->tanggal_tenggat }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $overdue ? 'Terlambat' : $trx->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                @if ($trx->status === 'Pending')
                                    <form method="POST" action="{{ route('admin.peminjaman.status', $trx->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 cursor-pointer">
                                            Setujui
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.peminjaman') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                                        Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                                Belum ada transaksi peminjaman masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection