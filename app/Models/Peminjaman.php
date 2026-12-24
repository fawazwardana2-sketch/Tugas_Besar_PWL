<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peminjaman extends Model
{
    use HasFactory;

    // Wajib ditulis agar Laravel memakai tabel 'peminjaman', bukan 'peminjamans'
    protected $table = 'peminjaman';

    use SoftDeletes;

    protected $fillable = [
        'transaction_code',
        'user_id',
        'item_id',
        'quantity',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'return_condition', 'alasan', 'read_at',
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
        return $this->status === 'borrowed' && $this->due_date->lt(today());
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
