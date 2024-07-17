<?php

namespace App\Models;

use App\Models\Inflows\Arc;
use App\Models\Inflows\ContractTerm;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\PaymentRequest;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class Project extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'customer_id',
        'vendor_id',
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
    ];

    protected $sortable = [
        'organization_id',
        'customer_id',
        'vendor_id',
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
    ];

    protected $searchableFields = [
        'code',
        'name',
        'remarks',
        'amount',
        'tax_type',
        'customer.first_name',
        'customer.middle_name',
        'customer.last_name',
        'customer.company_name',
        // 'vendor.first_name',
        // 'vendor.middle_name',
        // 'vendor.last_name',
        // 'vendor.company_name',
        'statusFlags.name',
        'terms.term'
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

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class);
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

    public function otherInflows()
    {
        return $this->hasMany(OtherInflow::class);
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
            $baseCode = 'PRJ'.date('ymd');
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
