<?php

namespace App\Models\Funds;

use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class FundTransaction extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use Sortable;

    protected $fillable = [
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
        'level',
        'fund_account_id',
        'source_doc',
        'transaction_status_id',
        'creator_id',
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
        'fund_account_id',
        'source_doc',
        'transaction_status_id',
        'reference',
        'created_at',
    ];

    protected $table = 'fund_transactions';

    protected $casts = [
        'date' => 'date',
    ];

    protected $appends = ['formattedDate', 'viewDate', 'previousBalance'];

    public function getFormattedDateAttribute()
    {
        return date('Y-m-d', strtotime($this->date));
    }

    public function getViewDateAttribute()
    {
        return date('d-M-Y', strtotime($this->date));
    }

    public function hasFundStatement()
    {
        $bx = FundStatement::accountWide($this->fund_account_id)
            ->dateWide($this->date)->count();

        return $bx > 0 ? true : false;
    }

    public function hasFundStatementFile()
    {
        $bs = FundStatement::accountWide($this->fund_account_id)
            ->dateWide($this->date)->first();
        if ($bs && $bs->attachments()->exists()) {
            return $bs->attachments()->first();
        }

        return null;
    }

    public function confirmedBeb()
    {
        $bx = FundBalance::accountWide($this->fund_account_id)
            ->where('date', $this->date)
            ->whereStatus('confirmed')
            ->count();

        return $bx > 0;
    }

    public function hasSourceDoc()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getPreviousBalanceAttribute()
    {
        return $this->getPreviousBalance($this->date, $this->fund_account_id, $this->level, $this->id);
    }

    public function getPreviousBalance($date, $fundAccountId, $level, $currentTransactionId)
    {
        $beginning = FundBalance::accountWide($fundAccountId)->where('status', 'beginning')->first();
        // Get the previous transaction for the same fund account and date
        $previousTransaction = self::where('fund_account_id', $fundAccountId)
            ->where(function ($query) use ($date, $level) {
                $query->where('date', '<', $date)
                    ->orWhere(function ($subQuery) use ($date, $level) {
                        $subQuery->where('date', $date)
                            ->where('level', '<', $level);
                    });
            })
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')
            ->first();

        // If there is a previous transaction, return its balance; otherwise, return 0
        if ($previousTransaction) {
            return $previousTransaction ? $previousTransaction->balance : 0;
        } else {
            return $beginning->balance;
        }
    }

    public function isWithdrawal()
    {
        return (bool) $this->withdrawal;
    }

    public function isDeposit()
    {
        return (bool) $this->deposit;
    }

    public function getUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function fundAccount()
    {
        return $this->belongsTo(fundAccount::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function scopeTodate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeFund($query, $accountId)
    {
        return $query->where('fund_account_id', $accountId);
    }

    public function scopeAccountWide($query, $acctId)
    {
        return $query->where('fund_account_id', $acctId);
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->attachments()->delete();

            $runningEntry = FundBalance::accountWide($model->fundAccount?->id)
                ->dateWide($model->date) //get runing entry by date
                ->whereStatus('running')->latest()->first();

            $replaceBalance = self::where('date', $model->date)
                ->where('fund_account_id', $model->fund_account_id)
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
                ->where('fund_account_id', $model->fund_account_id)
                ->orderByDesc('level')
                ->first();
            // If there's a transaction on the same date, increment the level; otherwise, set level to 1
            if ($lastTransaction) {
                $model->level = $lastTransaction->level + 1;
            } else {
                $model->level = 1;
            }
            $model->organization_id = auser()->active_organization_id ?? 1;

            $baseCode = 'FXN'.$model->fundAccount->code;
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 7, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });
    }
}
