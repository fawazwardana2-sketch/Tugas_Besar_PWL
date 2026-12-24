@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Bukti Peminjaman ' . $peminjaman->transaction_code)
@section('page-title', 'Bukti Peminjaman')
@section('page-subtitle', 'Transaksi ' . $peminjaman->transaction_code)

@section('content')
    @php
        $isOverdue = $peminjaman->is_overdue;
        $dotClass = match (true) {
            $isOverdue => 'bg-rose-500',
            $peminjaman->status === 'returned' => 'bg-emerald-500',
            $peminjaman->status === 'approved' => 'bg-zinc-900',
            $peminjaman->status === 'rejected' => 'bg-rose-500',
            default => 'bg-amber-500',
        };
        $statusLabel = $isOverdue ? 'Terlambat' : match ($peminjaman->status) {
            'pending' => 'Pending',
            'approved' => 'Disetujui',
            'borrowed' => 'Dipinjam',
            'returned' => 'Dikembalikan',
            'rejected' => 'Ditolak',
            default => ucfirst($peminjaman->status),
        };
        $days = ($peminjaman->borrow_date && $peminjaman->due_date)
            ? max(1, $peminjaman->borrow_date->diffInDays($peminjaman->due_date))
            : 1;

        $docTitle = match ($peminjaman->status) {
            'pending' => 'Bukti Pengajuan Peminjaman',
            'rejected' => 'Bukti Pengajuan Ditolak',
            'approved' => 'Bukti Persetujuan Peminjaman',
            'returned' => 'Bukti Pengembalian Peralatan',
            default => 'Nota Peminjaman Peralatan',
        };

        $docSubtitle = match ($peminjaman->status) {
            'pending' => 'Menunggu persetujuan admin — belum berlaku sebagai nota resmi',
            'rejected' => 'Pengajuan peminjaman tidak disetujui oleh admin',
            'approved' => 'Pengajuan disetujui — silakan ambil peralatan ke petugas',
            'returned' => 'Peralatan telah dikembalikan dan diverifikasi petugas',
            default => 'Dokumen resmi serah terima dan peminjaman peralatan',
        };

        $dateLabel = in_array($peminjaman->status, ['borrowed', 'returned'], true)
            ? 'Tanggal Pinjam'
            : 'Rencana Pinjam';

        $returnDateText = match (true) {
            (bool) $peminjaman->return_date => $peminjaman->return_date->format('d/m/Y'),
            $peminjaman->status === 'borrowed' => 'Belum dikembalikan',
            $peminjaman->status === 'approved' => 'Belum diambil',
            $peminjaman->status === 'rejected' => 'Pengajuan ditolak',
            default => 'Menunggu persetujuan',
        };

        $canPrint = in_array($peminjaman->status, ['approved', 'borrowed', 'returned'], true);
    @endphp

    <div class="{{ auth()->user()->isAdmin() ? 'mx-auto max-w-3xl' : 'mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8' }}">
        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="flex flex-col gap-4 border-b border-zinc-200 pb-6 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-2xl font-bold tracking-tight text-zinc-900">EquipLend</p>
                    <p class="mt-0.5 text-sm font-semibold text-zinc-800">{{ $docTitle }}</p>
                    <p class="text-xs text-zinc-500">{{ $docSubtitle }}</p>
                </div>
                <div class="sm:text-right">
                    <p class="font-mono text-sm font-bold text-zinc-900">NO. {{ $peminjaman->transaction_code }}</p>
                    <p class="mt-1 text-xs text-zinc-500">Tgl Pengajuan: {{ $peminjaman->created_at?->format('d/m/Y') ?? '-' }}</p>
                    <p class="mt-0.5 text-xs text-zinc-500">{{ $dateLabel }}: {{ $peminjaman->borrow_date?->format('d/m/Y') ?? '-' }}</p>
                    <div class="mt-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-0.5 text-xs font-medium text-zinc-700">
                            <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="rounded-xl bg-zinc-50 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Data Peminjam</p>
                    <p class="mt-2 text-sm font-semibold text-zinc-900">{{ $peminjaman->user?->name ?? '-' }}</p>
                    <p class="mt-1 text-xs text-zinc-600">NIM: <span class="font-mono font-medium text-zinc-900">{{ $peminjaman->user?->nim ?: '-' }}</span></p>
                    <p class="mt-1 text-xs text-zinc-600">Email: {{ $peminjaman->user?->email ?? '-' }}</p>
                </div>

                <div class="rounded-xl bg-zinc-50 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">Informasi Pengembalian</p>
                    <p class="mt-2 text-xs text-zinc-600">Tenggat: <span class="font-mono font-semibold {{ $isOverdue ? 'text-rose-600' : 'text-zinc-900' }}">{{ $peminjaman->due_date?->format('d/m/Y') ?? '-' }}</span></p>
                    <p class="mt-1 text-xs text-zinc-600">Tgl Kembali: <span class="font-mono font-medium text-zinc-900">{{ $returnDateText }}</span></p>
                    <p class="mt-1 text-xs text-zinc-600">Kondisi Kembali: <span class="font-medium text-zinc-900">{{ $peminjaman->return_condition ? ucfirst($peminjaman->return_condition) : '-' }}</span></p>
                </div>
            </div>

            <div class="mt-6 overflow-hidden rounded-xl border border-zinc-200">
                <table class="min-w-full divide-y divide-zinc-200 text-sm">
                    <thead class="bg-zinc-50 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Barang</th>
                            <th class="px-4 py-3 text-left">Kondisi Awal</th>
                            <th class="px-4 py-3 text-left">Periode</th>
                            <th class="px-4 py-3 text-center">Durasi</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        <tr>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-zinc-900">{{ $peminjaman->item?->nama_barang ?? '-' }}</p>
                                <p class="font-mono text-xs text-zinc-500">{{ $peminjaman->item?->kode_barang ?? '-' }} &middot; {{ $peminjaman->item?->kategori ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-4 text-xs font-medium text-zinc-700">
                                {{ $peminjaman->item?->kondisi ?? 'Baik' }}
                            </td>
                            <td class="px-4 py-4 text-xs tabular-nums text-zinc-600">
                                {{ $peminjaman->borrow_date?->format('d/m/Y') }} &ndash; {{ $peminjaman->due_date?->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-4 text-center font-medium tabular-nums text-zinc-900">{{ $days }} hari</td>
                            <td class="px-4 py-4 text-right font-semibold tabular-nums text-zinc-900">{{ $peminjaman->quantity }} unit</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if ($peminjaman->status === 'pending')
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-5 py-3.5 text-xs text-amber-800">
                    Pengajuan ini masih menunggu persetujuan admin. Nota resmi baru dapat dicetak setelah pengajuan disetujui.
                </div>
            @elseif ($peminjaman->status === 'rejected')
                <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-xs text-rose-800">
                    Pengajuan ini ditolak dan tidak berlaku sebagai bukti peminjaman peralatan.
                </div>
            @else
                <div class="mt-8 grid grid-cols-2 gap-6 border-t border-dashed border-zinc-200 pt-6 text-center text-xs text-zinc-600">
                    <div>
                        <p class="font-medium text-zinc-800">Peminjam</p>
                        <div class="mt-12 border-b border-zinc-300"></div>
                        <p class="mt-2 font-medium text-zinc-900">{{ $peminjaman->user?->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="font-medium text-zinc-800">Petugas / Admin</p>
                        <div class="mt-12 border-b border-zinc-300"></div>
                        <p class="mt-2 text-zinc-500">Verifikasi EquipLend</p>
                    </div>
                </div>
            @endif

            <div class="no-print mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-zinc-100 pt-5">
                <a href="{{ route('peminjaman.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50">&larr; Kembali</a>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($canPrint)
                        <button type="button" onclick="window.print()" class="rounded-lg border border-zinc-200 bg-white px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-50">
                            Cetak Nota
                        </button>
                    @endif

                    @if (auth()->user()->isAdmin())
                        @if ($peminjaman->status === 'pending')
                            <form action="{{ route('peminjaman.status', $peminjaman) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">Setujui</button>
                            </form>
                            <form action="{{ route('peminjaman.status', $peminjaman) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="rounded-lg bg-zinc-100 px-4 py-2 text-sm font-semibold text-zinc-700 hover:bg-zinc-200">Tolak</button>
                            </form>
                        @elseif ($peminjaman->status === 'approved')
                            <form action="{{ route('peminjaman.status', $peminjaman) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="borrowed">
                                <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-800">Serahkan Barang</button>
                            </form>
                        @elseif ($peminjaman->status === 'borrowed')
                            <form action="{{ route('peminjaman.status', $peminjaman) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="returned">
                                <select name="return_condition" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-zinc-900 focus:outline-none">
                                    <option value="baik">Baik</option>
                                    <option value="rusak">Rusak</option>
                                    <option value="hilang">Hilang</option>
                                </select>
                                <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Konfirmasi Kembali</button>
                            </form>
                        @endif
                    @elseif ($peminjaman->status === 'pending')
                        <form action="{{ route('peminjaman.destroy', $peminjaman) }}" method="POST"
                              onsubmit="return confirm('Batalkan pengajuan {{ $peminjaman->transaction_code }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
