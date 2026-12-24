@php
    $pending = $loan->status === 'pending';
    $approved = $loan->status === 'approved';
    $inPeriod = today()->betweenIncluded($loan->borrow_date, $loan->due_date);
@endphp
<div class="loan-actions" role="group" aria-label="Aksi {{ $loan->transaction_code }}">
    @if ($pending || $approved)
        @if ($pending || $inPeriod)
            <form action="{{ route('peminjaman.status', $loan) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $pending ? 'approved' : 'borrowed' }}">
                <button class="loan-button loan-primary" type="submit">{{ $pending ? 'Setujui' : 'Serahkan' }}</button>
            </form>
        @else
            <span class="loan-schedule">{{ $loan->due_date->lt(today()) ? 'Lewat jadwal' : 'Belum jadwalnya' }}</span>
        @endif
        @include('peminjaman.reject', ['loan' => $loan])
    @elseif ($loan->status === 'borrowed')
        <button class="loan-button loan-primary" type="button" data-loan-dialog="return-{{ $loan->id }}" aria-haspopup="dialog">
            Kembalikan
        </button>
        <dialog id="return-{{ $loan->id }}" class="loan-dialog" aria-labelledby="return-title-{{ $loan->id }}">
            <form action="{{ route('peminjaman.status', $loan) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="returned">
                <h2 id="return-title-{{ $loan->id }}">Catat pengembalian</h2>
                @include('peminjaman.loan-summary')
                <fieldset>
                    <legend class="mb-2 font-semibold">Jumlah unit per kondisi</legend>
                    @include('peminjaman.counts', ['jumlah' => $loan->quantity])
                </fieldset>
                <div class="loan-footer">
                    <button type="button" class="loan-button" data-close-loan>Kembali</button>
                    <button type="submit" class="loan-button loan-primary">Simpan pengembalian</button>
                </div>
            </form>
        </dialog>
    @endif

    @if ($inTable)
        <a href="{{ route('peminjaman.show', $loan) }}" class="loan-button" aria-label="Bukti {{ $loan->transaction_code }}">Bukti</a>
    @elseif ($pending)
        <form action="{{ route('peminjaman.destroy', $loan) }}" method="POST"
              onsubmit="return confirm('Arsipkan pengajuan {{ $loan->transaction_code }}? Pengajuan akan hilang dari daftar admin dan peminjam. Untuk memberi alasan kepada peminjam, pilih Tolak.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="loan-button">Arsipkan pengajuan</button>
        </form>
    @endif
</div>
