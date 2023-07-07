<?php

use App\Actions\Compressor\Adapters\GhostScriptCompressor;
use App\Actions\Compressor\Adapters\ImageCompressor;

return [
    /**
     * All of the class must implement Compressable Interface
     */
    'filetypes' => [
        'jpg' => ImageCompressor::class,
        'png' => ImageCompressor::class,
        'pdf' => GhostScriptCompressor::class,
    ],
    /**
     * If the file type to compress does not belong to any of
     * the given file types in the config, it will throw an exception
     */
    'throw' => true,

    /**
     * Default resolution compression
     */
    'resolution' => 60
];
