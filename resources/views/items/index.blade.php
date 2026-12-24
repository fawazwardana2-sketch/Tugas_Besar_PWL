@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')
@section('page-subtitle', 'Kelola inventaris peralatan, kategori, dan ketersediaan stok')

@section('content')
    <div class="{{ auth()->user()->isAdmin() ? '' : 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' }}">
        @if (!auth()->user()->isAdmin())
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Katalog &amp; Data Barang</h1>
                    <p class="mt-1 text-sm text-zinc-500">Daftar inventaris dan ketersediaan stok terbaru.</p>
                </div>
                <a href="{{ route('peminjaman.create') }}" class="inline-flex w-fit items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">
                    Ajukan Peminjaman
                </a>
            </div>
        @endif

        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-zinc-100 p-5 lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('items.index') }}" class="flex flex-1 flex-wrap gap-2 lg:max-w-xl">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari kode barang, nama, atau kategori..."
                           class="min-w-[200px] flex-1 rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-sm text-zinc-800 placeholder-zinc-400 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/15">
                    <select name="kategori"
                            class="rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm text-zinc-700 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/15">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">Filter</button>
                    @if (request()->filled('search') || request()->filled('kategori'))
                        <a href="{{ route('items.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-zinc-500 hover:text-zinc-700">Reset</a>
                    @endif
                </form>

                @if (auth()->user()->isAdmin())
                    <button type="button" onclick="openModal('add-item-modal')"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-800">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Barang
                    </button>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-100 text-left text-sm">
                    <thead class="bg-zinc-50/80 text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-6 py-3">Kode</th>
                            <th class="px-6 py-3">Barang</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3 text-center">Stok Total</th>
                            <th class="px-6 py-3 text-center">Tersedia</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            @if (auth()->user()->isAdmin())
                                <th class="px-6 py-3 text-right">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($items as $item)
                            <tr class="transition hover:bg-zinc-50/70">
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <span class="rounded-lg bg-zinc-100 px-2.5 py-1 font-mono text-xs font-semibold text-zinc-800">{{ $item->kode_barang }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->nama_barang }}" class="h-10 w-14 shrink-0 rounded-lg border border-zinc-200 bg-zinc-100 object-cover">
                                        <p class="font-semibold text-zinc-900">{{ $item->nama_barang }}</p>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-zinc-600">{{ $item->kategori }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-center tabular-nums text-zinc-700">{{ $item->stok_total }}<small class="block text-zinc-500">{{ $item->stok_rusak }} rusak · {{ $item->stok_hilang }} hilang · {{ $item->stok_verifikasi }} perlu dicek</small></td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-center font-bold tabular-nums text-zinc-900">{{ $item->stok_tersedia }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $item->stok_tersedia > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                        {{ $item->stok_tersedia > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                </td>
                                @if (auth()->user()->isAdmin())
                                    <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button" onclick='openEditItemModal(@json($item))'
                                                    class="rounded-lg bg-zinc-100 px-3 py-1.5 text-xs font-semibold text-zinc-900 hover:bg-zinc-200">
                                                Edit
                                            </button>
                                            <form action="{{ route('items.destroy', $item) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus barang {{ addslashes($item->nama_barang) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="px-6 py-10 text-center text-sm text-zinc-500">
                                    Tidak ada data barang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if (auth()->user()->isAdmin())
        <!-- Modal Tambah Barang -->
        <div id="add-item-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold tracking-tight text-zinc-900">Tambah Barang Baru</h3>
                    <button type="button" onclick="closeModal('add-item-modal')" class="rounded-lg p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-900">&times;</button>
                </div>
                <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" class="max-h-[72vh] space-y-4 overflow-y-auto pr-2">
                    <label class="block text-sm">Foto barang · JPG, PNG, WebP hingga 2 MB
                        <input class="block w-full py-2 text-xs" type="file" accept="image/png,image/jpeg,image/webp" name="photo">
                    </label>
                    @csrf
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Kode Barang</label>
                        <input type="text" name="kode_barang" required placeholder="Contoh: EQ-CAM-03"
                               class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 font-mono text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Nama Barang</label>
                        <input type="text" name="nama_barang" required placeholder="Contoh: Tripod Manfrotto"
                               class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Kategori</label>
                        <input type="text" list="category-list" name="kategori" required placeholder="Fotografi / Alat Kantor / Buku"
                               class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-zinc-700">Total Stok</label>
                            <input type="number" name="stok_total" min="0" required value="1"
                                   class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm tabular-nums text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-zinc-700">Otomatis saat disimpan</label>
                            <input type="number" disabled min="0" placeholder="Otomatis"
                                   class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm tabular-nums text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-zinc-100 pt-4">
                        <button type="button" onclick="closeModal('add-item-modal')" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit Barang -->
        <div id="edit-item-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
            <div class="w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold tracking-tight text-zinc-900">Edit Data Barang</h3>
                    <button type="button" onclick="closeModal('edit-item-modal')" class="rounded-lg p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-900">&times;</button>
                </div>
                <form id="edit-item-form" method="POST" enctype="multipart/form-data" class="max-h-[72vh] space-y-4 overflow-y-auto pr-2">
                    <label class="block text-sm">Foto barang · JPG, PNG, WebP hingga 2 MB
                        <input class="block w-full py-2 text-xs" type="file" accept="image/png,image/jpeg,image/webp" name="photo">
                    </label>
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Kode Barang</label>
                        <input id="edit-code" type="text" name="kode_barang" required
                               class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 font-mono text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Nama Barang</label>
                        <input id="edit-name" type="text" name="nama_barang" required
                               class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Kategori</label>
                        <input id="edit-category" type="text" list="category-list" name="kategori" required
                               class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-zinc-700">Total Stok</label>
                            <input id="edit-total-stock" type="number" name="stok_total" min="0" required
                                   class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm tabular-nums text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-zinc-700">Otomatis saat disimpan</label>
                            <input id="edit-available-stock" type="number" disabled min="0" required
                                   class="w-full rounded-lg border border-zinc-300 px-3.5 py-2.5 text-sm tabular-nums text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-zinc-100 pt-4">
                        <button type="button" onclick="closeModal('edit-item-modal')" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
    <datalist id="category-list">@foreach($categories as $cat)<option value="{{ $cat }}"></option>@endforeach</datalist>
    {{ $items->links() }}
@endsection

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function openEditItemModal(item) {
        document.getElementById('edit-item-form').action = '/items/' + item.id;
        document.getElementById('edit-code').value = item.kode_barang;
        document.getElementById('edit-name').value = item.nama_barang;
        document.getElementById('edit-category').value = item.kategori;
        document.getElementById('edit-total-stock').value = item.stok_total;
        document.getElementById('edit-available-stock').value = item.stok_tersedia;
        openModal('edit-item-modal');
    }
</script>
@endpush
