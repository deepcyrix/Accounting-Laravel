<?php

namespace App\Models\Outflows;

use App\Contracts\ReconTransactionDetails;
use App\Models\Banking\BankTransaction;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class SliTransaction extends Model implements ReconTransactionDetails
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'code',
        'organization_id',
        'creator_id',
        'taxable_month',
        'sequence_number',
        'import_entry_number',
        'assessment_release_date',
        'registered_name',
        'importation_date',
        'country_of_origin',
        'amount_total_landed_cost',
        'amount_dutiable_value',
        'amount_charges_before_release_from_customs',
        'amount_taxable_imports',
        'amount_exempt_imports',
        'amount_vat',
        'or_number',
        'vat_payment_date',
    ];

    protected $searchableFields = [
        'taxable_month',
        'sequence_number',
        'import_entry_number',
        'registered_name',
        'country_of_origin',
        'or_number',
    ];

    protected $casts = [
        'taxable_month' => 'date',
        'assessment_release_date' => 'date',
        'importation_date' => 'date',
        'vat_payment_date' => 'date',
        'amount_total_landed_cost' => 'decimal:2',
        'amount_dutiable_value' => 'decimal:2',
        'amount_charges_before_release_from_customs' => 'decimal:2',
        'amount_taxable_imports' => 'decimal:2',
        'amount_exempt_imports' => 'decimal:2',
        'amount_vat' => 'decimal:2',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function (self $model) {
            if (blank($model->code)) {
                DB::transaction(function () use ($model) {
                    $model->code = generateModelCode($model, 'SLI', true, null, null, $model->organization_id);
                });
            }
        });
    }

    public function bankTransactions()
    {
        return $this->morphToMany(BankTransaction::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getAmount(): float
    {
        return (float) $this->amount_vat;
    }

    public function getDetails(): array
    {
        return [
            'url' => route('portal.sli-transactions.index').'#sli-'.$this->id,
            'import entry number' => $this->import_entry_number,
            'registered name' => $this->registered_name,
            'taxable month' => $this->taxable_month?->format('Y-m-d'),
        ];
    }

    public function getOutstandingAmount(): float
    {
        return (float) $this->bankTransactions->sum('pivot.outstanding_amount');
    }

    public function getAllocatedAmount(): float
    {
        return (float) $this->bankTransactions->sum('pivot.allocated_amount');
    }

    public function getBankTransactions(): array
    {
        return $this->bankTransactions()
            ->select('bank_transactions.id', 'bank_transactions.balance', 'bank_account_id', 'deposit', 'withdrawal', 'date', 'desc', 'reference', 'remarks')
            ->with('bankAccount')
            ->get()
            ->toArray();
    }

    public function getVouchers(): array
    {
        return [];
    }

    public function getAcknowledgementReceipts(): array
    {
        return [];
    }
}
