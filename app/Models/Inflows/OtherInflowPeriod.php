<?php

namespace App\Models\Inflows;

use App\Concerns\ApprovableTrait;
use App\Concerns\AssigneeAndReviewTrait;
use App\Concerns\BankReconPeriodFilterable;
use App\Concerns\BranchCodeTrait;
use App\Concerns\Core\HasPermissionTrait;
use App\Concerns\StatusFlagTrait;
use App\Models\Address;
use App\Models\Core\Category;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Reports\ScenarioReport;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use App\Models\Scopes\StatusSortable;
use App\Models\Signatory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Kyslik\ColumnSortable\Sortable;

class OtherInflowPeriod extends Model
{
    use ApprovableTrait;
    use AssigneeAndReviewTrait;
    use BankReconPeriodFilterable;
    use BranchCodeTrait;
    use HasFactory;
    use HasPermissionTrait;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;
    use StatusFlagTrait;
    use StatusSortable;

    protected $fillable = [
        'organization_id',
        'organization_branch_id',
        'customer_id',
        'project_id',
        'creator_id',
        'code',
        'period',
        'start_date',
        'end_date',
        'weekday',
        'grand_total',
        'description',
        'notes',
        'address_id',
    ];

    protected $sortable = [
        'organization_id',
        'customer_id',
        'project_id',
        'creator_id',
        'code',
        'description',
        'start_date',
        'end_date',
        'grand_total',
        'period',
        'notes',
    ];

    protected $searchableFields = [
        'code',
        'project.name',
        'period',
        'start_date',
        'end_date',
        'weekday',
        'grand_total',
        'description',
        'notes',
    ];

    protected $table = 'other_inflow_periods';

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected $observables = [
        'revertStatus',
        'addToScenario',
        'mirrorCategory',
    ];

    public function getPeriodAmountAttribute()
    {
        return $this->otherInflows()->first()?->total_expected_amt ?? 0;
    }

    public function getClassNameAttribute(): string
    {
        return 'Other Inflow';
    }

    public function getRouteLinkAttribute()
    {
        return route('portal.other-inflows.showPeriod', encrypt($this->code));
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    public function otherInflows()
    {
        return $this->hasMany(OtherInflow::class);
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
            DB::beginTransaction();
            try {
                $model->code = generateModelCode($model, 'OP', true);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                report($e);
                throw $e;
            }
        });

        static::created(function ($model) {
            $model->addToScenario();
        });

        static::deleting(function ($model) {
            foreach ($model->otherInflows as $entry) {
                $entry->delete();
            }
        });

        static::forceDeleted(function ($model) {
            $model->attachments()->delete();
            $model->scenarios()->detach();
            foreach ($model->signatories as $entry) {
                $entry->forceDelete();
            }

            foreach ($model->statusFlags as $entry) {
                $entry->delete();
            }

            foreach ($model->otherInflows as $entry) {
                $entry->forceDelete();
            }
        });
    }

    protected function bankReconChildTable(): string
    {
        return (new OtherInflow)->getTable();
    }

    protected function bankReconChildForeignKey(): string
    {
        return 'other_inflow_period_id';
    }

    protected function bankReconChildMorphClass(): string
    {
        return OtherInflow::class;
    }
}
