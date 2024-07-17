<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class Approver extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;

    protected $searchableFields = ['*'];

    protected $fillable = [
        'organization_id',
        'code',
        'name',
        'position',
        'remarks',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->organization_id = auser() ? auser()->active_organization_id : 1;
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'APV');
            });
        });
    }
}
