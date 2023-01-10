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
        'bank_transaction_id',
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

    public function transaction()
    {
        return $this->belongsTo(BankTransaction::class);
    }
}
