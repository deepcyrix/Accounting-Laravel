<?php

namespace App\Actions\Compressor;

use App\Contracts\Compressable;
use Exception;
use Log;

class Compressor implements Compressable
{
    private ?Compressable $compressor = null;

    public function __construct(private array $config)
    {
    }

    private function isFileTypePassed(string $path): bool
    {
        $fileTypes = array_keys($this->config['filetypes']);

        $ext = pathinfo($path, PATHINFO_EXTENSION);

        if($this->config['throw'] === true && !in_array(strtolower($ext), $fileTypes)) {
            throw new Exception('Invalid file types please check compression.php config to view allow file types');
        }

        return in_array(strtolower($ext), $fileTypes);
    }

    private function determineCompressor($from): Compressable
    {
        if($this->compressor) {
            return new $this->compressor;
        }

        $files = $this->config['filetypes'];
        $ext = strtolower(pathinfo($from, PATHINFO_EXTENSION));

        $compressor = new $files[$ext];

        if(! $compressor instanceof Compressable) {
            throw new Exception("The ". $compressor::class ." is not a instance of Compressable interface");
        }

        return $compressor;
    }

    public function setCompressable(Compressable $compressable): Compressable
    {
        return $this->compressor = $compressable;
    }

    public function compress($from, $to = null): bool
    {
        if(! $this->isFileTypePassed($from)) {
            return false;
        }

        return $this->determineCompressor($from)
            ->compress($from, $to);
    }

}
