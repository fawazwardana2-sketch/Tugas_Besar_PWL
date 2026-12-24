@extends('layouts.app')
@section('title','Kategori & kondisi')
@section('page-title','Kategori & kondisi')
@section('page-subtitle','Kelola kategori dan catat unit yang sudah layak pakai kembali')
@section('content')
<div class="grid gap-5 xl:grid-cols-2">
    <div class="panel">
        <form class="tools mb-5" method="post" action="{{ route('categories.store') }}">
            @csrf
            <input aria-label="Kategori baru" placeholder="Kategori baru" name="name" maxlength="255" required>
            <button>Tambah</button>
        </form>
        @foreach($categories as $cat)
            <div class="tools border-t border-zinc-200 py-3">
                <form class="tools" method="post" action="{{ route('categories.update',$cat) }}">
                    @csrf @method('PUT')
                    <input aria-label="Nama kategori" value="{{ $cat->name }}" name="name" required>
                    <button>Simpan</button>
                </form>
                <form method="post" action="{{ route('categories.delete',$cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="danger">Hapus</button>
                </form>
            </div>
        @endforeach
    </div>
    <div class="panel">
        <h2 class="mb-3 font-bold">Pemulihan stok</h2>
        @forelse($items as $item)
            <h3 class="mt-4">{{ $item->nama_barang }} · {{ $item->kode_barang }}</h3>
            @foreach(['stok_verifikasi'=>'Sudah dicek dan layak','stok_rusak'=>'Selesai diperbaiki','stok_hilang'=>'Ditemukan kembali'] as $key=>$label)
                @if($item->$key)
                    <form method="post" class="tools mt-2" action="{{ route('restore',$item) }}">
                        @csrf
                        <input type="hidden" name="jenis" value="{{ $key }}">
                        <input type="number" aria-label="Unit" name="jumlah" min="1" max="{{ $item->$key }}" value="1" required>
                        / {{ $item->$key }} unit
                        <button>{{ $label }}</button>
                    </form>
                @endif
            @endforeach
        @empty
            <p class="text-sm">Tidak ada unit yang perlu diperiksa.</p>
        @endforelse
    </div>
</div>
@endsection
