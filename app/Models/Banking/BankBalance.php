<?php

namespace App\Models\Banking;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class BankBalance extends Model
{
    use HasFactory;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'code',
        'bank_account_id',
        'date',
        'balance',
        'status',
        'remarks',
    ];

    protected $searchableFields = ['*'];
    protected $table = 'bank_balances';

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function scopeAccountWide($query, $accountId)
    {
        return $query->where('bank_account_id', $accountId);
    }

    public function scopeTodate($query)
    {
        return $query->where('date', date('Y-m-d'));
    }

    public function scopeConfirmedToday($query)
    {
        return $query->where('date', date('Y-m-d'))
            ->where('status', 'confirmed');
    }

    public function scopeDateWide($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeLatestDateWide($query, $date)
    {
        return $query->where('date', '<=', $date);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeBeginning($query)
    {
        return $query->where('status', 'beginning');
    }

    public function scopeRunning($query)
    {
        return $query->where('status', 'running')->latest();
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
