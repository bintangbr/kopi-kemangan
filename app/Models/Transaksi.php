<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'total_belanja',
        'poin_didapat',
        'keterangan',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
