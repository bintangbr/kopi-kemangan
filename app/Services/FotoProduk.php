<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FotoProduk
{
    private const UKURAN = 600;

    public static function simpan(UploadedFile $file): string
    {
        $asli = imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if (! $asli) {
            throw new \RuntimeException('Gambar tidak bisa dibaca');
        }

        $sisi = min(imagesx($asli), imagesy($asli));
        $x = intdiv(imagesx($asli) - $sisi, 2);
        $y = intdiv(imagesy($asli) - $sisi, 2);

        $hasil = imagecreatetruecolor(self::UKURAN, self::UKURAN);
        imagefill($hasil, 0, 0, imagecolorallocate($hasil, 255, 255, 255));
        imagecopyresampled($hasil, $asli, 0, 0, $x, $y, self::UKURAN, self::UKURAN, $sisi, $sisi);

        ob_start();
        imagejpeg($hasil, null, 85);
        $isi = ob_get_clean();

        imagedestroy($asli);
        imagedestroy($hasil);

        $path = 'produk/' . Str::random(32) . '.jpg';
        Storage::disk('public')->put($path, $isi);

        return $path;
    }

    public static function hapus(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
