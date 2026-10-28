<?php

namespace App\Models\Outflows;

use App\Concerns\BankReconPeriodFilterable;
use App\Concerns\BranchCodeTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\StatusFlagTrait;
use App\Models\Address;
use App\Models\Core\Category;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Reports\ScenarioReport;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\StatusFlag;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Kyslik\ColumnSortable\Sortable;

class BudgetAllocationPeriod extends Model
{
    use BankReconPeriodFilterable;
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusSortable;
    use StatusFlagTrait;
    use HasPermissionTrait;
    use BranchCodeTrait;

    protected $fillable = [
        'organization_id',
        'organization_branch_id',
        'payee_id',
        'project_id',
        'creator_id',
        'code',
        'requestor',
        'purpose',
        'period',
        'start_date',
        'end_date',
        'weekday',
        'grand_total',
        'notes',
        'address_id',
    ];

    protected $sortable = [
        'organization_id',
        'payee_id',
        'project_id',
        'creator_id',
        'code',
        'requestor',
        'purpose',
        'start_date',
        'end_date',
        'grand_total',
        'period',
        'notes',
    ];

    protected $searchableFields = [
        'code',
        'vendor.company_name',
        'vendor.first_name',
        'vendor.last_name',
        'vendor.middle_name',
        'project.name',
        'requestor',
        'purpose',
        'start_date',
        'end_date',
        'grand_total',
        'period',
        'grand_total',
        'notes',
        // 'creator.first_name',
        // 'creator.last_name',
    ];

    protected $table = 'budget_allocation_periods';

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected $observables = [
        'revertStatus',
        'addToScenario',
        'mirrorCategory'
    ];

    public function getClassNameAttribute(): string
    {
        return 'Budget Allocation';
    }

    public function getRouteLinkAttribute()
    {
        return route('portal.budget-allocations.showPeriod', encrypt($this->code));
    }

    public function getPeriodAmountAttribute()
    {
        return $this->budgetAllocations()->first()?->total_amt ?? 0;
    }


    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    public function budgetAllocations()
    {
        return $this->hasMany(BudgetAllocation::class);
    }

    /**
     * Morph relationships
     */
    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable')
                    // ->withPivot('outstanding_amount', 'allocated_amount') // Add pivot columns
                    ->withTimestamps();
    }

    public function signatories()
    {
        return $this->morphMany(Signatory::class, 'signatoryable');
    }

    public function scenarios()
    {
        return $this->morphToMany(ScenarioReport::class, 'scenarable')
                    ->withPivot(['included']);
    }

    /**
     * Custom Events
     */
    public function revertStatus()
    {
        $this->fireModelEvent('revertStatus');
    }

    public function addToScenario()
    {
        $this->fireModelEvent('addToScenario');
    }

    public function mirrorCategory()
    {
        $this->fireModelEvent('mirrorCategory');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'BAP', true);
            });
        });

        static::created(function ($model) {
            $model->addToScenario();
        });

        static::deleting(function ($model) {
            foreach ($model->budgetAllocations as $entry) {
                $entry->delete();
            }
        });

        static::forceDeleted(function ($model) {
            $model->scenarios()->detach();

            foreach ($model->signatories as $entry) {
                $entry->forceDelete();
            }

            foreach ($model->statusFlags as $entry) {
                $entry->delete();
            }

            foreach ($model->budgetAllocations as $entry) {
                $entry->forceDelete();
            }
        });
    }

    protected function bankReconChildTable(): string
    {
        return (new BudgetAllocation)->getTable();
    }

    protected function bankReconChildForeignKey(): string
    {
        return 'budget_allocation_period_id';
    }

    protected function bankReconChildMorphClass(): string
    {
        return BudgetAllocation::class;
    }
}
