<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Industry extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';

    protected $fillable = ['name', 'parent_id'];

    protected $searchableFields = ['name', 'parent.name'];

    public function organizations()
    {
        return $this->hasMany(Organization::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
