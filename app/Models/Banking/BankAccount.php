<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'client_id',
        'bank_id',
        'account_num',
        'label',
        'begin',
        'end',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'bank_accounts';

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function bankStatements()
    {
        return $this->hasMany(BankStatement::class);
    }

    public function scopeClientWide($query)
    {
        return $query->where('client_id', auser()->client_id);
    }
}
