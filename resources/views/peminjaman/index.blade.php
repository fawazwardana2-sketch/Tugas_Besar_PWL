@extends('layouts.app')

@section('title', 'Pengelolaan Peminjaman — EquipLend')
@section('breadcrumb', 'Transaksi / Pengelolaan Peminjaman')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pengelolaan Peminjaman</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola pengajuan, persetujuan, serah terima, dan pengembalian peralatan.</p>
        </div>

        <button type="button" onclick="openModal('add-borrow-modal')"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm shadow-md transition-all self-start cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Transaksi Peminjaman
        </button>
    </div>

    <!-- Search & Filter Status (Sesuai Gambar 3 Proposal) -->
    <form method="GET" action="{{ route('peminjaman.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari peminjam / NIM / barang / kode TRX..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">

        <select name="status"
                class="sm:w-52 px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
            <option value="borrowed" {{ request('status') === 'borrowed' ? 'selected' : '' }}>Dipinjam (Borrowed)</option>
            <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Terlambat (Overdue)</option>
            <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Dikembalikan (Returned)</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
        </select>

        <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm transition-colors cursor-pointer">
            Cari
        </button>

        @if (request()->filled('search') || request()->filled('status'))
            <a href="{{ route('peminjaman.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-sm text-center">
                Reset
            </a>
        @endif
    </form>

    <!-- Tabel Transaksi Peminjaman -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">ID TRX</th>
                        <th class="py-3.5 px-5">Peminjam & NIM</th>
                        <th class="py-3.5 px-5">Barang & Kategori</th>
                        <th class="py-3.5 px-5">Tgl Pinjam</th>
                        <th class="py-3.5 px-5">Tgl Tenggat</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi / CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($borrowings as $trx)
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
                            <td class="py-4 px-5 font-mono text-xs font-semibold text-blue-600 whitespace-nowrap">
                                {{ $trx->transaction_code }}
                            </td>
                            <td class="py-4 px-5">
                                <p class="font-semibold text-slate-900">{{ $trx->user?->name ?? '-' }}</p>
                                <p class="text-xs font-mono text-slate-500">{{ $trx->user?->nim ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-5">
                                <p class="font-semibold text-slate-800">{{ $trx->item?->nama_barang ?? '-' }} <span class="font-mono text-xs text-slate-500">({{ $trx->quantity }}x)</span></p>
                                <p class="text-xs text-slate-500">{{ $trx->item?->kategori ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-5 font-mono text-xs text-slate-600 whitespace-nowrap">
                                {{ $trx->borrow_date?->format('Y-m-d') }}
                            </td>
                            <td class="py-4 px-5 font-mono text-xs whitespace-nowrap {{ $isOverdue ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                                {{ $trx->due_date?->format('Y-m-d') }}
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>
                                @if ($trx->status === 'returned' && $trx->return_condition)
                                    <span class="block text-[11px] text-slate-500 mt-1">Kondisi: {{ ucfirst($trx->return_condition) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap space-x-1.5">
                                @if (Auth::user()->role === 'admin')
                                    @if ($trx->status === 'pending')
                                        <form action="{{ route('peminjaman.status', $trx) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-indigo-50 hover:bg-indigo-100 text-indigo-700 cursor-pointer">Setujui</button>
                                        </form>
                                        <form action="{{ route('peminjaman.status', $trx) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 cursor-pointer">Tolak</button>
                                        </form>
                                    @elseif ($trx->status === 'approved')
                                        <form action="{{ route('peminjaman.status', $trx) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="borrowed">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 hover:bg-blue-100 text-blue-700 cursor-pointer">Serahkan</button>
                                        </form>
                                    @elseif ($trx->status === 'borrowed')
                                        <button type="button"
                                                onclick="openReturnModal({{ $trx->id }}, '{{ $trx->transaction_code }}')"
                                                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 cursor-pointer">
                                            Kembalikan
                                        </button>
                                    @endif

                                    @if (!in_array($trx->status, ['approved', 'borrowed']))
                                        <form action="{{ route('peminjaman.destroy', $trx) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Hapus transaksi {{ $trx->transaction_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                @else
                                    @if ($trx->status === 'pending')
                                        <form action="{{ route('peminjaman.destroy', $trx) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Batalkan pengajuan {{ $trx->transaction_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 cursor-pointer">Batalkan</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-6 text-center text-sm text-slate-500">
                                Belum ada transaksi peminjaman yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 text-xs text-slate-500">
            Menampilkan {{ $borrowings->count() }} transaksi
        </div>
    </div>

    <!-- Modal Tambah Transaksi Peminjaman -->
    <div id="add-borrow-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Ajukan Peminjaman Barang</h3>
                <button type="button" onclick="closeModal('add-borrow-modal')" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
            </div>
            <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Pilih Barang</label>
                    <select name="item_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:border-blue-600">
                        <option value="">-- Pilih peralatan tersedia --</option>
                        @foreach ($availableItems as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_barang }} (Tersedia: {{ $item->stok_tersedia }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Jumlah Unit</label>
                    <input type="number" name="quantity" min="1" value="1" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Tgl Pinjam</label>
                        <input type="date" name="borrow_date" required value="{{ date('Y-m-d') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Tgl Tenggat</label>
                        <input type="date" name="due_date" required value="{{ date('Y-m-d', strtotime('+3 days')) }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('add-borrow-modal')" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-sm font-semibold text-white cursor-pointer">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    @if (Auth::user()->role === 'admin')
        <!-- Modal Catat Pengembalian -->
        <div id="return-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Catat Pengembalian <span id="return-trx-code" class="font-mono text-blue-600"></span></h3>
                    <button type="button" onclick="closeModal('return-modal')" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
                </div>
                <form id="return-form" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="returned">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kondisi Barang Saat Dikembalikan</label>
                        <select name="return_condition" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:border-blue-600">
                            <option value="baik">Baik / Normal</option>
                            <option value="rusak">Rusak</option>
                            <option value="hilang">Hilang</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('return-modal')" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-sm font-semibold text-white cursor-pointer">Konfirmasi Kembali</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function openReturnModal(id, code) {
        document.getElementById('return-form').action = '/peminjaman/' + id + '/status';
        document.getElementById('return-trx-code').textContent = code;
        openModal('return-modal');
    }
</script>
@endpush
