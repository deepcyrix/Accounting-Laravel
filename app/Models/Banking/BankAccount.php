<?php

namespace App\Models\Banking;

use App\Models\Bank;
use App\Models\Currency;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class BankAccount extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;

    protected $fillable = [
        'organization_id',
        'bank_id',
        'account_number',
        'account_type_id',
        'currency_id',
        'currency_code',
        'creator_id',
        'label',
        'routing_number',
        'is_active',
        'status',
        'opening_balance',
        'opening_date',
        'conversion_rate',
        'description',
    ];

    protected $searchableFields = ['*'];

    protected $sortable = [
        'organization_id',
        'bank_id',
        'account_number',
        'account_type_id',
        'currency_id',
        'currency_code',
        'creator_id',
        'label',
        'routing_number',
        'is_active',
    ];

    protected $table = 'bank_accounts';

    protected $appends = [
        'bank_filter', 
        'previous_balance',
        'previous_transaction_date',
        'opening_balance_converted_to_php',
    ];

    public function getAccountCodeAttribute()
    {
        return $this->bank ? $this->bank?->alias : ''.substr(decrypt($this->account_number), -4).$this->iso_code.str_pad($this->id, 7, '0', STR_PAD_LEFT);
    }

    public function getBankFilterAttribute()
    {
        return $this->bank?->alias.' *****'.substr(decrypt($this->account_number), -4).' '.$this->accountType?->name;
    }

    public function getOpeningBalanceConvertedToPhpAttribute()
    {
        $opening_balance = $this->opening_balance;
        $exchange_rate = $this->conversion_rate;
        // dump($opening_balance,$exchange_rate);
        $computed = $opening_balance * $exchange_rate;
        return $computed;
    }

    public function getPreviousBalanceAttribute($date = null) 
    {
        $running_balance = 0;
        if ($date === null) {
            $date = Carbon::now()->format('Y-m-d');
        }
        else {
            $date = Carbon::parse($date);
        }
        
        // Try to find a transaction for the exact date
        $transaction = $this->transactions()
            ->where('date', '<=', $date)
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')  // Assuming level indicates transaction priority
            ->first();

        // Use balance from the found transaction, or fallback to the latest balance before that date
        if ($transaction) {
            if ($this->currency->iso_code == 'PHP') {
                $running_balance = $transaction->balance;
            } else {
                $running_balance = $transaction->balance_converted_to_php;
            }
        } elseif ($this->opening_date <= $date) {
            // Use the opening balance if no transactions exist for or before this date
            if ($this->currency->iso_code == "PHP") {
                $running_balance = $this->opening_balance;
            } else {
                $running_balance = $this->opening_balance_converted_to_php;
            }
            
        }

        return $running_balance;
    }

    public function getPreviousTransactionDateAttribute($date = null) 
    {
        if ($date === null) {
            $date = Carbon::now()->format('Y-m-d');
        }
        else {
            $date = Carbon::parse($date);
        }
        
        // Try to find a transaction for the exact date
        $transaction = $this->transactions()
            ->where('date', '<=', $date)
            ->orderBy('date', 'desc')
            ->orderBy('level', 'desc')  // Assuming level indicates transaction priority
            ->first();

        if ($transaction) {
            $transaction_date = $transaction->date;
        } elseif ($this->opening_date <= $date) {
            $transaction_date = $this->opening_date;
        }
        else { // Failsafe
            $transaction_date = date('Y-m-d');
        }

        return $transaction_date;
    }

    public function isForeign()
    {
        return $this->currency_id !== 111; //PH Peso
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function accountType()
    {
        return $this->belongsTo(AccountType::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    // public function balances()
    // {
    //     return $this->hasMany(BankBalance::class);
    // }

    public function transactions()
    {
        return $this->hasMany(BankTransaction::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function bankStatements()
    {
        return $this->hasMany(BankStatement::class);
    }

    public function scopeDateBalance($query, $date)
    {
        return $query->where('date', $date)->latest();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {});

        static::deleted(function ($model) {
            $model->transactions()?->delete();
        });

        static::forceDeleted(function ($model) {
            // $model->balances()?->delete();
            $model->transactions()->withTrashed()?->forceDelete();
            $model->bankStatements()?->delete();
        });

        static::restored(function ($model) {
            $model->transactions()->withTrashed()->restore();
        });
    }
}
