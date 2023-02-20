<?php

namespace App\Models\Banking;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankBalance extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'code',
        'bank_account_id',
        'date',
        'balance',
        'status'
    ];

    protected $searchableFields = ['*'];

    protected $table = 'bank_balances';

    protected $casts = [
        'date' => 'date',
    ];

    public function account()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function scopeAccountWide($query, $acctId)
    {
        return $query->where('bank_account_id', $acctId);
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
