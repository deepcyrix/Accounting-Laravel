<?php

namespace App\Services;

use Spatie\Valuestore\Valuestore;

class ValueStoreService
{
    protected $valuestore;

    public function __construct(Valuestore $valuestore)
    {
        $this->valuestore = $valuestore;
    }

    public function get($key, $default = null)
    {
        return $this->valuestore->get($key, $default);
    }

    public function set($key, $value)
    {
        $this->valuestore->put($key, $value);
    }
}
