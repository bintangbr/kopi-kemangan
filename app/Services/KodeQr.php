<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class KodeQr
{
    public static function svg(string $isi, int $ukuran = 260): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle($ukuran, 2), new SvgImageBackEnd()));

        return trim(preg_replace('/^<\?xml[^>]*\?>/', '', $writer->writeString($isi)));
    }
}
