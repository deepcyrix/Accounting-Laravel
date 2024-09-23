<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class DefaultSignatory extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use SoftDeletes;

    protected $fillable = [
        'code','organization_id', 'document_type', 'title', 'name', 'position', 'level',
    ];

    public function scopeTypeWide($query, $type)
    {
        return $query->where('document_type', $type);
    }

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
                $model->code = generateModelCode($model, 'DSIG', true);
            });
        });
    }
}
