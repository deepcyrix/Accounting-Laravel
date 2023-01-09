<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxCode extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';
    protected $fillable = ['rate', 'code', 'description'];

    protected $searchableFields = ['*'];

    protected $table = 'tax_codes';

    public function getCodeEntryAttribute()
    {
        return $this->code . '(' . $this->rate . '%): '. substr($this->description, 0, 30);
    }
}
