<?php

namespace App\Models;

use App\Models\Inflows\Invoice;
use App\Models\Inflows\SalesOrder;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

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
    ];

    protected $connection = 'mysql';
    protected $searchableFields = ['*'];
    protected $casts = [
        'is_active' => 'boolean',
    ];
    protected $appends = ['entry', 'line', 'city', 'region', 'country', 'zip'];

    // Add the following method to override the connection
    public function getConnectionName()
    {
        // Use the SQLite connection when running tests
        if (app()->runningUnitTests()) {
            return 'sqlite';
        }

        return $this->connection;
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function getEntryAttribute()
    {
        if ($this->company_name) {
            return $this->company_name;
        } else {
            return $this->first_name . ' ' . $this->last_name;
        }
    }

    public function getLineAttribute()
    {
        return $this->primaryAddress() ? $this->primaryAddress()->line : null;
    }

    public function getCityAttribute()
    {
        return $this->primaryAddress() ? $this->primaryAddress()->city : null;
    }

    public function getRegionAttribute()
    {
        return $this->primaryAddress() ? $this->primaryAddress()->region : null;
    }

    public function getCountryAttribute()
    {
        return $this->primaryAddress() ? $this->primaryAddress()->country : null;
    }

    public function getZipAttribute()
    {
        return $this->primaryAddress() ? $this->primaryAddress()->zip : null;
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
        return $this->addresses()->where('type', 'primary')->first();
    }

    public function activeAddress()
    {
        return $this->addresses()->where('is_active', true)->first();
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

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
