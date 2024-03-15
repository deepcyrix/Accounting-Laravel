<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectLiquidation extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'project_cash_advance_id',
        'code',
        'supplier',
        'date',
        'budget_amt',
        'actual_amt',
        'ref_no',
        'budget_item',
        'variance',
        'variance_value',
        'purpose',
        'input_tax_type',
        'input_tax',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        // 'date' => 'date',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function projectCashAdvance()
    {
        return $this->belongsTo(ProjectCashAdvance::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $baseCode = 'LQ' . $model->project_cash_advance_id;
            $num = self::withTrashed()->where('project_cash_advance_id', $model->project_cash_advance_id)
                ->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode . str_pad($num, 3, '0', STR_PAD_LEFT);

            // Check if the generated code already exists
            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode . str_pad($num, 3, '0', STR_PAD_LEFT);
            }

            $model->code = $code;
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
