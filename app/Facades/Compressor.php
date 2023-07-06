<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static bool compress($from, $to = null)
 * @method static \App\Actions\Compressor\Compressor setCompressable(\App\Contracts\Compressable $compressable)
 *
 * @see \App\Actions\Compressor\Compressor
 */
class Compressor extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'compressor';
    }
}
