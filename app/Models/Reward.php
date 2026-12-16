<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'poin_dibutuhkan',
        'stok',
    ];

    public function penukarans()
    {
        return $this->hasMany(Penukaran::class);
    }
}
