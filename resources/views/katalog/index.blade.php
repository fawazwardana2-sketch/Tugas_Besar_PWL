@extends('layouts.guest')

@section('title', 'Katalog Peralatan')

@section('content')
    <!-- Shelf.nu-Style Centered Typographic Hero + Interactive Live Preview (No Hero Photo) -->
    <section class="border-b border-zinc-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 pb-12 pt-12 sm:px-6 lg:px-8 lg:pb-16 lg:pt-16">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-zinc-50 px-3 py-1 text-xs font-medium text-zinc-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span class="tabular-nums">{{ $totalAvailable }}</span> unit tersedia dari <span class="tabular-nums">{{ $totalItems }}</span> jenis peralatan
                </span>

                <h1 class="mt-5 text-3xl font-bold tracking-tight text-zinc-900 sm:text-5xl sm:leading-[1.1]">
                    Pinjam peralatan kampus untuk kegiatanmu.
                </h1>

                <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-zinc-500 sm:text-base">
                    Cari kamera, proyektor, atau buku. Pilih tanggal dan cek berapa unit yang bisa kamu pinjam.
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    @auth
                        <a href="{{ route('peminjaman.create') }}" class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                            Ajukan Peminjaman
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                            Mulai Sekarang
                        </a>
                    @endauth
                    <a href="#inventaris" class="rounded-lg border border-zinc-300 bg-white px-5 py-2.5 text-sm font-medium text-zinc-800 transition hover:bg-zinc-50">
                        Lihat Katalog
                    </a>
                </div>

                <p class="mt-5 text-xs text-zinc-400">
                    Stok real-time &nbsp;&bull;&nbsp; Verifikasi terstruktur &nbsp;&bull;&nbsp; Bukti siap cetak
                </p>
            </div>

            <!-- Interactive Tabbed Live Preview Frame -->
            <div class="mx-auto mt-10 max-w-5xl">
                <div class="mb-3 flex justify-center">
                    <div class="inline-flex items-center gap-1 rounded-full border border-zinc-200 bg-zinc-50 p-1">
                        <button type="button" data-preview-btn="inventaris" onclick="switchPreviewTab('inventaris')"
                                class="rounded-full bg-zinc-900 px-4 py-1.5 text-xs font-medium text-white transition">
                            Inventaris
                        </button>
                        <button type="button" data-preview-btn="kategori" onclick="switchPreviewTab('kategori')"
                                class="rounded-full px-4 py-1.5 text-xs font-medium text-zinc-600 transition hover:text-zinc-900">
                            Kategori
                        </button>
                        <button type="button" data-preview-btn="alur" onclick="switchPreviewTab('alur')"
                                class="rounded-full px-4 py-1.5 text-xs font-medium text-zinc-600 transition hover:text-zinc-900">
                            Alur Peminjaman
                        </button>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm">
                    <!-- Minimal App Window Header -->
                    <div class="flex items-center justify-between border-b border-zinc-200 bg-zinc-50/80 px-4 py-2.5">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-zinc-300"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-zinc-300"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-zinc-300"></span>
                            <span class="ml-2 text-xs font-medium text-zinc-600">EquipLend &mdash; Ringkasan Inventaris</span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-zinc-500">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Live Data
                        </span>
                    </div>

                    <!-- Tab: Inventaris -->
                    <div id="preview-tab-inventaris" class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-100 text-left text-sm">
                            <thead class="bg-white text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                                <tr>
                                    <th class="px-5 py-3">Kode</th>
                                    <th class="px-5 py-3">Nama Barang</th>
                                    <th class="px-5 py-3">Kategori</th>
                                    <th class="px-5 py-3 text-center">Stok</th>
                                    <th class="px-5 py-3 text-center">Status</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100">
                                @forelse ($previewItems as $pItem)
                                    @php $pAvail = $pItem->stok_tersedia > 0; @endphp
                                    <tr class="transition hover:bg-zinc-50/70">
                                        <td class="whitespace-nowrap px-5 py-3 font-mono text-xs font-medium text-zinc-600">{{ $pItem->kode_barang }}</td>
                                        <td class="whitespace-nowrap px-5 py-3 font-medium text-zinc-900">{{ $pItem->nama_barang }}</td>
                                        <td class="whitespace-nowrap px-5 py-3 text-xs text-zinc-500">{{ $pItem->kategori }}</td>
                                        <td class="whitespace-nowrap px-5 py-3 text-center font-medium tabular-nums text-zinc-700">{{ $pItem->stok_tersedia }} / {{ $pItem->stok_total }}</td>
                                        <td class="whitespace-nowrap px-5 py-3 text-center">
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $pAvail ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                                {{ $pAvail ? 'Tersedia' : 'Habis' }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3 text-right">
                                            @if ($pAvail)
                                                @auth
                                                    <a href="{{ route('peminjaman.create', ['item_id' => $pItem->id]) }}" class="rounded-md border border-zinc-200 bg-white px-2.5 py-1 text-xs font-medium text-zinc-800 hover:bg-zinc-50">
                                                        {{ auth()->user()->isAdmin() ? 'Kelola' : 'Pinjam' }}
                                                    </a>
                                                @else
                                                    <a href="{{ route('login') }}" class="rounded-md border border-zinc-200 bg-white px-2.5 py-1 text-xs font-medium text-zinc-800 hover:bg-zinc-50">
                                                        Masuk
                                                    </a>
                                                @endauth
                                            @else
                                                <span class="text-xs text-zinc-400">Habis</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-5 py-8 text-center text-sm text-zinc-500">Belum ada barang terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Tab: Kategori -->
                    <div id="preview-tab-kategori" class="hidden p-5">
                        @if ($categorySummary->isEmpty())
                            <p class="py-6 text-center text-sm text-zinc-500">Belum ada kategori barang.</p>
                        @else
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($categorySummary as $cat)
                                    @php $pct = $cat->total_unit > 0 ? round(($cat->available_unit / $cat->total_unit) * 100) : 0; @endphp
                                    <div class="rounded-lg border border-zinc-200 bg-zinc-50/50 p-4">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-semibold text-zinc-900">{{ $cat->kategori }}</p>
                                            <span class="font-mono text-xs text-zinc-500">{{ $cat->jenis_count }} jenis</span>
                                        </div>
                                        <div class="mt-3 flex items-center justify-between text-xs text-zinc-600">
                                            <span class="tabular-nums">{{ $cat->available_unit }} / {{ $cat->total_unit }} unit tersedia</span>
                                            <span class="font-mono font-semibold text-zinc-900">{{ $pct }}%</span>
                                        </div>
                                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-zinc-200">
                                            <div class="h-full rounded-full bg-zinc-900" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Tab: Alur Peminjaman -->
                    <div id="preview-tab-alur" class="hidden p-5">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="rounded-lg border border-zinc-200 bg-zinc-50/50 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-900">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> 1. Pending
                                    </span>
                                    <span class="font-mono text-lg font-bold tabular-nums text-zinc-900">{{ $flowStats['pending'] }}</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-zinc-500">Pengajuan baru menunggu verifikasi admin.</p>
                            </div>
                            <div class="rounded-lg border border-zinc-200 bg-zinc-50/50 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-900">
                                        <span class="h-1.5 w-1.5 rounded-full bg-zinc-900"></span> 2. Disetujui
                                    </span>
                                    <span class="font-mono text-lg font-bold tabular-nums text-zinc-900">{{ $flowStats['approved'] }}</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-zinc-500">Stok dialokasikan dan siap diserahterimakan.</p>
                            </div>
                            <div class="rounded-lg border border-zinc-200 bg-zinc-50/50 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-900">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> 3. Dipinjam
                                    </span>
                                    <span class="font-mono text-lg font-bold tabular-nums text-zinc-900">{{ $flowStats['borrowed'] }}</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-zinc-500">Barang sedang dipakai dan dipantau tenggatnya.</p>
                            </div>
                            <div class="rounded-lg border border-zinc-200 bg-zinc-50/50 p-4">
                                <div class="flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-900">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> 4. Dikembalikan
                                    </span>
                                    <span class="font-mono text-lg font-bold tabular-nums text-zinc-900">{{ $flowStats['returned'] }}</span>
                                </div>
                                <p class="mt-2 text-xs leading-relaxed text-zinc-500">Kondisi tercatat dan stok kembali otomatis.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Structured Toolbar & Inventory Grid -->
    <section id="inventaris" class="mx-auto max-w-7xl px-4 pb-8 pt-8 sm:px-6 lg:px-8">
        <h2 class="text-xl font-bold tracking-tight">Katalog peralatan</h2>
        <p class="mb-4 mt-1 text-sm text-zinc-600">
            @if($borrowDate)
                Stok tersedia untuk {{ $borrowDate }} sampai {{ $dueDate }}, termasuk hari pengembalian.
            @else
                Stok memperhitungkan semua reservasi aktif. Isi kedua tanggal untuk melihat ketersediaan sesuai jadwalmu.
            @endif
        </p>
        <form action="{{ route('katalog') }}#inventaris" method="GET"
              class="mb-6 grid grid-cols-1 gap-3 rounded-xl border border-zinc-200 bg-white p-3.5 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            @if ($kategori !== '')
                <input type="hidden" name="kategori" value="{{ $kategori }}">
            @endif
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <div class="sm:col-span-2 lg:col-span-5">
                <label for="search-q" class="mb-1 block text-xs font-medium text-zinc-600">Cari barang</label>
                <input type="text" id="search-q" name="q" value="{{ $q }}"
                       placeholder="Nama barang, kode inventaris, atau kategori..."
                       class="w-full rounded-lg border border-zinc-300 bg-zinc-50/50 px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
            </div>

            <div class="lg:col-span-3">
                <label for="search-mulai" class="mb-1 block text-xs font-medium text-zinc-600">Mulai pinjam</label>
                <input type="date" min="{{ today()->toDateString() }}" id="search-mulai" name="borrow_date" value="{{ $borrowDate }}"
                       class="w-full rounded-lg border border-zinc-300 bg-zinc-50/50 px-3 py-2 text-sm text-zinc-900 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
            </div>

            <div class="lg:col-span-3">
                <label for="search-kembali" class="mb-1 block text-xs font-medium text-zinc-600">Tenggat kembali</label>
                <input type="date" min="{{ today()->toDateString() }}" id="search-kembali" name="due_date" value="{{ $dueDate }}"
                       class="w-full rounded-lg border border-zinc-300 bg-zinc-50/50 px-3 py-2 text-sm text-zinc-900 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
            </div>

            <div class="lg:col-span-1">
                <button type="submit" class="w-full rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-zinc-800">
                    Cari
                </button>
            </div>
        </form>

        @php
            $baseQuery = array_filter([
                'q' => $q,
                'borrow_date' => $borrowDate,
                'due_date' => $dueDate,
            ]);
            $dateParams = array_filter([
                'borrow_date' => $borrowDate,
                'due_date' => $dueDate,
            ]);
        @endphp

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('katalog', array_filter(array_merge($baseQuery, ['status' => $status]))) }}"
                   class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition {{ $kategori === '' ? 'bg-zinc-900 text-white' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-zinc-400' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('katalog', array_filter(array_merge($baseQuery, ['kategori' => $cat, 'status' => $status]))) }}"
                       class="rounded-lg px-3.5 py-1.5 text-sm font-medium transition {{ $kategori === $cat ? 'bg-zinc-900 text-white' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-zinc-400' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('katalog', array_filter(array_merge($baseQuery, ['kategori' => $kategori, 'status' => $status === 'Tersedia' ? '' : 'Tersedia']))) }}"
                   class="inline-flex items-center gap-2 font-medium {{ $status === 'Tersedia' ? 'text-zinc-900' : 'text-zinc-500 hover:text-zinc-900' }}">
                    <span class="h-2 w-2 rounded-full {{ $status === 'Tersedia' ? 'bg-emerald-500' : 'bg-zinc-300' }}"></span>
                    Tersedia saja
                </a>
                <span class="text-zinc-300">|</span>
                <span class="tabular-nums text-zinc-500">{{ $items->total() }} barang</span>
                @if ($q !== '' || $status !== '' || $kategori !== '' || $borrowDate !== '' || $dueDate !== '')
                    <a href="{{ route('katalog') }}" class="font-medium text-zinc-900 underline underline-offset-4 hover:text-zinc-600">Reset</a>
                @endif
            </div>
        </div>

        @if ($items->isEmpty())
            <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50 p-14 text-center">
                <p class="text-base font-semibold text-zinc-900">Tidak ada barang yang cocok dengan filter ini.</p>
                <p class="mt-1 text-sm text-zinc-500">Ubah kata kunci pencarian atau pilih kategori lain.</p>
                <a href="{{ route('katalog') }}" class="mt-5 inline-flex rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                    Tampilkan semua barang
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    @php $available = $item->stok_tersedia > 0; @endphp
                    <article class="flex flex-col justify-between rounded-xl border border-zinc-200 bg-white transition hover:border-zinc-300 hover:shadow-xs">
                        <div class="flex flex-1 flex-col p-4">
                            <span class="inline-flex w-fit items-center gap-1.5 rounded-md border border-zinc-200 bg-zinc-50 px-2 py-0.5 text-xs font-medium text-zinc-800">
                                <span class="h-1.5 w-1.5 rounded-full {{ $available ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                {{ $available ? 'Tersedia' : 'Habis' }}
                            </span>
                            <div class="mb-4 mt-3">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h2 class="truncate text-sm font-semibold text-zinc-900">
                                        {{ $item->nama_barang }}
                                    </h2>
                                    <span class="shrink-0 font-mono text-[11px] text-zinc-500">{{ $item->kode_barang }}</span>
                                </div>
                                <p class="mt-1 text-xs text-zinc-500">
                                    {{ $item->kategori }} &middot; Total {{ $item->stok_total }} unit
                                </p>
                            </div>

                            <div class="mt-auto flex items-center justify-between gap-3 border-t border-zinc-100 pt-3">
                                <p class="tabular-nums">
                                    <span class="text-sm font-bold text-zinc-900">{{ $item->stok_tersedia }}</span>
                                    <span class="text-xs text-zinc-500">/ {{ $item->stok_total }} tersedia</span>
                                </p>

                                @if ($available)
                                    @auth
                                        <a href="{{ route('peminjaman.create', array_merge(['item_id' => $item->id], $dateParams)) }}"
                                           class="rounded-lg bg-zinc-900 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-zinc-800">
                                            {{ auth()->user()->isAdmin() ? 'Kelola' : 'Pinjam' }}
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}"
                                           class="rounded-lg bg-zinc-900 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-zinc-800">
                                            Masuk
                                        </a>
                                    @endauth
                                @else
                                    <span class="text-xs font-medium text-zinc-400"><a href="#inventaris" class="text-blue-700">Cek tanggal lain</a></span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        {{ $items->links() }}
        <!-- Factual Workflow Summary -->
        <div class="mt-14 grid grid-cols-1 gap-8 border-t border-zinc-200 pt-9 md:grid-cols-3">
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">Pencatatan stok konsisten</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-zinc-500">Persetujuan mengalokasikan stok sesuai jadwal. Hanya barang yang kembali dalam kondisi baik yang langsung tersedia.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">Status peminjaman jelas</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-zinc-500">Setiap transaksi mengikuti tahap Pending, Disetujui, Dipinjam, hingga Dikembalikan beserta catatan kondisi barang.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-zinc-900">Bukti serah terima siap cetak</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-zinc-500">Transaksi memiliki kode unik dan halaman bukti peminjaman yang dapat dicetak langsung untuk arsip.</p>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function switchPreviewTab(tab) {
        const tabs = ['inventaris', 'kategori', 'alur'];
        tabs.forEach((name) => {
            const panel = document.getElementById('preview-tab-' + name);
            const btn = document.querySelector('[data-preview-btn="' + name + '"]');
            if (panel) {
                panel.classList.toggle('hidden', name !== tab);
            }
            if (btn) {
                btn.className = name === tab
                    ? 'rounded-full bg-zinc-900 px-4 py-1.5 text-xs font-medium text-white transition'
                    : 'rounded-full px-4 py-1.5 text-xs font-medium text-zinc-600 transition hover:text-zinc-900';
            }
        });
    }
</script>
@endpush
