<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql';

    protected $fillable = ['name', 'type'];

    protected $searchableFields = ['*'];

    public function verbs()
    {
        return $this->belongsToMany(Verb::class);
    }

    public function perspectives()
    {
        return $this->belongsToMany(Perspective::class, 'mysql.perspectives');
    }
}
