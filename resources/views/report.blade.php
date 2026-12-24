@extends('layouts.app')
@section('title','Laporan peminjaman')
@section('page-title','Laporan peminjaman')
@section('page-subtitle','Periode mengikuti tanggal mulai pinjam')
@section('content')
<div class="panel">
    <form class="tools no-print">
        <label>Dari <input type="date" name="start" required value="{{ $start }}"></label>
        <label>Sampai <input type="date" name="end" required value="{{ $end }}"></label>
        <button>Terapkan</button>
        @if($rows->isNotEmpty())
            <button type="button" id="excel">Unduh Excel</button>
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        @endif
    </form>
    <h2 class="mt-6 font-bold">EquipLend · {{ $start }} — {{ $end }}</h2>
    <p class="my-3 text-sm">{{ $rows->count() }} transaksi · {{ $rows->where('status','returned')->count() }} selesai · {{ $rows->where('is_overdue',true)->count() }} terlambat</p>
    <div class="overflow-x-auto">
        <table class="report" id="report">
            <thead><tr>@foreach(['Kode','Nama','Barang','Unit','Mulai','Tenggat','Kembali','Status','Baik','Rusak','Hilang','Alasan'] as $title)<th>{{ $title }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse($rows as $row)
                <tr>
                @foreach([$row->transaction_code,$row->user->name,$row->item->nama_barang,$row->quantity,$row->borrow_date->format('d/m/Y'),$row->due_date->format('d/m/Y'),$row->return_date?->format('d/m/Y'),$row->is_overdue?'Terlambat':$row->status,$row->pengembalian?->baik,$row->pengembalian?->rusak,$row->pengembalian?->hilang,$row->alasan] as $value)
                    <td>{{ $value ?? '–' }}</td>
                @endforeach
                </tr>
            @empty
                <tr><td colspan="12">Belum ada transaksi pada periode ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@push('styles')<style>@page {size:A4 landscape; margin:10mm}</style>@endpush
@endsection
