@extends('layouts.app')

@section('title', 'Kelola Data Barang - EquipLend')
@section('header', 'Kelola Inventaris Barang (CRUD)')

@section('content')
<div class="space-y-6">
    <!-- Bar Filter, Pencarian & Tombol Tambah Barang -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <form method="GET" action="{{ route('admin.barang') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang..."
                   class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">

            <select name="kategori" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                <option value="Semua">Semua Kategori</option>
                <option value="Buku" {{ request('kategori') === 'Buku' ? 'selected' : '' }}>Buku</option>
                <option value="Alat Kantor" {{ request('kategori') === 'Alat Kantor' ? 'selected' : '' }}>Alat Kantor</option>
                <option value="Fotografi" {{ request('kategori') === 'Fotografi' ? 'selected' : '' }}>Fotografi</option>
            </select>

            <button type="submit"
                    class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer">
                Cari
            </button>
        </form>

        <button type="button" onclick="openModal('modalTambahBarang')"
                class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
            + Tambah Inventaris Barang
        </button>
    </div>

    <!-- Tabel CRUD Inventaris Barang -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-3.5">Kode</th>
                        <th class="px-6 py-3.5">Nama Barang</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Stok Tersedia / Total</th>
                        <th class="px-6 py-3.5">Kondisi</th>
                        <th class="px-6 py-3.5 text-right">Aksi (CRUD)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-6 py-4 font-mono text-xs font-semibold text-slate-700">{{ $item->kode_barang }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $item->nama_barang }}</p>
                                @if ($item->deskripsi)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $item->deskripsi }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $item->stok_tersedia }} / {{ $item->stok_total }} Unit
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">{{ $item->kondisi }}</td>
                            <td class="px-6 py-4 text-right space-x-1.5">
                                <button type="button"
                                        onclick='openEditBarang(@json($item))'
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-300 text-slate-700 hover:bg-slate-50 cursor-pointer">
                                    Edit
                                </button>

                                <form method="POST" action="{{ route('admin.barang.destroy', $item->id) }}" class="inline"
                                      onsubmit="return confirm('Hapus barang {{ $item->nama_barang }} dari inventaris?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-slate-500">
                                Belum ada data barang. Klik tombol <strong>+ Tambah Inventaris Barang</strong> untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div id="modalTambahBarang" class="fixed inset-0 z-50 hidden bg-slate-900/50 items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Tambah Inventaris Barang Baru</h3>
            <button type="button" onclick="closeModal('modalTambahBarang')" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.barang.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Barang</label>
                    <input type="text" name="kode_barang" required placeholder="BRG-007"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select name="kategori" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Buku">Buku</option>
                        <option value="Alat Kantor">Alat Kantor</option>
                        <option value="Fotografi">Fotografi</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" required placeholder="Contoh: Kamera Mirrorless Sony A6400"
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Total (Unit)</label>
                    <input type="number" name="stok_total" min="1" value="1" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi</label>
                    <select name="kondisi" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Perlu Perawatan">Perlu Perawatan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi / Kelengkapan</label>
                <textarea name="deskripsi" rows="2" placeholder="Keterangan singkat barang..."
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modalTambahBarang')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-900 text-xs font-semibold text-white hover:bg-slate-800 cursor-pointer">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Barang -->
<div id="modalEditBarang" class="fixed inset-0 z-50 hidden bg-slate-900/50 items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Edit Detail Inventaris Barang</h3>
            <button type="button" onclick="closeModal('modalEditBarang')" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
        </div>

        <form id="formEditBarang" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Barang</label>
                    <input type="text" id="edit_kode_barang" name="kode_barang" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select id="edit_kategori" name="kategori" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Buku">Buku</option>
                        <option value="Alat Kantor">Alat Kantor</option>
                        <option value="Fotografi">Fotografi</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Barang</label>
                <input type="text" id="edit_nama_barang" name="nama_barang" required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Stok Total (Unit)</label>
                    <input type="number" id="edit_stok_total" name="stok_total" min="1" required
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi</label>
                    <select id="edit_kondisi" name="kondisi" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Perlu Perawatan">Perlu Perawatan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="2"
                          class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modalEditBarang')"
                        class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-900 text-xs font-semibold text-white hover:bg-slate-800 cursor-pointer">Update Barang</button>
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

    function openEditBarang(item) {
        document.getElementById('formEditBarang').action = '/admin/barang/' + item.id;
        document.getElementById('edit_kode_barang').value = item.kode_barang;
        document.getElementById('edit_nama_barang').value = item.nama_barang;
        document.getElementById('edit_kategori').value = item.kategori;
        document.getElementById('edit_stok_total').value = item.stok_total;
        document.getElementById('edit_kondisi').value = item.kondisi;
        document.getElementById('edit_deskripsi').value = item.deskripsi || '';
        openModal('modalEditBarang');
    }
</script>
@endpush