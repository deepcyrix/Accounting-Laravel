<?php

namespace App\Models\Reports;

use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Kyslik\ColumnSortable\Sortable;

class CustomReport extends Model
{

    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'creator_id',
        'code',
        'name',
        'label_name',
        'slug',
        'description',
    ];

    public function configurations(): HasMany
    {
        return $this->hasMany(CustomReportConfiguration::class);
    }

    public function getSetting(string $key, $default = null)
    {
        return optional(
            $this->configurations->firstWhere('key', $key)
        )->value ?? $default;
    }

    public function setSetting(string $key, $value, string $type = null): void
    {
        $this->configurations()->updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : $value, 'value_type' => $type]
        );
    }


    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'UCR', false);
            });
        });

        static::forceDeleted(function ($model) {
            $model->allocations()->detach();
            $model->allocationPeriods()->detach();
            $model->inflows()->detach();
            $model->inflowPeriods()->detach();
        });
    }
}
