@extends('layouts.app')
@section('title','Kalender')
@section('page-title','Kalender')
@section('page-subtitle','Jadwal yang disetujui dan sedang dipinjam')
@section('content')
<div class="panel">
    <div class="tools justify-between">
        <a href="?month={{ $month->copy()->subMonth()->format('Y-m') }}">← Sebelumnya</a>
        <h2 class="font-bold">{{ $month->locale('id')->translatedFormat('F Y') }}</h2>
        <a href="?month={{ $month->copy()->addMonth()->format('Y-m') }}">Berikutnya →</a>
    </div>
    <div class="mt-5 grid grid-cols-7 gap-1 text-xs">
        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)
            <b class="p-2">{{ $day }}</b>
        @endforeach
        @for($i=1;$i<=$month->daysInMonth;$i++)
            @php $date=$month->copy()->day($i); @endphp
            <div style="grid-column:{{ $date->isoWeekday() }}" class="min-h-16 rounded-lg border border-zinc-200 p-1 md:min-h-24 md:p-2 {{ $date->isToday()?'ring-2 ring-blue-600':'' }}">
                {{ $i }}
                @foreach($rows as $row)
                    @if($date->betweenIncluded($row->borrow_date,$row->due_date))
                        <a class="mt-1 block truncate rounded bg-blue-50 p-1 text-blue-800" href="{{ route('peminjaman.show',$row) }}" title="{{ $row->item->nama_barang }}">{{ $row->item->nama_barang }} × {{ $row->quantity }}</a>
                    @endif
                @endforeach
            </div>
        @endfor
    </div>
    @if($rows->isEmpty())<p class="mt-4">Tidak ada jadwal bulan ini.</p>@endif
</div>
@endsection
