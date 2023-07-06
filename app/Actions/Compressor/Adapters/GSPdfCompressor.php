<?php

namespace App\Actions\Compressor\Adapters;

use App\Contracts\Compressable;
use Exception;

/**
 * @see https://github.com/aklomp/shrinkpdf
 */
class GSPdfCompressor implements Compressable
{
    const WINDOWS = "WIN";
    const MAC = "MAC";
    const LINUX = "LIN";

    public function compress($from, $to = null): bool
    {
        $to = $to ?: $from;

        $os = $this->getOperatingSystem();
        switch ($os) {
            case self::WINDOWS:
                return $this->windowsScript($from, $to);
            case self::MAC:
                return $this->macScript();
            case self::LINUX:
                return $this->linuxScript();
            default:
                throw new Exception('Operating system is unknown');
            }
    }

    private function getOperatingSystem(): string
    {
        $os = PHP_OS;

        if (stripos($os, 'win') === 0) {
            return self::WINDOWS;
        } elseif (stripos($os, 'darwin') === 0) {
            return self::MAC;
        } elseif (stripos($os, 'linux') === 0) {
            return self::LINUX;
        } else {
            return 'Unknown';
        }
    }

    /**
     * Run the compressor in windows script
     */
    private function windowsScript($from, $to): bool
    {
        // Check if ghost script is installed
        if(shell_exec('gs --version') === null) {
            throw new Exception('In order to compress pdf files using ghost script please install ghost script in your operating system');
        }

        $command = '"C:\Program Files\Git\bin\bash.exe" '. __DIR__.'/Scripts/windowsgs.sh '. $from . ' > '.$to;
        $output = exec($command);

        if($output === "") {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Run the compressor in mac script
     */
    private function macScript(): bool
    {
        throw new Exception('STUB!! Mac script for pdf compression is not yet implemented');
    }

    /**
     * Run the compressor in linux
     */
    private function linuxScript(): bool
    {
        throw new Exception('STUB!! Linux script for pdf compression is not yet implemented');
    }
}
