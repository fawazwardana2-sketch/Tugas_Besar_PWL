<div class="flex flex-wrap gap-2">
    @foreach(['baik','rusak','hilang'] as $condition)
        <label class="text-xs">{{ ucfirst($condition) }}
            <input type="number" name="{{ $condition }}" required min="0" value="{{ $condition==='baik'? $jumlah:0 }}" class="block w-16 rounded-lg border border-zinc-300 p-2">
        </label>
    @endforeach
</div>
