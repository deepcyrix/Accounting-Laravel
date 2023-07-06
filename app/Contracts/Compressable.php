<?php

namespace App\Contracts;

interface Compressable
{
    /**
     * Compress the given file
     *
     * @param string $from
     * @param ?string $to
     * @return boolean
     */
    public function compress($from, $to = null): bool;

}
