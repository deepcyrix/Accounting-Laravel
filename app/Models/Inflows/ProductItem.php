<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class ProductItem extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'code',
        'organization_id',
        'project_id',
        'name',
        'category',
        'amount',
        'unit',
        'duration',
        'kind',
        'vat_type',
        'availability',
        'description',
        'created_by',
        'modified_by',
    ];

    public $sortable = [
        'code',
        'organization_id',
        'project_id',
        'name',
        'category',
        'amount',
        'unit',
        'duration',
        'kind',
        'vat_type',
        'availability',
        'description',
        'created_by',
        'modified_by',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modifier()
    {
        return $this->belongsTo(User::class, 'modified_by');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function breakdowns(): HasMany
    {
        return $this->hasMany(ProductItemBreakdown::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeProjectWide($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'PI');
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
