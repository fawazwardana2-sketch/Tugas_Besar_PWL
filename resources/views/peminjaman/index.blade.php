@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.guest')

@section('title', auth()->user()->isAdmin() ? 'Pengelolaan Peminjaman' : 'Peminjaman Saya')
@section('page-title', 'Pengelolaan Peminjaman')
@section('page-subtitle', 'Verifikasi pengajuan, serah terima, dan pengembalian peralatan')

@section('content')
    @if (auth()->user()->isAdmin())
        <!-- Ringkasan Admin -->
        <div class="mb-5 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-4">
                <p class="text-xs font-medium text-zinc-500">Total Transaksi</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-zinc-900">{{ $summary['total'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-4">
                <p class="text-xs font-medium text-zinc-500">Menunggu Verifikasi</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-zinc-900">{{ $summary['pending'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-4">
                <p class="text-xs font-medium text-zinc-500">Aktif Dipinjam</p>
                <p class="mt-1 text-2xl font-bold tabular-nums text-zinc-900">{{ $summary['active'] }}</p>
            </div>
            <div class="rounded-xl border border-zinc-200 bg-white p-4">
                <p class="text-xs font-medium text-zinc-500">Terlambat (Overdue)</p>
                <p class="mt-1 text-2xl font-bold tabular-nums {{ $summary['overdue'] > 0 ? 'text-rose-600' : 'text-zinc-900' }}">{{ $summary['overdue'] }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-zinc-100 p-5 lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('peminjaman.index') }}" class="flex flex-1 flex-wrap gap-2 lg:max-w-xl">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari kode TRX, peminjam, atau barang..."
                           class="min-w-[200px] flex-1 rounded-xl border border-zinc-200 bg-zinc-50 px-3.5 py-2 text-sm text-zinc-800 placeholder-zinc-400 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/15">
                    <select name="status" class="rounded-xl border border-zinc-200 bg-zinc-50 px-3 py-2 text-sm text-zinc-700 focus:border-zinc-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/15">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                        <option value="borrowed" @selected(request('status') === 'borrowed')>Dipinjam</option>
                        <option value="overdue" @selected(request('status') === 'overdue')>Terlambat</option>
                        <option value="returned" @selected(request('status') === 'returned')>Dikembalikan</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                    </select>
                    <button type="submit" class="rounded-xl border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">Filter</button>
                    @if (request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('peminjaman.index') }}" class="rounded-xl px-3 py-2 text-sm font-medium text-zinc-500 hover:text-zinc-700">Reset</a>
                    @endif
                </form>

                <a href="{{ route('peminjaman.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Buat Peminjaman
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-100 text-left text-sm">
                    <thead class="bg-zinc-50/80 text-[11px] font-bold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-5 py-3">Kode TRX</th>
                            <th class="px-5 py-3">Peminjam</th>
                            <th class="px-5 py-3">Barang</th>
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-5 py-3 text-center">Jumlah</th>
                            <th class="px-5 py-3 text-center">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($borrowings as $trx)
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
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-bold text-zinc-600">{{ $trx->transaction_code }}</td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-zinc-900">{{ $trx->user?->name ?? '-' }}</p>
                                    <p class="text-[11px] text-zinc-500">{{ $trx->user?->email ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-zinc-900">{{ $trx->item?->nama_barang ?? '-' }}</p>
                                    <p class="text-[11px] text-zinc-500">{{ $trx->item?->kategori ?? '-' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-zinc-600">
                                    <div>{{ $trx->borrow_date?->format('d/m/Y') }}</div>
                                    <div class="{{ $isOverdue ? 'font-semibold text-rose-600' : 'text-zinc-400' }}">s/d {{ $trx->due_date?->format('d/m/Y') }}</div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-center font-semibold tabular-nums text-zinc-700">{{ $trx->quantity }} unit</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                                        {{ $statusLabel }}
                                    </span>
                                    @if ($trx->status === 'returned' && $trx->return_condition)
                                        <span class="mt-1 block text-[11px] text-zinc-500">{{ ucfirst($trx->return_condition) }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($trx->status === 'pending')
                                            <form action="{{ route('peminjaman.status', $trx) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="rounded-lg bg-zinc-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-zinc-800">Setujui</button>
                                            </form>
                                            <form action="{{ route('peminjaman.status', $trx) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="rounded-lg bg-zinc-100 px-2.5 py-1.5 text-xs font-semibold text-zinc-700 hover:bg-zinc-200">Tolak</button>
                                            </form>
                                        @elseif ($trx->status === 'approved')
                                            <form action="{{ route('peminjaman.status', $trx) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="borrowed">
                                                <button type="submit" class="rounded-lg bg-zinc-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-zinc-800">Serahkan</button>
                                            </form>
                                        @elseif ($trx->status === 'borrowed')
                                            <button type="button" onclick="openReturnModal({{ $trx->id }}, '{{ $trx->transaction_code }}')"
                                                    class="rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                                Kembalikan
                                            </button>
                                        @endif

                                        <a href="{{ route('peminjaman.show', $trx) }}" class="rounded-lg bg-zinc-100 px-2.5 py-1.5 text-xs font-semibold text-zinc-700 hover:bg-zinc-200">Bukti</a>

                                        @if (!in_array($trx->status, ['approved', 'borrowed']))
                                            <form action="{{ route('peminjaman.destroy', $trx) }}" method="POST"
                                                  onsubmit="return confirm('Hapus transaksi {{ $trx->transaction_code }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-zinc-500">
                                    Belum ada transaksi peminjaman ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-zinc-100 bg-zinc-50/50 px-6 py-3 text-xs text-zinc-500">
                Menampilkan {{ $borrowings->count() }} transaksi
            </div>
        </div>

        <!-- Modal Catat Pengembalian -->
        <div id="return-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm">
            <div class="w-full max-w-sm rounded-2xl border border-zinc-200 bg-white p-6 shadow-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold tracking-tight text-zinc-900">Catat Pengembalian</h3>
                    <button type="button" onclick="closeModal('return-modal')" class="rounded-lg p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-900">&times;</button>
                </div>
                <p class="mb-4 text-xs text-zinc-500">Konfirmasi pengembalian untuk transaksi <code id="return-trx-code" class="font-mono font-semibold text-zinc-900"></code>.</p>
                <form id="return-form" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="returned">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-zinc-700">Kondisi Barang Saat Dikembalikan</label>
                        <select name="return_condition" required class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                            <option value="baik">Baik / Normal</option>
                            <option value="rusak">Rusak</option>
                            <option value="hilang">Hilang</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-zinc-100 pt-4">
                        <button type="button" onclick="closeModal('return-modal')" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</button>
                        <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">Konfirmasi Kembali</button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <!-- Halaman Peminjaman Saya (Peminjam inside layouts.guest) -->
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-zinc-900 sm:text-3xl">Peminjaman Saya</h1>
                    <p class="mt-1 text-sm text-zinc-500">Halo, {{ auth()->user()->name }}. Kelola dan pantau riwayat peminjaman peralatan Anda.</p>
                </div>
                <a href="{{ route('peminjaman.create') }}" class="inline-flex w-fit items-center gap-2 rounded-lg bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajukan Peminjaman Baru
                </a>
            </div>

            <!-- Ringkasan Peminjam -->
            <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <p class="text-xs font-medium text-zinc-500">Total Peminjaman</p>
                    <p class="mt-1.5 text-2xl font-bold tabular-nums text-zinc-900">{{ $summary['total'] }}</p>
                </div>
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <p class="text-xs font-medium text-zinc-500">Sedang Aktif</p>
                    <p class="mt-1.5 text-2xl font-bold tabular-nums text-zinc-900">{{ $summary['active'] }}</p>
                </div>
                <div class="rounded-xl border border-zinc-200 bg-white p-5">
                    <p class="text-xs font-medium text-zinc-500">Menunggu Verifikasi</p>
                    <p class="mt-1.5 text-2xl font-bold tabular-nums text-zinc-900">{{ $summary['pending'] }}</p>
                </div>
            </div>

            <!-- Filter Pills -->
            @php
                $statusTabs = [
                    '' => 'Semua',
                    'pending' => 'Pending',
                    'approved' => 'Disetujui',
                    'borrowed' => 'Dipinjam',
                    'overdue' => 'Terlambat',
                    'returned' => 'Dikembalikan',
                ];
            @endphp
            <div class="mb-6 flex flex-wrap items-center gap-2">
                @foreach ($statusTabs as $key => $label)
                    <a href="{{ route('peminjaman.index', array_filter(['status' => $key])) }}"
                       class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ request('status', '') === $key ? 'bg-zinc-900 text-white' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-zinc-400' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            @if ($borrowings->isEmpty())
                <div class="rounded-2xl border border-dashed border-zinc-300 bg-zinc-50 p-12 text-center">
                    <h2 class="text-base font-semibold text-zinc-900">Belum ada riwayat peminjaman</h2>
                    <p class="mt-1 text-sm text-zinc-500">Pilih peralatan yang tersedia dari katalog untuk membuat pengajuan pertama.</p>
                    <a href="{{ route('katalog') }}" class="mt-5 inline-flex rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-800">
                        Buka Katalog
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    @foreach ($borrowings as $trx)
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
                            $days = ($trx->borrow_date && $trx->due_date)
                                ? max(1, $trx->borrow_date->diffInDays($trx->due_date))
                                : 1;
                        @endphp
                        <div class="flex flex-col overflow-hidden rounded-2xl border border-zinc-200 bg-white transition hover:border-zinc-300 hover:shadow-sm sm:flex-row">
                            <div class="relative aspect-[16/10] shrink-0 overflow-hidden bg-zinc-100 sm:aspect-auto sm:w-48">
                                <img src="{{ $trx->item?->image_url ?? asset('images/items/hero-equip.jpg') }}" alt="{{ $trx->item?->nama_barang }}" class="h-full w-full object-cover">
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="font-mono text-xs text-zinc-500">{{ $trx->transaction_code }}</p>
                                            <h3 class="text-base font-semibold text-zinc-900">{{ $trx->item?->nama_barang ?? '-' }}</h3>
                                        </div>
                                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                                            {{ $statusLabel }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-xs text-zinc-500">
                                        {{ $trx->item?->kategori ?? '-' }} &middot; <span class="font-medium text-zinc-700">{{ $trx->quantity }} unit</span>
                                    </p>

                                    <p class="mt-3 text-xs tabular-nums {{ $isOverdue ? 'font-semibold text-rose-600' : 'text-zinc-600' }}">
                                        {{ $trx->borrow_date?->format('d/m/Y') }} &ndash; {{ $trx->due_date?->format('d/m/Y') }}
                                        <span class="font-medium text-zinc-900">({{ $days }} hari)</span>
                                    </p>
                                </div>

                                <div class="mt-4 flex items-center justify-between gap-2 border-t border-zinc-100 pt-3">
                                    @if ($trx->status === 'pending')
                                        <form action="{{ route('peminjaman.destroy', $trx) }}" method="POST"
                                              onsubmit="return confirm('Batalkan pengajuan {{ $trx->transaction_code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-zinc-400">
                                            @if ($trx->return_condition)
                                                Kondisi: {{ ucfirst($trx->return_condition) }}
                                            @else
                                                &nbsp;
                                            @endif
                                        </span>
                                    @endif

                                    <a href="{{ route('peminjaman.show', $trx) }}" class="rounded-lg border border-zinc-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-50 hover:text-zinc-900">
                                        Lihat Bukti
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id)?.classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id)?.classList.add('hidden');
    }
    function openReturnModal(id, code) {
        document.getElementById('return-form').action = '/peminjaman/' + id + '/status';
        document.getElementById('return-trx-code').textContent = code;
        openModal('return-modal');
    }
</script>
@endpush
