<?php

namespace App\Concerns;

use Illuminate\Support\Str;

/**
 * This specify the database and table within model
 *
 * @mixin \Illuminate\Database\Eloquent\Model
 */
trait SpecifiesTableOnOtherConnection
{
    private function allowedConnections()
    {
        // Use directly from config
        // return array_filter(
        //     array: array_keys(config('database.connections')),
        //     callback: fn($key) => !in_array($key, ['mysql'], strict: true)
        // );

        // Specify explicitly
        return ['mysql2'];
    }

    public function getTable()
    {
        $connection = $this->connection ?? $this->getConnection()?->getName() ?? env('DB_CONNECTION');

        if(! in_array($connection, $this->allowedConnections())) {
            throw new \OutOfBoundsException("The connection \"{$connection}\" is not allowed. Allowed connection ". implode(', ', $this->allowedConnections()));
        }

        return join('.', [
            $this->getConnection()->getDatabaseName(),
            Str::snake(Str::pluralStudly(class_basename($this))) // original function
        ]);
    }
}
