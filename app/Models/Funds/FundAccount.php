<?php

namespace App\Models\Funds;

use App\Models\Currency;
use App\Models\Organization;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class FundAccount extends Model
{
    use HasFactory;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'custodian_id',
        'currency_id',
        'category',
        'purpose',
        'label',
    ];

    protected $searchableFields = [
        'code',
        'category',
        'purpose',
        'label',
        'custodian.name',
    ];
    public $sortable = [
        'organization_id',
        'custodian_id',
        'currency_id',
        'category',
        'purpose',
        'label',
        'code',
        'created_at',
    ];

    public function getBeginningEntryAttribute()
    {
        return $this->balances()->oldest()->first();
    }

    public function getCurrentBalanceAttribute()
    {
        return $this->balances()->confirmed()->first() ? optional($this->balances()->confirmed()->first())->balance : ($this->balances()->running()->first() ? $this->balances()->running()->first()->balance : optional($this->balances()->beginning()->first())->balance);
    }

    public function getLatestEntryAttribute()
    {
        return $this->balances()->latest('date')->first();
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function balances()
    {
        return $this->hasMany(FundBalance::class);
    }

    public function custodian()
    {
        return $this->belongsTo(Custodian::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function transactions()
    {
        return $this->hasMany(FundTransaction::class);
    }

    public function scopeDateBalance($query, $date)
    {
        return $query->where('date', $date)->latest();
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->transactions()->delete();
            $model->balances()->delete();
        });

        static::creating(function ($model) {
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
