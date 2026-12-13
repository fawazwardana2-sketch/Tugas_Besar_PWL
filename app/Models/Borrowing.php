<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_trx',
        'user_id',
        'item_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_tenggat',
        'tanggal_kembali',
        'status',
        'keperluan',
        'kondisi_kembali',
        'catatan_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function isOverdue(): bool
    {
        return in_array($this->status, ['Approved', 'Borrowed'], true)
            && $this->tanggal_tenggat < now()->toDateString();
    }
}