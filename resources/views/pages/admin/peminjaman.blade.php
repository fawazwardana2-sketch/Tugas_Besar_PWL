@extends('layouts.app')

@section('title', 'Pengelolaan Peminjaman - EquipLend')
@section('header', 'Pengelolaan Peminjaman')

@section('content')
<div class="space-y-6">
    <!-- Bar Filter Status, Pencarian & Tambah Transaksi Sesuai Wireframe Proposal -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <form method="GET" action="{{ route('admin.peminjaman') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari peminjam / barang / TRX..."
                   class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">

            <select name="status" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                <option value="Semua">Semua Status</option>
                <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Approved" {{ request('status') === 'Approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                <option value="Borrowed" {{ request('status') === 'Borrowed' ? 'selected' : '' }}>Dipinjam (Borrowed)</option>
                <option value="Overdue" {{ request('status') === 'Overdue' ? 'selected' : '' }}>Terlambat (Overdue)</option>
                <option value="Returned" {{ request('status') === 'Returned' ? 'selected' : '' }}>Dikembalikan (Returned)</option>
                <option value="Rejected" {{ request('status') === 'Rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
            </select>

            <button type="submit"
                    class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                Filter
            </button>
        </form>

        <button type="button" onclick="openModal('modalTambahTrx')"
                class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
            + Tambah Transaksi Peminjaman
        </button>
    </div>

    <!-- Tabel Pengelolaan Peminjaman (CRUD Status & Kondisi Pengembalian) -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">ID TRX</th>
                        <th class="px-5 py-3.5">Peminjam</th>
                        <th class="px-5 py-3.5">Barang &amp; Kategori</th>
                        <th class="px-5 py-3.5">Tgl Pinjam</th>
                        <th class="px-5 py-3.5">Tgl Tenggat</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi (CRUD)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($borrowings as $trx)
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
                            <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-700">{{ $trx->kode_trx }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $trx->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $trx->user->email ?? '' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-900">{{ $trx->item->nama_barang ?? '-' }} ({{ $trx->jumlah }} unit)</p>
                                <p class="text-xs text-slate-500">{{ $trx->item->kategori ?? '-' }} &bull; {{ $trx->keperluan }}</p>
                                @if ($trx->kondisi_kembali)
                                    <p class="text-[11px] text-emerald-700 mt-0.5">Kondisi Kembali: {{ $trx->kondisi_kembali }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">{{ $trx->tanggal_pinjam }}</td>
                            <td class="px-5 py-4 text-xs text-slate-600">{{ $trx->tanggal_tenggat }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                    {{ $overdue ? 'Terlambat' : $trx->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if ($trx->status === 'Pending')
                                        <form method="POST" action="{{ route('admin.peminjaman.status', $trx->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Approved">
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-900 text-white hover:bg-slate-800 cursor-pointer">
                                                Setujui
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.peminjaman.status', $trx->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-300 text-slate-700 hover:bg-slate-50 cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    @elseif ($trx->status === 'Approved')
                                        <form method="POST" action="{{ route('admin.peminjaman.status', $trx->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Borrowed">
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 text-white hover:bg-indigo-700 cursor-pointer">
                                                Serahkan
                                            </button>
                                        </form>
                                    @elseif ($trx->status === 'Borrowed')
                                        <button type="button"
                                                onclick="openReturnModal({{ $trx->id }}, '{{ $trx->kode_trx }}')"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 text-white hover:bg-emerald-700 cursor-pointer">
                                            Kembali
                                        </button>
                                    @endif

                                    <form method="POST" action="{{ route('admin.peminjaman.destroy', $trx->id) }}"
                                          onsubmit="return confirm('Hapus transaksi {{ $trx->kode_trx }} dari database?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-sm text-slate-500">
                                Tidak ada data transaksi peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-500">
            Menampilkan {{ $borrowings->count() }} transaksi peminjaman
        </div>
    </div>
</div>

<!-- Modal Tambah Transaksi Peminjaman Manual oleh Admin -->
<div id="modalTambahTrx" class="fixed inset-0 z-50 hidden bg-slate-900/50 items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Tambah Transaksi Peminjaman</h3>
            <button type="button" onclick="closeModal('modalTambahTrx')" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.peminjaman.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Peminjam</label>
                <select name="user_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Peminjam --</option>
                    @foreach ($peminjamList as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Barang</label>
                <select name="item_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Barang Tersedia --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_barang }} (Sisa: {{ $item->stok_tersedia }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Unit</label>
                    <input type="number" name="jumlah" min="1" value="1" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status Awal</label>
                    <select name="status" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Borrowed">Langsung Dipinjam (Borrowed)</option>
                        <option value="Approved">Disetujui (Approved)</option>
                        <option value="Pending">Pending</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" value="{{ now()->toDateString() }}" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Tenggat</label>
                    <input type="date" name="tanggal_tenggat" value="{{ now()->addDays(3)->toDateString() }}" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keperluan</label>
                <input type="text" name="keperluan" placeholder="Keperluan penggunaan..."
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modalTambahTrx')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-900 text-xs font-semibold text-white hover:bg-slate-800 cursor-pointer">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Catat Kondisi Pengembalian Barang (Sesuai Proposal) -->
<div id="modalReturnTrx" class="fixed inset-0 z-50 hidden bg-slate-900/50 items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Verifikasi Pengembalian (<span id="returnKodeTrx"></span>)</h3>
            <button type="button" onclick="closeModal('modalReturnTrx')" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <form id="formReturnTrx" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="Returned">

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi Barang Saat Dikembalikan</label>
                <select name="kondisi_kembali" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="Baik">Baik / Lengkap</option>
                    <option value="Rusak Ringan">Rusak Ringan</option>
                    <option value="Perlu Perawatan">Perlu Perawatan</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Pengelola (Opsional)</label>
                <input type="text" name="catatan_admin" placeholder="Contoh: Kelengkapan kabel dan tas lengkap"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modalReturnTrx')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 text-xs font-semibold text-white hover:bg-emerald-700 cursor-pointer">Konfirmasi Kembali</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function openReturnModal(id, kodeTrx) {
        document.getElementById('formReturnTrx').action = '/admin/peminjaman/' + id + '/status';
        document.getElementById('returnKodeTrx').textContent = kodeTrx;
        openModal('modalReturnTrx');
    }
</script>
@endpush