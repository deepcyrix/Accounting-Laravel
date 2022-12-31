<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';
    protected $fillable = ['name'];
    protected $searchableFields = ['*'];

    public function verbs()
    {
        return $this->belongsToMany(Verb::class);
    }
}
