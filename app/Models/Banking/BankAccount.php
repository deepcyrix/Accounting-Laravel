<?php

namespace App\Models\Banking;

use App\Models\Bank;
use App\Models\Organization;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'organization_id',
        'bank_id',
        'account_num',
        'label',
        'begin',
        'end',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'bank_accounts';

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function bankStatements()
    {
        return $this->hasMany(BankStatement::class);
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }
}
