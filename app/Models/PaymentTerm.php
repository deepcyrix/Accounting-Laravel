<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\OrganizationTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class PaymentTerm extends Model
{
    use HasFactory, OrganizationTrait;
    use Searchable;
    use SoftDeletes;

    protected $connection = 'mysql';

    protected $fillable = [
        'code',
        'organization_id',
        'name',
        'number_in_days',
        'is_global',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->organization_id = auser() ? auser()->active_organization_id : 1;
            DB::transaction(function () use ($model) {
                $model->code = generateModelCode($model, 'PTR', true);
            });
        });
    }
}
