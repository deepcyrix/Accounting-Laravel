<?php

namespace App\Models\Banking;

use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class BankTransaction extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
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
        'transactionable_type',
        'transactionable_id',
    ];

    protected $searchableFields = ['*'];

    protected $sortable = [
        'organization_id',
        'code',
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
    ];

    protected $table = 'bank_transactions';

    protected $casts = [
        'date' => 'date',
    ];

    protected $appends = [
        'formattedDate', 'vaultInCode', 'viewDate', 'previousBalance',
        'transactionable_code', 'module_name'
    ];

    public function getFormattedDateAttribute()
    {
        return date('Y-m-d', strtotime($this->date));
    }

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

    public function getTransactionableCodeAttribute()
    {
        $modelClass = $this->transactionable_type;

        if ($modelClass) {
            $relatedModel = (new $modelClass)->find($this->transactionable_id);
            if ($relatedModel) {
                return $relatedModel->code;
            }
        }

        return null;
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

    public function hasRelatedModel()
    {
        return $this->transactionable()->exists();
    }

    public function hasBankStatement()
    {
        $bx = BankStatement::accountWide($this->bank_account_id)
            ->dateWide($this->date)
            ->count();

        return $bx > 0;
    }

    public function confirmedBeb()
    {
        $bx = BankBalance::accountWide($this->bank_account_id)
            ->where('date', $this->date)
            ->orderBy('status', 'desc')
            ->latest()
            ->first();

        return $bx && $bx->status === 'confirmed';
    }

    public function hasBankStatementFile()
    {
        $bs = BankStatement::accountWide($this->bank_account_id)
            ->dateWide($this->date)
            ->first();

        return $bs?->attachments?->first();
    }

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

    // public function getPreviousBalance($date, $bankAccountId, $level, $currentTransactionId)
    // {
    //     $beginning = BankBalance::accountWide($bankAccountId)->where('status', 'beginning')->first();
    //     // Get the previous transaction for the same bank account and date
    //     $previousTransaction = self::where('bank_account_id', $bankAccountId)
    //     ->where(function ($query) use ($date, $level) {
    //         $query->where('date', '<', $date)
    //             ->orWhere(function ($subQuery) use ($date, $level) {
    //                 $subQuery->where('date', $date)
    //                     ->where('level', '<', $level);
    //             });
    //     })
    //     ->orderBy('date', 'desc')
    //     ->orderBy('level', 'desc')
    //     ->first();

    //     // If there is a previous transaction, return its balance; otherwise, return 0
    //     if ($previousTransaction) {
    //         return $previousTransaction ? $previousTransaction->balance : 0;
    //     } else {
    //         return $beginning->balance;
    //     }
    // }

    public function getPreviousBalance($date, $bankAccountId, $level, $currentTransactionId,$organization)
    {
        // Get the beginning balance for the bank account
        $beginning = BankBalance::accountWide($bankAccountId)->where('organization_id', $organization)->where('status', 'beginning')->value('balance');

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

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function transactionStatus()
    {
        return $this->belongsTo(TransactionStatus::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function scopeTodate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeDateWide($query, $date)
    {
        return $query->where('date', $date);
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

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->attachments()->delete();

            $runningEntry = BankBalance::accountWide($model->bankAccount?->id)
                ->dateWide($model->date) //get runing entry by date
                ->whereStatus('running')->latest()->first();

            $replaceBalance = self::where('date', $model->date)
                ->where('bank_account_id', $model->bank_account_id)
                ->where('id', '!=', $model->id)
                ->latest()
                ->first();

            $runningEntry->balance = $replaceBalance->balance ?? 0;
            $runningEntry->save();

            if ($runningEntry->balance == 0) {
                $runningEntry->delete();
            }
        });

        static::creating(function ($model) {
            $lastTransaction = self::whereDate('date', $model->date)
                ->where('bank_account_id', $model->bank_account_id)
                ->orderByDesc('level')
                ->first();
            // If there's a transaction on the same date, increment the level; otherwise, set level to 1
            if ($lastTransaction) {
                $model->level = $lastTransaction->level + 1;
            } else {
                $model->level = 1;
            }
            $model->organization_id = auser()->active_organization_id ?? 1;

            $baseCode = $model->bankAccount?->bank?->alias.substr(decrypt($model->bankAccount?->account_number), -4).$model->bankAccount?->currency_code;
            $num = self::where('bank_account_id', $model->bank_account_id)->max('id') + 1;
            $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });
    }
}
