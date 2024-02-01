<?php

namespace App\Models\Outflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashReturn extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'code',
        'cash_advance_id',
        'cash_returned',
        'received_by',
        'returned_date',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'returned_date' => 'datetime',
    ];

    public function cashAdvance()
    {
        return $this->belongsTo(CashAdvance::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = 'CR' . date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
