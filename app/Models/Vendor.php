<?php

namespace App\Models;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\Outflows\BudgetAllocation;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PaymentRequest;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class Vendor extends Model
{
    use HasFactory;
    use OrganizationTrait;
    use Searchable;
    use SoftDeletes;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'address_id',
        'code',
        'company_name',
        'first_name',
        'middle_name',
        'last_name',
        'bank_type',
        'bank_name',
        'bank_number',
        'is_active',
        'contact_num',
    ];

    public $sortable = [
        'organization_id',
        'address_id',
        'code',
        'company_name',
        'first_name',
        'middle_name',
        'last_name',
        'is_active',
        'contact_num',
        'created_at',
        'email',
        'tin',
        'contact_num',
    ];

    protected $connection = 'mysql';

    protected $searchableFields = ['*'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['entry', 'address_id', 'line', 'city', 'region', 'country', 'zip'];

    // List all relations that must be softdeleted
    public array $softDeletableRelations = [
        'paymentRequests',
        'cashVouchers',
        'checkVouchers',
        'pettyCashVouchers',
        'telexVouchers',
        'disbursementVouchers',
        'budgetAllocationPeriods'
        // add more relations in the future
    ];

    // List all relations that does not have softdelete
    public array $deletableRelations = [
        
    ];

    // List all relations that must be free of reconciliations before deletion
    public array $reconcilableRelations = [
        'paymentRequests',
        'cashVouchers',
        'checkVouchers',
        'pettyCashVouchers',
        'telexVouchers',
        'disbursementVouchers',
        // add more relations in the future
    ];


    // Add the following method to override the connection
    // public function getConnectionName()
    // {
    //     // Use the SQLite connection when running tests
    //     if (app()->runningUnitTests()) {
    //         return 'sqlite';
    //     }

    //     return $this->connection;
    // }

    public function getEntryAttribute()
    {
        $companyName = $this->company_name ? trim($this->company_name) : '';
        if ($companyName !== '') {
            return $companyName;
        } else {
            $fullName = $this->first_name ? trim("{$this->first_name} {$this->middle_name} {$this->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
    }

    public function getBankNumberAttribute(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            return $value;
        }
    }

    public function setBankNumberAttribute(?string $value): void
    {
        $this->attributes['bank_number'] = $value === null || $value === ''
            ? $value
            : Crypt::encryptString($value);
    }

    public function getAddressIdAttribute()
    {
        return $this->primaryAddress()?->id;
    }

    public function getLineAttribute()
    {
        return $this->activeAddress()?->line;
    }

    public function getCityAttribute()
    {
        return $this->activeAddress()?->city;
    }

    public function getRegionAttribute()
    {
        return $this->activeAddress()?->region;
    }

    public function getCountryAttribute()
    {
        return $this->activeAddress()?->country;
    }

    public function getZipAttribute()
    {
        return $this->activeAddress()?->zip;
    }


    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function billingAddress()
    {
        return $this->addresses()->where('type', 'billing')->first();
    }

    public function primaryAddress()
    {
        return $this->addresses()->typeWide('primary')->first();
    }

    public function activeAddress()
    {
        return $this->addresses()->where('is_active', true)->first();
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

    //for: passing only 1 project ID
    //usage: Project::projectWide(1)->get();
    public function scopeProjectWide($query, $projectId)
    {
        return $query->whereHas('projects', function ($query) use ($projectId) {
            $query->where('project_id', $projectId);
        });
    }

    //for: multiple project IDs
    //usage: Project::projectsWide([1, 2, 3])->get();
    public function scopeProjectsWide($query, array $projectIds)
    {
        return $query->whereHas('projects', function ($query) use ($projectIds) {
            $query->whereIn('project_id', $projectIds);
        });
    }

    public function paymentRequests()
    {
        return $this->hasMany(PaymentRequest::class, 'payee_id');
    }

    public function cashVouchers()
    {
        return $this->hasMany(CashVoucher::class, 'payee_id');
    }

    public function checkVouchers()
    {
        return $this->hasMany(CheckVoucher::class, 'payee_id');
    }

    public function pettyCashVouchers()
    {
        return $this->hasMany(PettyCashVoucher::class, 'payee_id');
    }

    public function telexVouchers()
    {
        return $this->hasMany(TelexVoucher::class, 'payee_id');
    }

    public function disbursementVouchers()
    {
        return $this->hasMany(Voucher::class, 'payee_id');
    }

    public function budgetAllocationPeriods()
    {
        return $this->hasMany(BudgetAllocationPeriod::class);
    }

    public function budgetAllocations()
    {
        return $this->hasMany(BudgetAllocation::class, 'payee_id');
    }

    public function acknowledgementReceipts()
    {
        return $this->hasMany(AcknowledgementReceipt::class);
    }

    public function vendorFiles()
    {
        return $this->hasMany(VendorFile::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'VND', true);
            });
        });
    }
}
