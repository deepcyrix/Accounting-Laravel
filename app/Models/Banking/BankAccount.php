<?php

namespace App\Models\Banking;

use App\Models\Bank;
use App\Models\Currency;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\User;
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

    public function getAccountCodeAttribute()
    {
        return $this->bank ? $this->bank?->alias : ''.substr(decrypt($this->account_number), -4).$this->iso_code.str_pad($this->id, 7, '0', STR_PAD_LEFT);
    }

    public function getBankFilterAttribute()
    {
        return $this->bank?->alias.' *****'.substr(decrypt($this->account_number), -4).' '.$this->accountType?->name;
    }

    public function isForeign()
    {
        return $this->currency_id !== 111; //PH Peso
    }

    // public function hasBeginningEntry()
    // {
    //     return $this->balances()
    //         ->where('status', 'beginning')
    //         ->latest('date')
    //         ->exists() ? true : false;
    // }

    // public function getBeginningEntryAttribute()
    // {
    //     return $this->balances()->beginning()->first();
    // }

    // public function getCurrentBalanceAttribute()
    // {
    //     return $this->balances()->confirmed()->first()?->balance
    //         ?? $this->balances()->running()->first()?->balance
    //         ?? $this->balances()->beginning()->first()?->balance;
    // }

    // public function hasConfirmedEntry()
    // {
    //     return $this->balances()->confirmed()->first();
    // }

    // public function getLatestEntryAttribute()
    // {
    //     return $this->balances()->latest('date')->orderBy('status', 'desc')->first();
    // }

    // public function getLatestTransactionEntryAttribute()
    // {
    //     return $this->transactions()->latest('created_at')->first();
    // }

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

        static::forceDeleted(function ($model) {
            // $model->balances()?->delete();
            $model->transactions()?->delete();
            $model->bankStatements()?->delete();
        });
    }
}
