<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    public $timestamps = false;

    protected $table = 'pengembalian';

    protected $fillable = ['baik', 'rusak', 'hilang'];
}
