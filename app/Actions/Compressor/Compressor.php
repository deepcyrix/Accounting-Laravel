<?php

namespace App\Actions\Compressor;

use App\Contracts\Compressable;
use Exception;
use Illuminate\Support\Facades\App;

class Compressor implements Compressable
{
    private ?Compressable $compressor = null;
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    private function isFileTypePassed(string $path): bool
    {
        $fileTypes = array_keys($this->config['filetypes']);

        $ext = pathinfo($path, PATHINFO_EXTENSION);

        if ($this->config['throw'] === true && !in_array(strtolower($ext), $fileTypes)) {
            throw new Exception('Invalid file types please check compression.php config to view allowed file types');
        }

        return in_array(strtolower($ext), $fileTypes);
    }

    /**
     * If the constructor needs an array config, automatically
     * create new instance passing the config.
     */
    private function autoWire($class)
    {
        $rep = new \ReflectionClass($class);

        if ($rep->hasMethod('__construct')) {
            $construtor = $rep->getConstructor();
            $dependencies = [];
            foreach ($construtor->getParameters() as $param) {
                if ($param->getName() == 'config' && $param->getType() == 'array') {
                    $dependencies[] = $this->config;
                } else {
                    $dependencies[] = App::make($param->getName());
                }
            }

            return $rep->newInstanceArgs($dependencies);
        }

        return new $class;
    }

    private function determineCompressor($from): Compressable
    {
        if ($this->compressor) {
            return $this->compressor;
        }

        $files = $this->config['filetypes'];
        $ext = strtolower(pathinfo($from, PATHINFO_EXTENSION));

        $compressor = $this->autoWire($files[$ext]);

        if (!$compressor instanceof Compressable) {
            throw new Exception('The ' . $compressor::class . ' is not a instance of Compressable interface');
        }

        return $compressor;
    }

    public function setCompressable(Compressable $compressable): Compressable
    {
        return $this->compressor = $compressable;
    }

    public function compress($from, $to = null): bool
    {
        if (!$this->isFileTypePassed($from)) {
            return false;
        }

        return $this->determineCompressor($from)
            ->compress($from, $to);
    }
}
