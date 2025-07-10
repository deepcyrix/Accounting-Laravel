<?php

namespace App\Models\Outflows;

use App\Models\MediaFile;
use App\Models\Money;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProjectReimbursement extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'code',
        'project_cash_advance_id',
        'cash_reimbursed',
        'reimbursed_by',
        'reimbursed_date',
        'organization_id'
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'reimbursed_date' => 'datetime',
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
                $model->code = generateModelCode($model, 'PRE');
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
