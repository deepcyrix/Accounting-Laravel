<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Money extends Model
{
    use HasFactory;

    protected $table = 'moneyables';
    protected $fillable = [
        'moneyable_type',
        'moneyable_id',
        'currency_id'
    ];

    public function moneyable()
    {
        return $this->morphTo();
    }

    public function getMoneyableNameAttribute()
    {
        return class_basename($this->mediable_type);
    }

    public function getSymbolAttribute()
    {
        return $this->currency()->symbol ?? '₱';
    }

    public function getIsoCodeAttribute()
    {
        return $this->currency()->iso_code ?? 'PHP';
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
