@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan inventaris peralatan & sirkulasi peminjaman')

@section('content')
    @if (auth()->user()->isAdmin())
        <!-- 4 Kartu Statistik Utama -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('items.index') }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-zinc-500">Total Barang</p>
                        <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ number_format($totalBarang, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-zinc-500">{{ $totalKategori }} kategori terdaftar</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('items.index') }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-zinc-500">Barang Tersedia</p>
                        <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ number_format($barangTersedia, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-zinc-500">Unit siap dipinjam</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('peminjaman.index', ['status' => 'borrowed']) }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-zinc-500">Sedang Dipinjam</p>
                        <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ number_format($sedangDipinjam, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-zinc-500">Unit pada transaksi aktif</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('peminjaman.index', ['status' => 'overdue']) }}" class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-zinc-400">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-zinc-500">Terlambat (Overdue)</p>
                        <p class="mt-2 text-3xl font-bold tabular-nums {{ $terlambat > 0 ? 'text-rose-600' : 'text-zinc-900' }}">{{ number_format($terlambat, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-zinc-500">Lewat tenggat kembali</p>
                    </div>
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-zinc-100 text-zinc-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
            </a>
        </div>

        <!-- Ringkasan Transaksi & Status Inventaris -->
        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div class="rounded-xl bg-zinc-900 p-6 text-white lg:col-span-2">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="text-xs font-medium text-zinc-400">Ringkasan Sirkulasi</span>
                        <p class="mt-2 text-sm text-zinc-300">Total Transaksi Peminjaman Tercatat</p>
                        <p class="mt-1 text-3xl font-bold tabular-nums tracking-tight sm:text-4xl">
                            {{ number_format($totalTransaksi, 0, ',', '.') }} <span class="text-lg font-medium text-zinc-400">transaksi</span>
                        </p>
                        <p class="mt-2 text-xs text-zinc-400">{{ number_format($totalUsers, 0, ',', '.') }} pengguna terdaftar di sistem</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:min-w-[240px]">
                        <div class="rounded-xl border border-zinc-700 bg-zinc-800/70 p-4">
                            <span class="text-[11px] font-medium text-zinc-400">Menunggu Verifikasi</span>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-white">{{ $pendingCount }}</p>
                            <p class="text-[11px] text-zinc-400">Perlu ditinjau</p>
                        </div>
                        <div class="rounded-xl border border-zinc-700 bg-zinc-800/70 p-4">
                            <span class="text-[11px] font-medium text-zinc-400">Selesai Dikembalikan</span>
                            <p class="mt-1 text-2xl font-bold tabular-nums text-white">{{ $returnedCount }}</p>
                            <p class="text-[11px] text-zinc-400">Telah ditutup</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Komposisi Status Inventaris -->
            <div class="flex flex-col justify-between rounded-xl border border-zinc-200 bg-white p-6">
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900">Status Inventaris</h2>
                    <p class="mt-0.5 text-xs text-zinc-500">Perbandingan unit tersedia dan terpakai</p>

                    @php
                        $persenTersedia = $totalBarang > 0 ? round(($barangTersedia / $totalBarang) * 100) : 0;
                        $unitTerpakai = max(0, $totalBarang - $barangTersedia);
                        $persenTerpakai = $totalBarang > 0 ? 100 - $persenTersedia : 0;
                    @endphp

                    <div class="mt-5 flex h-2.5 w-full overflow-hidden rounded-full bg-zinc-100">
                        <div class="bg-zinc-900 transition-all" style="width: {{ $persenTersedia }}%"></div>
                        <div class="bg-zinc-300 transition-all" style="width: {{ $persenTerpakai }}%"></div>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg bg-zinc-50 px-3 py-2.5">
                            <p class="text-[11px] font-medium text-zinc-500">Tersedia</p>
                            <p class="text-lg font-bold tabular-nums text-zinc-900">{{ $barangTersedia }} <span class="text-xs font-normal text-zinc-500">({{ $persenTersedia }}%)</span></p>
                        </div>
                        <div class="rounded-lg bg-zinc-50 px-3 py-2.5">
                            <p class="text-[11px] font-medium text-zinc-500">Tidak tersedia</p>
                            <p class="text-lg font-bold tabular-nums text-zinc-900">{{ $unitTerpakai }} <span class="text-xs font-normal text-zinc-500">({{ $persenTerpakai }}%)</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribusi Kategori Barang -->
        <div class="mt-6 rounded-xl border border-zinc-200 bg-white p-6">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900">Statistik Kategori Barang</h2>
                    <p class="text-xs text-zinc-500">Distribusi ketersediaan unit berdasarkan kategori inventaris</p>
                </div>
                <a href="{{ route('items.index') }}" class="text-xs font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">
                    Kelola Data Barang
                </a>
            </div>

            @if ($categoryStats->isEmpty())
                <p class="rounded-lg border border-dashed border-zinc-200 bg-zinc-50 p-6 text-center text-sm text-zinc-500">
                    Belum ada data barang terdaftar.
                </p>
            @else
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    @foreach ($categoryStats as $cat)
                        @php
                            $pct = $cat->total_unit > 0 ? round(($cat->available_unit / $cat->total_unit) * 100) : 0;
                        @endphp
                        <div class="rounded-xl border border-zinc-200 bg-zinc-50/50 p-4">
                            <div class="mb-1.5 flex items-center justify-between">
                                <span class="text-sm font-semibold text-zinc-900">{{ $cat->kategori }}</span>
                                <span class="font-mono text-xs text-zinc-500">{{ $cat->jenis_count }} jenis</span>
                            </div>
                            <div class="mb-2 flex items-center justify-between text-xs text-zinc-600">
                                <span class="tabular-nums">Tersedia: <strong class="text-zinc-900">{{ $cat->available_unit }}</strong> / {{ $cat->total_unit }} unit</span>
                                <span class="font-mono font-semibold text-zinc-900">{{ $pct }}%</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-zinc-200">
                                <div class="h-full rounded-full bg-zinc-900" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Tabel 5 Transaksi Terbaru -->
        <div class="mt-6 rounded-xl border border-zinc-200 bg-white">
            <div class="flex flex-col gap-3 border-b border-zinc-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900">5 Transaksi Peminjaman Terbaru</h2>
                    <p class="text-xs text-zinc-500">Daftar pengajuan terbaru yang memerlukan pemantauan status</p>
                </div>
                <a href="{{ route('peminjaman.index') }}" class="text-xs font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-left text-sm">
                    <thead class="bg-zinc-50 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-6 py-3">Kode TRX</th>
                            <th class="px-6 py-3">Peminjam</th>
                            <th class="px-6 py-3">Barang</th>
                            <th class="px-6 py-3">Tenggat</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($recentTransactions as $trx)
                            @php
                                $isOverdue = $trx->is_overdue;
                                $dotClass = match (true) {
                                    $isOverdue => 'bg-rose-500',
                                    $trx->status === 'returned' => 'bg-emerald-500',
                                    $trx->status === 'approved' => 'bg-zinc-900',
                                    $trx->status === 'rejected' => 'bg-rose-500',
                                    default => 'bg-amber-500',
                                };
                                $statusLabel = $isOverdue ? 'Terlambat' : match ($trx->status) {
                                    'pending' => 'Pending',
                                    'approved' => 'Disetujui',
                                    'borrowed' => 'Dipinjam',
                                    'returned' => 'Dikembalikan',
                                    'rejected' => 'Ditolak',
                                    default => ucfirst($trx->status),
                                };
                            @endphp
                            <tr class="transition hover:bg-zinc-50/70">
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs font-medium text-zinc-600">{{ $trx->transaction_code }}</td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-zinc-900">{{ $trx->user?->name ?? '-' }}</p>
                                    <p class="text-xs text-zinc-500">{{ $trx->user?->email ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-zinc-900">{{ $trx->item?->nama_barang ?? '-' }}</p>
                                    <p class="text-xs text-zinc-500">{{ $trx->quantity }} unit &middot; {{ $trx->item?->kategori ?? '-' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs tabular-nums {{ $isOverdue ? 'font-semibold text-rose-600' : 'text-zinc-600' }}">
                                    {{ $trx->due_date?->format('d/m/Y') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-center">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <a href="{{ route('peminjaman.show', $trx) }}" class="rounded-lg border border-zinc-200 bg-white px-3 py-1.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50 hover:text-zinc-900">
                                        Bukti
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-zinc-500">
                                    Belum ada transaksi peminjaman.
                                    <a href="{{ route('peminjaman.create') }}" class="font-semibold text-zinc-900 underline">Buat transaksi pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($lowStockItems->isNotEmpty())
            <div class="mt-6 rounded-xl border border-zinc-200 bg-white">
                <div class="flex items-center justify-between border-b border-zinc-200 px-6 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Stok Menipis</h2>
                        <p class="text-xs text-zinc-500">Barang dengan stok tersedia 1 unit atau habis</p>
                    </div>
                    <span class="text-xs font-medium text-zinc-500">{{ $lowStockItems->count() }} barang</span>
                </div>
                <div class="grid grid-cols-1 gap-4 p-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($lowStockItems as $item)
                        <div class="flex items-center justify-between rounded-xl border border-zinc-200 bg-zinc-50/50 p-4">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-zinc-900">{{ $item->nama_barang }}</p>
                                <p class="mt-0.5 font-mono text-xs text-zinc-500">{{ $item->kode_barang }} &middot; {{ $item->kategori }}</p>
                            </div>
                            <span class="ml-3 shrink-0 inline-flex items-center gap-1 rounded-full border border-zinc-200 bg-white px-2.5 py-0.5 text-xs font-medium tabular-nums text-zinc-700">
                                <span class="h-1.5 w-1.5 rounded-full {{ $item->stok_tersedia === 0 ? 'bg-rose-500' : 'bg-amber-500' }}"></span>
                                {{ $item->stok_tersedia }}/{{ $item->stok_total }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @else
        <!-- Dashboard Peminjam (inside layouts.guest) -->
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-zinc-900 sm:text-3xl">Dashboard Saya</h1>
                    <p class="mt-1 text-sm text-zinc-500">Halo, {{ auth()->user()->name }}. Pantau status pengajuan dan riwayat peminjaman Anda.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('katalog') }}" class="rounded-lg border border-zinc-200 bg-white px-4 py-2.5 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50">
                        Buka Katalog
                    </a>
                    <a href="{{ route('peminjaman.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Ajukan Peminjaman
                    </a>
                </div>
            </div>

            <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <p class="text-xs font-medium text-zinc-500">Total Pengajuan</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ $myTotal }}</p>
                </div>
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <p class="text-xs font-medium text-zinc-500">Disetujui atau dipinjam</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ $myActive }}</p>
                </div>
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <p class="text-xs font-medium text-zinc-500">Menunggu Verifikasi</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums text-zinc-900">{{ $myPending }}</p>
                </div>
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <p class="text-xs font-medium text-zinc-500">Terlambat</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums {{ $myOverdue > 0 ? 'text-rose-600' : 'text-zinc-900' }}">{{ $myOverdue }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white">
                <div class="flex items-center justify-between border-b border-zinc-200 px-6 py-4">
                    <div>
                        <h2 class="text-base font-semibold text-zinc-900">Peminjaman Terbaru Saya</h2>
                        <p class="text-xs text-zinc-500">5 transaksi terakhir atas nama Anda</p>
                    </div>
                    <a href="{{ route('peminjaman.index') }}" class="text-xs font-semibold text-zinc-900 underline underline-offset-4 hover:text-zinc-600">
                        Lihat semua
                    </a>
                </div>

                @if ($myRecent->isEmpty())
                    <div class="p-12 text-center">
                        <h3 class="text-base font-semibold text-zinc-900">Belum ada riwayat peminjaman</h3>
                        <p class="mt-1 text-sm text-zinc-500">Pilih peralatan yang tersedia di katalog untuk membuat pengajuan pertama.</p>
                        <a href="{{ route('katalog') }}" class="mt-5 inline-flex rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                            Lihat Katalog
                        </a>
                    </div>
                @else
                    <div class="divide-y divide-zinc-100">
                        @foreach ($myRecent as $trx)
                            @php
                                $isOverdue = $trx->is_overdue;
                                $dotClass = match (true) {
                                    $isOverdue => 'bg-rose-500',
                                    $trx->status === 'returned' => 'bg-emerald-500',
                                    $trx->status === 'approved' => 'bg-zinc-900',
                                    $trx->status === 'rejected' => 'bg-rose-500',
                                    default => 'bg-amber-500',
                                };
                                $statusLabel = $isOverdue ? 'Terlambat' : match ($trx->status) {
                                    'pending' => 'Pending',
                                    'approved' => 'Disetujui',
                                    'borrowed' => 'Dipinjam',
                                    'returned' => 'Dikembalikan',
                                    'rejected' => 'Ditolak',
                                    default => ucfirst($trx->status),
                                };
                            @endphp
                            <div class="flex flex-col gap-3 px-6 py-4 transition hover:bg-zinc-50/70 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $trx->item?->image_url ?? asset('images/items/hero-equip.jpg') }}" alt="{{ $trx->item?->nama_barang }}" class="h-12 w-16 rounded-lg border border-zinc-200 object-cover bg-zinc-100 shrink-0">
                                    <div>
                                        <p class="font-mono text-xs text-zinc-500">{{ $trx->transaction_code }}</p>
                                        <p class="font-semibold text-zinc-900">{{ $trx->item?->nama_barang ?? '-' }} <span class="font-normal text-zinc-500">({{ $trx->quantity }} unit)</span></p>
                                        <p class="text-xs tabular-nums text-zinc-500">{{ $trx->borrow_date?->format('d/m/Y') }} &ndash; {{ $trx->due_date?->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                                        {{ $statusLabel }}
                                    </span>
                                    <a href="{{ route('peminjaman.show', $trx) }}" class="rounded-lg border border-zinc-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-zinc-700 hover:bg-zinc-50 hover:text-zinc-900">
                                        Lihat Bukti
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
    <div class="mx-auto mt-6 grid max-w-7xl gap-5 px-4 pb-8 lg:grid-cols-2">
        <div class="panel min-w-0">
            <h2 class="mb-4 font-semibold">Pengajuan dalam 6 bulan terakhir</h2>
            <div class="h-56"><canvas id="trend" data-values="{{ json_encode($trend) }}"></canvas></div>
        </div>
        <div class="panel">
            <h2 class="mb-2 font-semibold">Transaksi terakhir diperbarui</h2>
            @forelse($activity as $row)
                <a href="{{ route('peminjaman.show',$row) }}" class="block border-b border-zinc-200 py-3 text-sm">
                    {{ $row->item->nama_barang }} · {{ $row->status }}
                    <small class="block text-zinc-500">{{ $row->user->name }} · {{ $row->updated_at?->format('d/m/Y H:i') }}</small>
                </a>
            @empty
                Belum ada transaksi.
            @endforelse
        </div>
    </div>
@endsection
