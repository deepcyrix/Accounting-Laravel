<?php

namespace App\Models\Funds;

use App\Models\MediaFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundStatement extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'ref',
        'description',
        'remarks',
        'fund_account_id',
    ];

    public function fundAccount()
    {
        return $this->belongsTo(FundAccount::class, 'fund_account_id');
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
        return $query->where('fund_account_id', $acctId);
    }
}
