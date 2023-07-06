<?php

namespace App\Actions\Compressor\Adapters;

use App\Contracts\Compressable;
use Intervention\Image\Facades\Image;

class ImageCompressor implements Compressable
{
    public function compress($from, $to = null): bool
    {
        Image::make($from)->save($to ?? $from, quality: 40);

        return true;
    }
}
