<?php

namespace App\Actions\Compressor\Adapters;

use App\Contracts\Compressable;
use GravityMedia\Ghostscript\Ghostscript;
use Symfony\Component\Process\Process;

class GhostScriptCompressor implements Compressable
{
    private Ghostscript $ghoscript;

    private int $resolution;

    private bool $hasTempFile = false;

    public function __construct(array $config)
    {
        $this->ghoscript = new Ghostscript([
            'quiet' => false,
        ]);

        $this->resolution = $config['resolution'] ?? 60;
    }

    public function compress($from, $to = null): bool
    {
        // If the $to is null it will create temp file location
        $to = $to ?: $this->createTempLocation($from);

        $device = $this->ghoscript->createPdfDevice($to);

        $device->setCompatibilityLevel(1.4);
        $device->setAutoRotatePages('None');
        $device->setColorImageResolution($this->resolution);
        $device->setMonoImageResolution($this->resolution);

        $process = $device->createProcess($from);

        $process->run(function ($type, $buffer) {
            if ($type === Process::ERR) {
                throw new \RuntimeException($buffer);
            }
        });

        if ($this->hasTempFile) {
            return rename($to, $from);
        }

        return true;
    }

    private function createTempLocation($path)
    {
        $path = pathinfo($path);

        $tempPath = sprintf(
            '%s/%s.%s',
            $path['dirname'],
            $path['filename'] . '_temp',
            $path['extension']
        );

        $this->hasTempFile = true;

        return $tempPath;
    }
}
