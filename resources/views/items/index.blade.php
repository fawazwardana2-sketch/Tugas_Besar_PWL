@extends('layouts.app')

@section('title', 'Data & Katalog Barang — EquipLend')
@section('breadcrumb', 'Inventaris / Data Barang')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Katalog & Data Barang</h1>
            <p class="text-sm text-slate-500 mt-1">Cek ketersediaan stok peralatan dan kelola inventaris EquipLend.</p>
        </div>

        @if (Auth::user()->role === 'admin')
            <button type="button" onclick="openAddItemModal()"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/20 transition-all self-start cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Barang
            </button>
        @else
            <a href="{{ route('peminjaman.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md shadow-blue-600/20 transition-all self-start">
                Ajukan Peminjaman →
            </a>
        @endif
    </div>

    <!-- Filter & Pencarian -->
    <form method="GET" action="{{ route('items.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode barang, nama, atau kategori..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">

        <select name="kategori"
                class="sm:w-52 px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" {{ request('kategori') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>

        <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm transition-colors cursor-pointer">
            Filter
        </button>

        @if (request()->filled('search') || request()->filled('kategori'))
            <a href="{{ route('items.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-sm text-center">
                Reset
            </a>
        @endif
    </form>

    <!-- Tabel Katalog Barang -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-6">Kode</th>
                        <th class="py-3.5 px-6">Nama Barang</th>
                        <th class="py-3.5 px-6">Kategori</th>
                        <th class="py-3.5 px-6">Stok Total</th>
                        <th class="py-3.5 px-6">Tersedia</th>
                        <th class="py-3.5 px-6">Status</th>
                        @if (Auth::user()->role === 'admin')
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($items as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 font-mono text-xs font-semibold text-blue-600">{{ $item->kode_barang }}</td>
                            <td class="py-4 px-6 font-semibold text-slate-900">{{ $item->nama_barang }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-700">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-mono text-xs text-slate-600">{{ $item->stok_total }} Unit</td>
                            <td class="py-4 px-6 font-mono text-xs font-bold {{ $item->stok_tersedia > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $item->stok_tersedia }} Unit
                            </td>
                            <td class="py-4 px-6">
                                @if ($item->stok_tersedia > 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">Tersedia</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">Habis</span>
                                @endif
                            </td>
                            @if (Auth::user()->role === 'admin')
                                <td class="py-4 px-6 text-right whitespace-nowrap space-x-2">
                                    <button type="button"
                                            onclick='openEditItemModal(@json($item))'
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 cursor-pointer">
                                        Edit
                                    </button>
                                    <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Hapus barang {{ $item->nama_barang }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role === 'admin' ? 7 : 6 }}" class="py-10 px-6 text-center text-sm text-slate-500">
                                Tidak ada data barang yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (Auth::user()->role === 'admin')
        <!-- Modal Tambah Barang -->
        <div id="add-item-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Tambah Barang Baru</h3>
                    <button type="button" onclick="closeModal('add-item-modal')" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
                </div>
                <form action="{{ route('items.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kode Barang</label>
                        <input type="text" name="kode_barang" required placeholder="Contoh: EQ-CAM-03"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Barang</label>
                        <input type="text" name="nama_barang" required placeholder="Contoh: Tripod Manfrotto"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                        <input type="text" name="kategori" required placeholder="Fotografi / Alat Kantor / Buku"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Total Stok</label>
                            <input type="number" name="stok_total" min="0" required value="1"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Stok Tersedia</label>
                            <input type="number" name="stok_tersedia" min="0" placeholder="Otomatis"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('add-item-modal')" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-sm font-semibold text-white cursor-pointer">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Barang -->
        <div id="edit-item-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Edit Data Barang</h3>
                    <button type="button" onclick="closeModal('edit-item-modal')" class="text-slate-400 hover:text-slate-600 text-xl leading-none cursor-pointer">&times;</button>
                </div>
                <form id="edit-item-form" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kode Barang</label>
                        <input id="edit-code" type="text" name="kode_barang" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Nama Barang</label>
                        <input id="edit-name" type="text" name="nama_barang" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Kategori</label>
                        <input id="edit-category" type="text" name="kategori" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Total Stok</label>
                            <input id="edit-total-stock" type="number" name="stok_total" min="0" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Stok Tersedia</label>
                            <input id="edit-available-stock" type="number" name="stok_tersedia" min="0" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-blue-600">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeModal('edit-item-modal')" class="px-4 py-2 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-sm font-semibold text-white cursor-pointer">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openAddItemModal() {
        document.getElementById('add-item-modal').classList.remove('hidden');
    }
    function openEditItemModal(item) {
        document.getElementById('edit-item-form').action = '/items/' + item.id;
        document.getElementById('edit-code').value = item.kode_barang;
        document.getElementById('edit-name').value = item.nama_barang;
        document.getElementById('edit-category').value = item.kategori;
        document.getElementById('edit-total-stock').value = item.stok_total;
        document.getElementById('edit-available-stock').value = item.stok_tersedia;
        document.getElementById('edit-item-modal').classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>
@endpush
