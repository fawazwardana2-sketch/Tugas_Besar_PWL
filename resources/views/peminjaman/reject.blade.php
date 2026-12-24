@php
    $action = $approved ? 'Batalkan persetujuan' : 'Tolak pengajuan';
    $reason = $approved ? 'Alasan pembatalan' : 'Alasan penolakan';
@endphp
<button type="button" class="loan-button loan-negative" data-loan-dialog="reject-{{ $loan->id }}"
        aria-label="{{ $action }}" aria-haspopup="dialog">
    {{ $approved ? 'Batalkan' : 'Tolak' }}
</button>

<dialog id="reject-{{ $loan->id }}" class="loan-dialog" aria-labelledby="reject-title-{{ $loan->id }}">
    <form action="{{ route('peminjaman.status', $loan) }}" method="POST">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="rejected">
        <h2 id="reject-title-{{ $loan->id }}">{{ $action }}</h2>
        @include('peminjaman.loan-summary')
        <label for="reason-{{ $loan->id }}" class="font-semibold">{{ $reason }}</label>
        <textarea id="reason-{{ $loan->id }}" name="alasan" required autofocus maxlength="255" rows="3"
                  aria-describedby="hint-{{ $loan->id }}"
                  placeholder="{{ $approved ? 'Contoh: Barang tidak diambil sesuai jadwal.' : 'Contoh: Barang sedang dalam perbaikan.' }}"></textarea>
        <p id="hint-{{ $loan->id }}" class="text-xs text-zinc-600">
            Peminjam akan melihat alasan ini. Maksimal 255 karakter.
        </p>
        <div class="loan-footer">
            <button type="button" class="loan-button" data-close-loan>Kembali</button>
            <button type="submit" class="loan-button loan-confirm">{{ $action }}</button>
        </div>
    </form>
</dialog>
