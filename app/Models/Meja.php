<?php

namespace App\Models;

use App\Services\KodeQr;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Meja extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor',
        'kode',
        'aktif',
    ];

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (Meja $meja) {
            $meja->kode ??= self::kodeBaru();
        });
    }

    public static function kodeBaru(): string
    {
        return Str::lower(Str::random(24));
    }

    public static function dariSesi(): ?self
    {
        $id = session('meja_id');

        return $id ? self::where('aktif', true)->find($id) : null;
    }

    public function url(): string
    {
        return rtrim(config('app.url'), '/') . route('meja', $this->kode, false);
    }

    public function qrSvg(int $ukuran = 260): string
    {
        return KodeQr::svg($this->url(), $ukuran);
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}
