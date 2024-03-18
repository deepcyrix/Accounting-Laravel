<?php

namespace App\Models\Outflows;

use App\Models\Money;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectCashReturn extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'code',
        'project_cash_advance_id',
        'cash_returned',
        'received_by',
        'returned_date',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'returned_date' => 'datetime',
    ];

    public function moneyable()
    {
        return $this->morphOne(Money::class, 'moneyable');
    }

    public function projectCashAdvance()
    {
        return $this->belongsTo(ProjectCashAdvance::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $baseCode = 'PCR' . date('ymd');
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);

            while (self::where('code', $code)->exists()) {
                $num++;
                $code = $baseCode . str_pad($num, 6, '0', STR_PAD_LEFT);
            }
            $model->code = $code;
        });

        static::created(function ($model) {
            createMoneyable($model);
        });
    }
}
