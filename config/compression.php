<?php

use App\Actions\Compressor\Adapters\ImageCompressor;
use App\Actions\Compressor\Adapters\GSPdfCompressor;

return [
    /**
     * All of the class must implement Compressable Interface
     */
    'filetypes' => [
        'jpg' => ImageCompressor::class,
        'png' => ImageCompressor::class,
        'pdf' => GSPdfCompressor::class,
    ],
    /**
     * If the file type to compress does not belong to any of
     * the given file types in the config, it will throw an exception
     */
    'throw' => true,
];
