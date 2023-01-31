<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Rinvex\Categories\Traits\Categorizable;

class Perspective extends Model
{
    use Categorizable;
    use HasFactory;
    use Searchable;

    protected $fillable = ['name', 'description'];
    protected $searchableFields = ['*'];

    public function modules()
    {
        $database = $this->getConnection()->getDatabaseName();

        return $this->belongsToMany(Module::class, "$database.module_perspective");
        // return $this->belongsToMany(Module::class, 'mysql2.modules');
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }
}
