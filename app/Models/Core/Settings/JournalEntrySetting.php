<?php

namespace App\Models\Core\Settings;

use App\Models\Core\ChartAccount;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class JournalEntrySetting extends Model
{
    protected $fillable = [
        'code',
        'organization_id',
        'document_type',
        'default_debit_chart_of_account_id',
        'default_credit_chart_of_account_id',
        'creator_id',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function defaultDebitChartOfAccount()
    {
        return $this->belongsTo(ChartAccount::class, 'default_debit_chart_of_account_id');
    }

    public function defaultCreditChartOfAccount()
    {
        return $this->belongsTo(ChartAccount::class, 'default_credit_chart_of_account_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function scopeForOrganization($query, int $organizationId)
    {
        return $query->where('organization_id', $organizationId);
    }

    public function scopeForDocumentType($query, string $documentType)
    {
        return $query->where('document_type', $documentType);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'JES', false);
            });
        });
    }
}
