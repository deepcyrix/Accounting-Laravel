<?php

namespace App\Actions\Compressor\Adapters;

use App\Contracts\Compressable;
use Intervention\Image\Facades\Image;

class ImageCompressor implements Compressable
{
    private int $resolution;

    public function __construct(array $config)
    {
        $this->resolution = $config['resolution'] ?? 60;
    }

    public function compress($from, $to = null): bool
    {
        Image::make($from)->save($to ?? $from, $this->resolution);

        return true;
    }
}
