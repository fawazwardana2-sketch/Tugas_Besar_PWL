@extends(auth()->user()->isAdmin() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Ajukan Peminjaman')
@section('page-title', 'Buat Peminjaman Baru')
@section('page-subtitle', 'Pilih barang yang tersedia dan tentukan periode peminjaman')

@section('content')
    <div class="{{ auth()->user()->isAdmin() ? 'mx-auto max-w-5xl' : 'mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8' }}">
        <div class="mb-6">
            <a href="{{ route('peminjaman.index') }}" class="text-sm font-medium text-zinc-500 hover:text-zinc-900">&larr; Kembali ke Peminjaman</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-zinc-900">Ajukan Peminjaman Barang</h1>
            <p class="mt-1 text-sm text-zinc-500">Pilih peralatan yang tersedia dan tentukan tanggal mulai serta tenggat pengembalian.</p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 sm:p-8 lg:col-span-2">
                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-5">
                    @csrf

                    @if (auth()->user()->isAdmin() && $users->isNotEmpty())
                        <div>
                            <label for="user_id" class="mb-1.5 block text-sm font-medium text-zinc-700">Peminjam</label>
                            <select id="user_id" name="user_id"
                                    class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" @selected((int) old('user_id', auth()->id()) === $u->id)>
                                        {{ $u->name }} — {{ $u->email }} ({{ ucfirst($u->role) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="rounded-xl bg-zinc-50 px-4 py-3 text-sm">
                            <span class="text-xs font-medium text-zinc-500">Peminjam</span>
                            <p class="mt-0.5 font-semibold text-zinc-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-zinc-500">{{ auth()->user()->email }}</p>
                        </div>
                    @endif

                    <div>
                        <label for="item_id" class="mb-1.5 block text-sm font-medium text-zinc-700">Pilih Barang</label>
                        <select id="item_id" name="item_id" required
                                class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('item_id') border-rose-500 @enderror">
                            <option value="" data-name="-" data-code="-" data-category="-" data-stock="0">-- Pilih Peralatan --</option>
                            @php $chosenItem = old('item_id', $selectedItemId); @endphp
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}"
                                        data-name="{{ $item->nama_barang }}"
                                        data-code="{{ $item->kode_barang }}"
                                        data-category="{{ $item->kategori }}"
                                        data-stock="{{ $item->stok_tersedia }}"
                                        @selected((string) $chosenItem === (string) $item->id)
                                        @disabled($item->stok_tersedia <= 0)>
                                    [{{ $item->stok_tersedia > 0 ? 'Tersedia ' . $item->stok_tersedia : 'Habis' }}] {{ $item->nama_barang }} ({{ $item->kode_barang }}) — {{ $item->kategori }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-zinc-500"><span id="availability" aria-live="polite">Pilih periode untuk mengecek ketersediaan.</span></p>
                        @error('item_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="quantity" class="mb-1.5 block text-sm font-medium text-zinc-700">Jumlah Unit</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="{{ old('quantity', 1) }}" required
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm tabular-nums text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 sm:w-40 @error('quantity') border-rose-500 @enderror">
                        @error('quantity') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="borrow_date" class="mb-1.5 block text-sm font-medium text-zinc-700">Tanggal Pinjam</label>
                            <input type="date" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', $borrowDate) }}" required
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('borrow_date') border-rose-500 @enderror">
                            @error('borrow_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="due_date" class="mb-1.5 block text-sm font-medium text-zinc-700">Tenggat Kembali</label>
                            <input type="date" id="due_date" name="due_date" value="{{ old('due_date', $dueDate) }}" required
                                   class="w-full rounded-lg border border-zinc-300 bg-white px-3.5 py-2.5 text-sm text-zinc-900 focus:border-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 @error('due_date') border-rose-500 @enderror">
                            @error('due_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-zinc-100 pt-5">
                        <a href="{{ route('peminjaman.index') }}" class="rounded-lg border border-zinc-200 px-4 py-2.5 text-sm font-medium text-zinc-700 hover:bg-zinc-50">Batal</a>
                        <button type="submit" class="rounded-lg bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Ringkasan Peminjaman -->
            <div class="h-fit rounded-2xl border border-zinc-200 bg-zinc-50/70 p-6">
                <h2 class="text-sm font-semibold text-zinc-900">Ringkasan Peminjaman</h2>
                <p class="mt-1 text-xs text-zinc-500">Status awal pengajuan adalah Pending hingga diverifikasi Admin.</p>

                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-zinc-500">Barang</span>
                        <span id="previewName" class="text-right font-medium text-zinc-900">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-zinc-500">Kode</span>
                        <span id="previewCode" class="font-mono text-xs font-medium text-zinc-700">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-zinc-500">Kategori</span>
                        <span id="previewCategory" class="font-medium text-zinc-900">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-zinc-500">Stok tersedia</span>
                        <span id="previewStock" class="font-medium tabular-nums text-zinc-900">0 unit</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-zinc-500">Jumlah dipinjam</span>
                        <span id="previewQty" class="font-medium tabular-nums text-zinc-900">1 unit</span>
                    </div>
                    <div class="border-t border-zinc-200 pt-3">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-zinc-900">Durasi Pinjam</span>
                            <span id="previewDays" class="text-lg font-bold tabular-nums text-zinc-900">3 hari</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const itemSelect = document.getElementById('item_id');
        const qtyInput = document.getElementById('quantity');
        const startInput = document.getElementById('borrow_date');
        const endInput = document.getElementById('due_date');

        function updatePreview() {
            const opt = itemSelect.options[itemSelect.selectedIndex];
            const stock = Number(opt?.dataset?.stock || 0);
            document.getElementById('previewName').textContent = opt?.dataset?.name || '-';
            document.getElementById('previewCode').textContent = opt?.dataset?.code || '-';
            document.getElementById('previewCategory').textContent = opt?.dataset?.category || '-';
            document.getElementById('previewStock').textContent = stock + ' unit';
            document.getElementById('previewQty').textContent = (Number(qtyInput.value) || 1) + ' unit';

            if (stock > 0) {
                qtyInput.max = stock;
            } else {
                qtyInput.removeAttribute('max');
            }

            const start = new Date(startInput.value + 'T00:00:00');
            const end = new Date(endInput.value + 'T00:00:00');
            let days = 1;
            if (!isNaN(start) && !isNaN(end)) {
                const diff = Math.round((end - start) / (1000 * 60 * 60 * 24));
                days = diff >= 0 ? diff + 1 : 1;
            }
            document.getElementById('previewDays').textContent = days + ' hari';
        }

        itemSelect.addEventListener('change', updatePreview);
        qtyInput.addEventListener('input', updatePreview);
        startInput.addEventListener('change', updatePreview);
        endInput.addEventListener('change', updatePreview);
        let check;
        async function refreshAvailability(){
            check?.abort();
            check = new AbortController();
            const message=document.getElementById('availability');
            message.textContent='Memeriksa stok…';
            const params=new URLSearchParams({borrow_date:startInput.value,due_date:endInput.value});
            try {
                const res=await fetch("{{ route('availability') }}?"+params,{signal:check.signal,headers:{Accept:'application/json'}});
                if(!res.ok) throw new Error();
                const stocks=await res.json();
                for(const opt of itemSelect.options){
                    if(!opt.value) continue;
                    const stock=stocks[opt.value]??0;
                    opt.dataset.stock=stock;
                    opt.disabled=stock<1;
                    if(opt.disabled && opt.selected) itemSelect.selectedIndex=0;
                    opt.textContent='['+stock+' tersedia] '+opt.dataset.name+' ('+opt.dataset.code+') — '+opt.dataset.category;
                }
                message.textContent='Ketersediaan untuk seluruh periode terpilih.';
                updatePreview();
            } catch(error){
                if(error.name!=='AbortError') message.textContent='Stok belum diperbarui. Periksa tanggal atau muat ulang.';
            }
        }
        startInput.min="{{ today()->toDateString() }}";
        startInput.addEventListener('change',refreshAvailability);
        endInput.addEventListener('change',refreshAvailability);
        refreshAvailability();
        updatePreview();
    })();
</script>
@endpush
