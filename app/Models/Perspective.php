<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Asseco\CustomFields\App\Traits\Customizable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perspective extends Model
{
    use Customizable;
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';
    protected $fillable = ['name'];
    protected $searchableFields = ['*'];
}
