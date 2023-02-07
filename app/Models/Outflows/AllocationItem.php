<?php

namespace App\Models\Outflows;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AllocationItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'budget_allocation_id',
        'code',
        'supplier',
        'date',
        'budget_amt',
        'actual_amt',
        'ref_no',
        'budget_item',
        'variance',
        'variance_value',
        'purpose',
        'organization_id',
    ];

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function budgetAllocation()
    {
        return $this->belongsTo(BudgetAllocation::class);
    }
}
