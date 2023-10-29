<?php

namespace App\Models;

use App\Models\Inflows\ContractTerm;
use App\Models\Inflows\Invoice;
use App\Models\Inflows\OtherInflow;
use App\Models\Inflows\SalesOrder;
use App\Models\Inflows\ServiceItem;
use App\Models\Outflows\PaymentRequest;
use App\Models\Customer;
use App\Models\MediaFile;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'customer_id',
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

    protected $searchableFields = ['*'];

    protected $casts = [
        'start_date' => 'date',
        'completion_date' => 'date',
        'contract_date' => 'date',
        'ammended_date' => 'date',
    ];

    protected $appends = ['formattedStart', 'formattedDue'];

    public function getFormattedStartAttribute()
    {
        return date('Y-m-d', strtotime($this->start_date));
    }

    public function getFormattedDueAttribute()
    {
        return date('Y-m-d', strtotime($this->completion_date));
    }

    // public function getStartDateAttribute()
    // {
    //     return date('d-M-y', strtotime($this->start_date));
    // }

    // public function getCompletionDateAttribute()
    // {
    //     return date('d-M-y', strtotime($this->completion_date));
    // }

    // public function getAmendedDateAttribute()
    // {
    //     return date('d-M-y', strtotime($this->amended_date));
    // }

    // public function getContractDateAttribute()
    // {
    //     return date('d-M-y', strtotime($this->contract_date));
    // }

    public function statusFlags()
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

    public function hasFormFile()
    {
        return $this->attachments()->whereType('ff')->first() ? true : false;
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function scopeCustomerWide($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
            $model->organization_id = auser() ? auser()->active_organization_id : 1;
        });
    }
}
