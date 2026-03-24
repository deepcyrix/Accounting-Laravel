<?php

namespace App\Models\Core;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Kalnoy\Nestedset\NodeTrait;
use Kyslik\ColumnSortable\Sortable;

class Category extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;
    use NodeTrait;

    protected $fillable = [
        'organization_id',
        'code',
        'user_code',
        'name',
        'description',
        'color',
        'parent_id',

        // 'lft',
        // 'rgt'
    ];

    protected function getScopeAttributes()
    {
        return [ 'organization_id' ];
    }

    public function childrens()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Morph Relationships
     */
    public function categorizable()
    {
        return $this->morphTo();
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                if ($model->organization_id) {
                    $model->code = generateModelCode(
                        model: $model, 
                        prefix: 'CT',
                        organization_id: $model->organization_id
                    );
                    $model->user_code = generateModelShortCode(
                        model: $model, 
                        prefix: 'CT', 
                        organization_id: $model->organization_id
                    );
                }
                else {
                    $model->code = generateModelCode($model, 'CT', false);
                    $model->user_code = generateModelShortCode($model, 'CT', false);
                }
            });
        });
    }
}
