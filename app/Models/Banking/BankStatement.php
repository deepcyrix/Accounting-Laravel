<?php

namespace App\Models\Banking;

use App\Models\MediaFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankStatement extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'ref',
        'description',
        'remarks',
        'bank_account_id',
        'bank_transaction_id',
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function bankTransaction()
    {
        return $this->belongsTo(BankTransaction::class, 'bank_transaction_id');
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function scopeTodate($query)
    {
        return $query->where('date', date('Y-m-d'));
    }

    public function scopeDateWide($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeAccountWide($query, $acctId)
    {
        return $query->where('bank_account_id', $acctId);
    }
}
