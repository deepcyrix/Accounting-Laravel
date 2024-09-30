<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Signatory extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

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

        static::creating(function ($model) {
            $model->organization_id = auser() ? auser()->active_organization_id : 1;
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'SIG', true);
            });
        });
    }
}
