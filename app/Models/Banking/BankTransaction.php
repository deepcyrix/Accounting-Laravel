<?php

namespace App\Models\Banking;

use App\Concerns\JournalEntryTrait;
use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\SliTransaction;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class BankTransaction extends Model
{
    use HasFactory;
    use JournalEntryTrait;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'code',
        'level',
        'date',
        'desc',
        'withdrawal',
        'deposit',
        'vat_input',
        'vat_output',
        'remarks',
        'balance',
        'reference',
        'bank_account_id',
        'source_doc',
        'creator_id',
        'data_source',
        'recon_status',
        'bank_recon_id',
    ];

    protected $searchableFields = ['*'];

    protected $sortable = [
        'organization_id',
        'code',
        'code_optional',
        'date',
        'desc',
        'withdrawal',
        'deposit',
        'vat_input',
        'vat_output',
        'remarks',
        'balance',
        'reference',
        'bank_account_id',
        'source_doc',
        'conversion_rate',
    ];

    protected $table = 'bank_transactions';

    protected $casts = [
        'date' => 'date',
        'deposit' => 'float',
        'witdrawal' => 'float',
        'balance' => 'float',
    ];

    protected $appends = [
        // 'formattedDate',
        'vaultInCode',
        'viewDate',
        'module_name',
        'balance_converted_to_php',
        'withdrawal_converted_to_php',
        'deposit_converted_to_php',
    ];

    protected $observables = [
        'reconcile',
        'setCompleted',
    ];

    // public function getFormattedDateAttribute()
    // {
    //     return date('Y-m-d', strtotime($this->date));
    // }

    public function getViewDateAttribute()
    {
        return date('d-M-Y', strtotime($this->date));
    }

    public function getVaultInCodeAttribute()
    {
        return encrypt($this->code);
    }

    public function transactionable()
    {
        return $this->morphTo();
    }

    public function getModuleNameAttribute()
    {
        $modelClass = $this->transactionable_type;

        if ($modelClass) {
            $classParts = explode('\\', $modelClass);

            return end($classParts);
        }

        return null;
    }

    public function getWithdrawalConvertedToPhpAttribute()
    {
        $withdrawal = $this->withdrawal;
        $exchange_rate = $this->conversion_rate;
        $computed = $withdrawal * $exchange_rate;

        return $computed;
    }

    public function getDepositConvertedToPhpAttribute()
    {
        $deposit = $this->deposit;
        $exchange_rate = $this->conversion_rate;
        $computed = $deposit * $exchange_rate;

        return $computed;
    }

    public function getBalanceConvertedToPhpAttribute()
    {
        $balance = $this->balance;
        $exchange_rate = $this->conversion_rate;
        $computed = $balance * $exchange_rate;

        return $computed;
    }

    public function hasRelatedModel()
    {
        return $this->transactionable()->exists();
    }

    // public function hasBankStatement()
    // {
    //     $bx = BankStatement::accountWide($this->bank_account_id)
    //         ->dateWide($this->date)
    //         ->count();

    //     return $bx > 0;
    // }

    // public function hasBankStatementFile()
    // {
    //     $bs = BankStatement::accountWide($this->bank_account_id)
    //         ->dateWide($this->date)
    //         ->first();

    //     return $bs?->attachments?->first();
    // }

    public function hasSourceDoc()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function getPreviousBalanceAttribute()
    {
        return $this->getPreviousBalance(
            $this->date,
            $this->bank_account_id,
            $this->level,
            $this->id,
            $this->organization_id
        );
    }

    public function getJournalDescriptionAttribute()
    {
        return $this->desc;
    }

    public function getJournalAmountColumnAttribute()
    {
        if ($this->deposit > 0) {
            return 'deposit';
        } elseif ($this->withdrawal > 0) {
            return 'withdrawal';
        } else {
            return 'deposit';
        }
    }

    public function getRouteLinkAttribute()
    {
        return route('portal.bank-transactions.index', encrypt($this->bankAccount->id));
    }

    public function getPreviousBalance($date, $bankAccountId, $level, $currentTransactionId, $organization)
    {
        // dump($this->bankAccount?->opening_balance);
        // if ($this->bankAccount?->opening_balance === null) {
        //     dd($this->bankAccount);
        // }
        // Get the beginning balance for the bank account
        // $beginning = BankBalance::accountWide($bankAccountId)->where('organization_id', $organization)->where('status', 'beginning')->value('balance');
        $beginning = $this->bankAccount?->opening_balance;

        // Get the previous transaction for the same bank account and date
        $previousTransaction = self::where('bank_account_id', $bankAccountId)
            ->where('organization_id', $organization)
            ->where(function ($query) use ($date, $level) {
                $query->where('date', '<', $date)
                    ->orWhere(function ($subQuery) use ($date, $level) {
                        $subQuery->where('date', $date)
                            ->where('level', '<', $level);
                    });
            })
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')
            ->value('balance');

        // If there is a previous transaction, return its balance; otherwise, return the beginning balance
        return $previousTransaction !== null ? $previousTransaction : $beginning;
    }

    // HASMANY RELATIONSHIPS START
    public function bankStatements()
    {
        return $this->hasMany(BankStatement::class);
    }
    // HASMANY RELATIONSHIPS END

    // BELONGSTO RELATIONSHIPS START
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    // BELONGSTO RELATIONSHIPS END

    // MORPH RELATIONSHIPS START
    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function bankRecon()
    {
        return $this->belongsTo(BankRecon::class, 'bank_recon_id');
    }

    public function paymentRequests()
    {
        return $this->morphedByMany(PaymentRequest::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function cashVouchers()
    {
        return $this->morphedByMany(CashVoucher::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function checkVouchers()
    {
        return $this->morphedByMany(CheckVoucher::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function telexVouchers()
    {
        return $this->morphedByMany(TelexVoucher::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function disbursementVouchers()
    {
        return $this->morphedByMany(Voucher::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function budgetAllocations()
    {
        return $this->morphedByMany(BudgetAllocation::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function sliTransactions()
    {
        return $this->morphedByMany(SliTransaction::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function invoices()
    {
        return $this->morphedByMany(Invoice::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function acknowledgementReceipts()
    {
        return $this->morphedByMany(AcknowledgementReceipt::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function otherInflows()
    {
        return $this->morphedByMany(OtherInflow::class, 'transactable')
            ->withPivot('outstanding_amount', 'allocated_amount')
            ->withTimestamps();
    }

    public function allRelatedEntries()
    {
        return collect()
            ->merge($this->paymentRequests)
            ->merge($this->budgetAllocations)
            ->merge($this->sliTransactions)
            ->merge($this->invoices)
            ->merge($this->acknowledgementReceipts)
            ->merge($this->otherInflows)
            ->merge($this->cashVouchers)
            ->merge($this->checkVouchers)
            ->merge($this->telexVouchers)
            ->merge($this->disbursementVouchers)
            ->reject(function ($transaction) {
                if ($transaction->paymentRequests?->count() > 0) {
                    return true;
                }
            });
    }

    // MORPH RELATIONSHIPS END

    public function scopeTodate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeDateWide($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeLatestDateWide($query, $date)
    {
        return $query->where('date', '<=', $date);
    }

    public function scopeAccountWide($query, $acctId)
    {
        return $query->where('bank_account_id', $acctId);
    }

    public function isWithdrawal()
    {
        return (bool) $this->withdrawal;
    }

    public function isDeposit()
    {
        return (bool) $this->deposit;
    }

    /**Start Custom Events here */
    public function reconcile()
    {
        $this->fireModelEvent('reconciled');
    }
    /**End Custom Events here */

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->attachments()->delete();

        });

        static::creating(function ($model) {
            $lastTransaction = self::whereDate('date', $model->date)
                ->where('bank_account_id', $model->bank_account_id)
                ->orderByDesc('level')
                ->withTrashed()
                ->first();
            // If there's a transaction on the same date, increment the level; otherwise, set level to 1
            if ($lastTransaction) {
                $model->level = $lastTransaction->level + 1;
            } else {
                $model->level = 1;
            }
            $model->organization_id = auser()->active_organization_id ?? 1;

            $baseCode = $model->bankAccount?->bank?->alias.substr(decrypt($model->bankAccount?->account_number), -4).$model->bankAccount?->currency_code;
            $num = self::where('bank_account_id', $model->bank_account_id)->withTrashed()->max('id') + 1;
            $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->withTrashed()->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });
    }
}
