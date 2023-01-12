<?php

namespace App\Models\Banking;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatementAttachment extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['code', 'uuid', 'attachment', 'bank_account_id'];
    protected $searchableFields = ['*'];
    protected $table = 'statement_attachments';

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }
}
