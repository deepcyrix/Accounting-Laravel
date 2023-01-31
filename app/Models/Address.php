<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';
    protected $searchableFields = ['*'];
    protected $fillable = [
        'addressable_type', 'addressable_id', 'line', 'line2', 'city', 'region', 'country', 'zip',
    ];

    public function addressable(): MorphTo
    {
        return $this->morphTo();
    }
}
