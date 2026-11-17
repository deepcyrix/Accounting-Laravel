<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TaxCode extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $connection = 'mysql2';

    protected $fillable = ['rate', 'code', 'description'];

    protected $searchableFields = ['*'];
 
    protected $table = 'tax_codes';

    protected $appends = ['atc_entry', 'atc_description'];

    public function getAtcEntryAttribute()
    {
        return $this->code.': '.$this->rate;
    }

    public function getAtcDescriptionAttribute()
    {
        return $this->code.': '.$this->rate.' - '.$this->description;
    }
}
