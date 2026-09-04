<?php

namespace App\Models;

use App\Models\Inflows\AcknowledgementReceipt;
use App\Models\PaymentTerm;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\OtherInflowPeriod;
use App\Models\Inflows\SalesOrder;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;
use Illuminate\Support\Facades\DB;

class Customer extends Model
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
        'is_active',
        'contact_num',
        'tin',
    ];

    protected $sortable = [
        'organization_id',
        'address_id',
        'code',
        'company_name',
        'first_name',
        'middle_name',
        'last_name',
        'is_active',
        'contact_num',
        'tin',
        'code',
    ];

    protected $connection = 'mysql';

    protected $searchableFields = ['*'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'entry',
        'address_id',
        'line',
        'city',
        'region',
        'country',
        'zip',
    ];

    //For Reports Attributes
    public $reportDate;

    // Add the following method to override the connection
    // public function getConnectionName()
    // {
    //     // Use the SQLite connection when running tests
    //     if (app()->runningUnitTests()) {
    //         return 'sqlite';
    //     }

    //     return $this->connection;
    // }

    // List all relations that must be softdeleted
    public array $softDeletableRelations = [
        'invoices',
        'salesOrders',
        'otherInflowPeriods',
        'projects',
        // add more relations in the future
    ];

    // List all relations that does not have softdelete
    public array $deletableRelations = [

    ];

    // List all relations that must be free of reconciliations before deletion
    public array $reconcilableRelations = [
        'invoices',
        'otherInflows',
        // add more relations in the future
    ];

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

    public function getAddressIdAttribute()
    {
        return $this->primaryAddress()?->id;
    }

    public function getLineAttribute()
    {
        return $this->primaryAddress()?->line;
    }

    public function getCityAttribute()
    {
        return $this->primaryAddress()?->city;
    }

    public function getRegionAttribute()
    {
        return $this->primaryAddress()?->region;
    }

    public function getCountryAttribute()
    {
        return $this->primaryAddress()?->country;
    }

    public function getZipAttribute()
    {
        return $this->primaryAddress()?->zip;
    }

    public function calculateGrandTotal($reportDate)
    {
        return $this->invoices
            ->where('inv_date', '<=', $reportDate->copy())
            ->map(function ($item) use ($reportDate) {
                $amount = $item->total - $item->histories
                    ->where('date', '<=', $reportDate->copy())
                    ->pluck('pivot.amount')
                    ->sum();
                return $amount;
            })
            ->sum();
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

    public function paymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class, 'term_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function salesOrders()
    {
        return $this->hasMany(SalesOrder::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function acknowledgementReceipts()
    {
        return $this->hasMany(AcknowledgementReceipt::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

    public function customerFiles()
    {
        return $this->hasMany(CustomerFile::class);
    }

    public function otherInflows()
    {
        return $this->hasMany(OtherInflow::class);
    }

    public function otherInflowPeriods()
    {
        return $this->hasMany(OtherInflowPeriod::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'CS', true);
            });
        });
    }
}
