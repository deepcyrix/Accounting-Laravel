<?php

namespace App\Models\Banking;

use App\Models\Organization;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankTransaction extends Model
{
    use HasFactory;
    use Searchable;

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
        'bank_account_id',
        'source_doc',
        'transaction_status_id',
    ];

    protected $searchableFields = ['*'];
    protected $table = 'bank_transactions';
    protected $casts = [
        'date' => 'date',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function bankBalances()
    {
        return $this->hasMany(BankBalance::class);
    }

    public function transactionStatus()
    {
        return $this->belongsTo(TransactionStatus::class);
    }

    // public static function boot()
    // {
    //     parent::boot();

    //     static::creating(function ($model) {
    //         $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
    //         $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
    //     });
    // }
}
