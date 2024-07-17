<?php

namespace App\Models;

use App\Models\Outflows\PaymentRequest;
use App\Models\Scopes\OrganizationTrait;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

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
            $fullName = $this->first_name ? trim("{$this->first_name} {$this->last_name}") : '';

            return $fullName !== '' ? $fullName : null;
        }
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

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $baseCode = 'VND'.date('ymd');
            $num = self::withTrashed()->whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode.str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });
    }
}
