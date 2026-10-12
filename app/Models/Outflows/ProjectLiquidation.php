<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Project;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Vendor;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class ProjectLiquidation extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'project_cash_advance_id',
        'project_id',
        'code',
        'vendor_id',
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
        'vat_category',
        'deductibility',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        // 'date' => 'date',
    ];

    public function getAttachmentUuidAttribute()
    {
        $attachment = $this
            ->morphOne(MediaFile::class, 'mediable')
            ->latestOfMany()
            ->first();

        return $attachment?->uuid;
    }

    public function getDocumentLinkAttribute()
    {
        $attachment = $this
            ->morphOne(MediaFile::class, 'mediable')
            ->latestOfMany()
            ->first();

        return $attachment?->document_link;
    }

    public function getFolderAttribute(): string
    {
        return "Outflows";
    }

    public function getParentFolderAttribute(): string
    {
        return optional($this->projectCashAdvance)->code
            ? 'project-cash-advances/' . obfuscate($this->projectCashAdvance->code) . '/'
            : '';
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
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
            DB::transaction(function () use ($model) {
                $prefix = 'LQ'.$model->project_cash_advance_id;
                $tableField = 'project_cash_advance_id';
                $fieldId = $model->project_cash_advance_id;
                $model->code = generateModelCode($model, $prefix, true, $tableField, $fieldId);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
