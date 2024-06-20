<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Verb extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';

    protected $fillable = ['name'];

    protected $searchableFields = ['*'];

    protected $table = 'verbs';

    public function modules()
    {
        return $this->belongsToMany(Module::class);
    }
}
