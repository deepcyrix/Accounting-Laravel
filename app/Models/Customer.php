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
        'first_name',
        'middle_name',
        'last_name',
        'is_active',
    ];

    protected $searchableFields = ['*'];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // public function scopeAttribute($query, $value)
    // {
    //     return $query->whereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$value}%"]);
    // }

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

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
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
