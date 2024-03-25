<?php

namespace App\Models\Inflows;

use App\Models\Money;
use App\Models\Project;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class ProductItem extends Model
{
    use HasFactory;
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

    public function breakdowns()
    {
        return $this->hasMany(ProductItemBreakdown::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function scopeProjectWide($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $baseCode = date('ymd');
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
