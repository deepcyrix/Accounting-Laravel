<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;
    use Searchable;
    
    protected $connection = 'mysql2';
    protected $fillable = [
        'priority',
        'iso_code',
        'name',
        'symbol',
        'subunit',
        'subunit_to_unit',
        'symbol_first',
        'html_entity',
        'decimal_mark',
        'thousands_separator',
        'iso_numeric',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'symbol_first' => 'boolean',
    ];

    public function getCountrySymbolAttribute()
    {
        return $this->name
            ? $this->name . ' (' . $this->symbol . ')'
            : $this->name;
    }
}