<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'stok_total',
        'stok_tersedia',
        'kondisi',
        'deskripsi', 'photo', 'stok_rusak', 'stok_hilang',
    ];

    protected static function booted(): void
    {
        static::saving(function (Item $item) {
            if ($item->isDirty('kategori')) {
                $item->category_id = Category::firstOrCreate(['name' => $item->kategori])->id;
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): string
    {
        if ($this->photo) {
            return route('photo', basename($this->photo));
        }

        return self::resolveImageUrl($this->kode_barang, $this->nama_barang, $this->kategori);
    }

    public static function resolveImageUrl(?string $code, ?string $name = null, ?string $category = null): string
    {
        $codeUpper = strtoupper((string) $code);
        $nameLower = strtolower((string) $name);
        $catLower = strtolower((string) $category);

        if ($codeUpper === 'EQ-CAM-01' || str_contains($nameLower, 'sony') || str_contains($nameLower, 'camera') || str_contains($nameLower, 'kamera')) {
            return asset('images/items/camera-sony.jpg');
        }

        if ($codeUpper === 'EQ-CAM-02' || str_contains($nameLower, 'lensa') || str_contains($nameLower, 'lens')) {
            return asset('images/items/lens-gm.jpg');
        }

        if ($codeUpper === 'EQ-OFF-01' || str_contains($nameLower, 'proyektor') || str_contains($nameLower, 'projector')) {
            return asset('images/items/projector-epson.jpg');
        }

        if ($codeUpper === 'EQ-OFF-02' || str_contains($nameLower, 'laser') || str_contains($nameLower, 'presenter') || str_contains($nameLower, 'clicker')) {
            return asset('images/items/presenter-clicker.jpg');
        }

        if (str_starts_with($codeUpper, 'EQ-BOK') || str_contains($catLower, 'buku') || str_contains($nameLower, 'buku') || str_contains($nameLower, 'book')) {
            return asset('images/items/books-dev.jpg');
        }

        if (str_contains($catLower, 'fotografi')) {
            return asset('images/items/camera-sony.jpg');
        }

        if (str_contains($catLower, 'kantor')) {
            return asset('images/items/projector-epson.jpg');
        }

        return asset('images/items/hero-equip.jpg');
    }

    public function borrowings()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
