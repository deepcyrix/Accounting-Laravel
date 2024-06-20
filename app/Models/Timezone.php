<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timezone extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql2';

    protected $fillable = ['country', 'city', 'timezone'];

    protected $searchableFields = ['country', 'city', 'timezone'];

    protected $casts = ['id' => 'integer'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function getClientTimeAttribute()
    {
        $now = Carbon::now('UTC')->timezone($this->timezone);

        return $now->format('g:i A');
    }
}
