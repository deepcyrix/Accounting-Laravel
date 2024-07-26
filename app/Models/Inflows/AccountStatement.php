<?php

namespace App\Models\Inflows;

use App\Models\Customer;
use App\Models\Organization;
use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AccountStatement extends Model
{
    use HasFactory;
    use OrganizationTrait;

    protected $fillable = [
        'code',
        'organization_id',
        'customer_id',
        'identifier',
        'date_issued',
        'period_start',
        'period_end',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'SOA');
            });
        });
    }
}
