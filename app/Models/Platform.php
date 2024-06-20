<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Platform extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $connection = 'mysql2';

    protected $fillable = ['uuid', 'alias', 'name', 'description', 'url', 'logo'];

    protected $searchableFields = ['*'];

    public function organizations()
    {
        return $this->belongsToMany(Organization::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
