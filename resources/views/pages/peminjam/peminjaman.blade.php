@extends('layouts.app')

@section('title', 'Peminjaman Barang - EquipLend')
@section('header', 'Pinjam & Riwayat Barang')

@section('content')
<div class="space-y-6">
    <!-- Grid Atas: Form Pengajuan Peminjaman + Katalog Cek Stok -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Pengajuan Peminjaman -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-base font-bold text-slate-900">Form Pengajuan Peminjaman</h2>
            <p class="text-xs text-slate-500 mt-1 mb-5">Pilih barang yang tersedia dan tentukan jadwal peminjaman.</p>

            <form method="POST" action="{{ route('peminjaman.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="item_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Barang</label>
                    <select id="item_id" name="item_id" required
                            class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                        <option value="">-- Pilih Barang Tersedia --</option>
                        @foreach ($items->where('stok_tersedia', '>', 0) as $item)
                            <option value="{{ $item->id }}"
                                {{ (string) old('item_id', request('item_id')) === (string) $item->id ? 'selected' : '' }}>
                                [{{ $item->kategori }}] {{ $item->nama_barang }} (Sisa: {{ $item->stok_tersedia }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jumlah" class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Unit</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah', 1) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="tanggal_pinjam" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Pinjam</label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                               value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                    </div>

                    <div>
                        <label for="tanggal_tenggat" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Kembali</label>
                        <input type="date" id="tanggal_tenggat" name="tanggal_tenggat"
                               value="{{ old('tanggal_tenggat', now()->addDays(3)->toDateString()) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="keperluan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keperluan Peminjaman</label>
                    <input type="text" id="keperluan" name="keperluan" value="{{ old('keperluan') }}" required
                           placeholder="Contoh: Praktikum Pemrograman Web / Dokumentasi Acara"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-slate-900 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                    Kirim Pengajuan Peminjaman
                </button>
            </form>
        </div>

        <!-- Katalog Inventaris Barang (Read Only untuk Peminjam) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Katalog Ketersediaan Barang</h2>
                    <p class="text-xs text-slate-500">Cek stok real-time sebelum mengajukan peminjaman</p>
                </div>

                <form method="GET" action="{{ route('peminjaman') }}" class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
                           class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    <select name="kategori" onchange="this.form.submit()"
                            class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                        <option value="Semua">Semua Kategori</option>
                        <option value="Buku" {{ request('kategori') === 'Buku' ? 'selected' : '' }}>Buku</option>
                        <option value="Alat Kantor" {{ request('kategori') === 'Alat Kantor' ? 'selected' : '' }}>Alat Kantor</option>
                        <option value="Fotografi" {{ request('kategori') === 'Fotografi' ? 'selected' : '' }}>Fotografi</option>
                    </select>
                </form>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Nama Barang</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Kondisi</th>
                            <th class="px-4 py-3">Stok</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($items as $item)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $item->kode_barang }}</td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-900">{{ $item->nama_barang }}</p>
                                    @if ($item->deskripsi)
                                        <p class="text-xs text-slate-500">{{ $item->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                        {{ $item->kategori }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $item->kondisi }}</td>
                                <td class="px-4 py-3">
                                    @if ($item->stok_tersedia > 0)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                            Tersedia ({{ $item->stok_tersedia }}/{{ $item->stok_total }})
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                            Habis Dipinjam
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                    Tidak ada barang yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Pengajuan & Status Peminjaman Milik Peminjam -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="text-base font-bold text-slate-900">Riwayat &amp; Status Peminjaman Saya</h2>
            <p class="text-xs text-slate-500">Pengajuan berstatus Pending dapat dibatalkan sebelum diverifikasi Admin.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3">ID TRX</th>
                        <th class="px-6 py-3">Barang</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Jadwal Pinjam</th>
                        <th class="px-6 py-3">Keperluan</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($myBorrowings as $trx)
                        @php
                            $overdue = $trx->isOverdue();
                            $badgeClass = match(true) {
                                $overdue => 'bg-red-100 text-red-700',
                                $trx->status === 'Pending' => 'bg-amber-100 text-amber-800',
                                $trx->status === 'Approved' => 'bg-blue-100 text-blue-700',
                                $trx->status === 'Borrowed' => 'bg-indigo-100 text-indigo-700',
                                $trx->status === 'Returned' => 'bg-emerald-100 text-emerald-700',
                                $trx->status === 'Rejected' => 'bg-rose-100 text-rose-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr>
                            <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-700">{{ $trx->kode_trx }}</td>
                            <td class="px-6 py-3.5 font-medium text-slate-900">{{ $trx->item->nama_barang ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $trx->jumlah }} unit</td>
                            <td class="px-6 py-3.5 text-xs text-slate-600">
                                {{ $trx->tanggal_pinjam }} s/d {{ $trx->tanggal_tenggat }}
                                @if ($trx->tanggal_kembali)
                                    <span class="block text-emerald-600">Kembali: {{ $trx->tanggal_kembali }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-xs text-slate-600">{{ $trx->keperluan }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $overdue ? 'Terlambat' : $trx->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                @if ($trx->status === 'Pending')
                                    <form method="POST" action="{{ route('peminjaman.cancel', $trx->id) }}"
                                          onsubmit="return confirm('Batalkan pengajuan peminjaman ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 transition cursor-pointer">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-slate-500">
                                Belum ada pengajuan peminjaman. Silakan isi form di atas untuk meminjam barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection