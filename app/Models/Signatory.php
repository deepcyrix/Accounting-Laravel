<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signatory extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;

    protected $fillable = [
        'code',
        'organization_id', 'title', 'name', 'position',
        'signatoryable_id', 'signatoryable_type', 'level',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatoryable()
    {
        return $this->morphTo();
    }

    public static function boot()
    {
        parent::boot();
    }
}
