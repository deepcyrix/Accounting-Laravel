<?php

namespace App\Models\Outflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelexItem extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'telex_voucher_id',
        'name',
        'amt',
        'uuid',
        'attachment',
        'organization_id',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'telex_items';

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function telexVoucher()
    {
        return $this->belongsTo(TelexVoucher::class);
    }
}
