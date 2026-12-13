<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Wajib ditulis agar Laravel memakai tabel 'peminjaman', bukan 'peminjamans'
    protected $table = 'peminjaman';

    protected $fillable = [
        'transaction_code',
        'user_id',
        'item_id',
        'quantity',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'return_condition',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    // Otomatis menambahkan field "is_overdue" saat data dikirim sebagai JSON ke frontend
    protected $appends = ['is_overdue'];

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'borrowed' && $this->due_date->isPast();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }
}
