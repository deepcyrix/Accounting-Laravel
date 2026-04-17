<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Organization extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $connection = 'mysql2';

    protected $fillable = ['uuid', 'logo', 'icon_logo', 'code', 'name', 'parent_id', 'industry_id'];

    protected $searchableFields = ['code', 'name', 'type', 'status', 'platforms.name', 'parent.name'];

    public function getPrimaryAddressAttribute()
    {
        $primary = $this->addresses()->whereType('primary')->first();

        return $primary ? $primary->entry : '';
    }

    public function getPrimaryAttribute()
    {
        $primary = $this->addresses()->whereType('primary')->first();

        return $primary;
    }

    public function platforms()
    {
        return $this->belongsToMany(Platform::class);
    }

    public function announcements()
    {
        return $this->belongsToMany(Announcement::class, 'announcement_organization', 'organization_id', 'announcement_id');
    }

    public function getPrimarySymbol()
    {
        return $this->currency?->symbol;
    }

    public function getPrimaryCurrency()
    {
        return $this->currency?->iso_code;
    }

    public function getSecondaryCurrency()
    {
        return $this->secondary?->iso_code;
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function secondary()
    {
        return $this->belongsTo(Currency::class, 'other_currency_id');
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function orders()
    {
        return $this->hasMany(Inflows\SalesOrder::class);
    }

    public function paymentTerms()
    {
        return $this->hasMany(PaymentTerm::class);
    }

    public function disbursementSettings()
    {
        return $this->hasMany(DisbursementSetting::class);
    }

    public function invoices()
    {
        return $this->hasMany(Inflows\Invoice::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function vendors()
    {
        return $this->hasMany(Vendor::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class, 'active_organization_id');
    }

    public function profile()
    {
        return $this->hasOne(OrgProfile::class);
    }

    public function invoiceEmailSetting()
    {
        return $this->hasOne(InvoiceEmailSetting::class);
    }

    public function industry()
    {
        return $this->belongsTo(Industry::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $baseCode = date('ymd');
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });

        // here assign this organization to a global user with global default role
        self::created(function ($model) {
            // get session organization_id for restore it later
            $session_organization_id = getPermissionsTeamId();
            // set actual new organization_id to package instance
            setPermissionsTeamId($model->id);
            // get the admin user and assign roles/permissions on new organization model
            $user = User::find(1)->assignRole('Administrator');
            // restore session organization_id to package instance
            setPermissionsTeamId($session_organization_id);
        });
    }
}
