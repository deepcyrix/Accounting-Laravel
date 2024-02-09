<?php

namespace App\Models\Inflows;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountStatement extends Model
{
    use HasFactory;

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
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = 'SOA' . date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
