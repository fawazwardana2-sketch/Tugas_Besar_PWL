@extends('layouts.app')
@section('title','Notifikasi')
@section('page-title','Notifikasi')
@section('page-subtitle','Pembaruan status dan pengingat tenggat dalam aplikasi')
@section('content')
<div class="panel">
    @forelse($rows as $row)
        <a class="block border-b border-zinc-200 py-4" href="{{ route('peminjaman.show',$row) }}">
            <strong>{{ $row->item->nama_barang }} · {{ $row->transaction_code }}</strong>
            <p class="text-sm">{{ $row->user->name }} · {{ $row->is_overdue?'Terlambat':$row->status }} · Tenggat {{ $row->due_date->format('d/m/Y') }} {{ $row->alasan }}</p>
        </a>
    @empty
        Belum ada pemberitahuan.
    @endforelse
    @if(!auth()->user()->isAdmin() && $rows->count())
        <form method="post" class="tools mt-5">
            @csrf
            @foreach($rows as $row)<input type="hidden" name="ids[]" value="{{ $row->id }}">@endforeach
            <button>Tandai dibaca</button>
        </form>
    @endif
    {{ $rows->links() }}
</div>
@endsection
