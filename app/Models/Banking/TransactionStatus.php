<?php

namespace App\Models\Banking;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionStatus extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['name'];

    protected $searchableFields = ['*'];

    protected $table = 'transaction_statuses';

    public function transactions()
    {
        return $this->hasMany(BankTransaction::class);
    }
}
