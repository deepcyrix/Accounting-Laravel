<?php

namespace App\Models;

use Illuminate\Notifications\DatabaseNotification as IlluminateDatabaseNotification;

class DatabaseNotification extends IlluminateDatabaseNotification
{
    protected $connection = 'mysql';
}
