<?php

namespace App\Models;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Inflows\Arc;
use App\Models\Inflows\ContractTerm;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\ProjectCashAdvance;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class Project extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    protected $connection = 'mysql';

    protected $fillable = [
        'organization_id',
        // 'customer_id',
        // 'vendor_id',
        'code',
        'name',
        'remarks',
        'amount',
        'contract_date',
        'ammended_date',
        'start_date',
        'completion_date',
        'tax_type',
        'sig_client',
        'sig_contractors',
        'exvat',
        'has_progress_billing',
    ];

    protected $sortable = [
        'organization_id',
        'customer_id',
        // 'vendor_id',
        'code',
        'name',
        'remarks',
        'amount',
        'contract_date',
        'ammended_date',
        'start_date',
        'completion_date',
        'tax_type',
        'sig_client',
        'sig_contractors',
        'exvat',
        'vat',
    ];

    protected $searchableFields = [
        'code',
        'name',
        'remarks',
        'amount',
        'tax_type',
        // 'customer.first_name',
        // 'customer.middle_name',
        // 'customer.last_name',
        // 'customer.company_name',
        // 'vendor.first_name',
        // 'vendor.middle_name',
        // 'vendor.last_name',
        // 'vendor.company_name',
        'statusFlags.name',
        'terms.term'
    ];

    // List all relations that must be softdeleted
    public array $softDeletableRelations = [
        'invoices',
        'salesOrders',
        'otherInflowPeriods',
        'paymentRequests',
        'budgetAllocationPeriods',
        // add more relations in the future
    ];

    // List all relations that does not have softdelete
    public array $deletableRelations = [
        'salesOrders',
        'files',
        'terms',
        'serviceItems',
        // add more relations in the future
    ];

    // List all relations that must be free of reconciliations before deletion
    public array $reconcilableRelations = [
        'invoices',
        'otherInflows',
        'paymentRequests',
        'budgetAllocations',
        // add more relations in the future
    ];

    // protected $appends = ['formattedStart', 'formattedDue', 'vaultId', 'vaultCode'];

    // public function getVaultIdAttribute()
    // {
    //     return encrypt($this->id);
    // }

    // public function getVaultCodeAttribute()
    // {
    //     return encrypt($this->code);
    // }

    // public function getFormattedStartAttribute()
    // {
    //     if($this->start_date) {
    //         return date('Y-m-d', strtotime($this->start_date));
    //     }
    //     return $this->start_date;
    // }

    // public function getFormattedDueAttribute()
    // {
    //     if($this->completion_date) {
    //         return date('Y-m-d', strtotime($this->completion_date));
    //     }
    //     return $this->completion_date;
    // }

    public function collection()
    {
        return $this->hasOne(ProjectCollection::class);
    }

    public function statusFlags(): MorphMany
    {
        return $this->morphMany(StatusFlag::class, 'flaggable');
    }

    public function currentStatus()
    {
        return $this->statusFlags()->latest('id')->first();
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class)->withPivot('is_progress_billing');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class);
    }

    public function acknowledgementReceipts()
    {
        return $this->hasMany(AcknowledgementReceipt::class);
    }

    public function projectCashAdvances()
    {
        return $this->hasMany(ProjectCashAdvance::class);
    }

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function serviceItems()
    {
        return $this->hasMany(ServiceItem::class);
    }

    public function terms()
    {
        return $this->hasMany(ContractTerm::class);
    }

    public function files()
    {
        return $this->hasMany(ContractFile::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function paymentRequests()
    {
        return $this->hasMany(PaymentRequest::class);
    }

    public function otherInflowPeriods()
    {
        return $this->hasMany(OtherInflowPeriod::class);
    }

    public function otherInflows()
    {
        return $this->hasMany(OtherInflow::class);
    }

    public function budgetAllocationPeriods()
    {
        return $this->hasMany(BudgetAllocationPeriod::class);
    }

    public function budgetAllocations()
    {
        return $this->hasMany(BudgetAllocation::class);
    }

    public function arc()
    {
        return $this->hasOne(Arc::class);
    }

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->exists();
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    /**
     * Ids of projects sharing a normalized name with another project in the
     * same organization. Mirrors the "Duplicates" data quality used by the
     * vendors and customers master lists.
     */
    public static function duplicateIds(): array
    {
        return array_keys(static::duplicateDetails());
    }

    /**
     * Duplicate details keyed by project id: the matched field, its value and
     * the other project codes sharing it (used by the table warning tooltip).
     */
    public static function duplicateDetails(): array
    {
        $groups = [];

        foreach (static::organizationWide()->get(['id', 'code', 'name']) as $project) {
            $name = static::normalizeNameForDuplicateCheck($project->name);

            if ($name !== '') {
                $groups[$name][] = $project;
            }
        }

        $details = [];

        foreach ($groups as $projects) {
            if (count($projects) < 2) {
                continue;
            }

            $codes = array_map(fn ($project) => $project->code, $projects);

            foreach ($projects as $project) {
                $details[$project->id] = [[
                    'field' => 'name',
                    'value' => $project->name,
                    'others' => array_values(array_filter($codes, fn ($code) => $code !== $project->code)),
                ]];
            }
        }

        return $details;
    }

    public static function normalizeNameForDuplicateCheck(?string $name): string
    {
        return strtolower(preg_replace('/\s+/u', ' ', trim((string) $name)));
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function scopeCustomerWide($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    //for: passing only 1 vendor ID
    //usage: Project::vendorWide(1)->get();
    public function scopeVendorWide($query, $vendorId)
    {
        return $query->whereHas('vendors', function ($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        });
    }

    //for: multiple vendor IDs
    //usage: Project::vendorsWide([1, 2, 3])->get();
    public function scopeVendorsWide($query, array $vendorIds)
    {
        return $query->whereHas('vendors', function ($query) use ($vendorIds) {
            $query->whereIn('vendor_id', $vendorIds);
        });
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->organization_id = auser() ? auser()->active_organization_id : 1;
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'PRJ', true);
            });
        });

        static::created(function ($model) {
            createMoneyable($model);
        });


        static::restoring(function ($model){
            // Inflows
            foreach ($model->invoices()->withTrashed()->get() as $entry) {
                $entry->restore();
            }

            foreach ($model->otherInflowPeriods()->withTrashed()->get() as $entry) {
                $entry->restore();
            }

            foreach ($model->salesOrders()->withTrashed()->get() as $entry) {
                $entry->restore();
            }

            // Outflows
            foreach ($model->paymentRequests()->withTrashed()->get() as $entry) {
                $entry->restore();
            }

            foreach ($model->budgetAllocationPeriods()->withTrashed()->get() as $entry) {
                $entry->restore();
            }
        });
    }
}
