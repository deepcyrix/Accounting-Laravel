<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusFlag extends Model
{
    use HasFactory;

    protected $fillable = [
        'flaggable_type',
        'flaggable_id',
        'name',
        'remarks',
        'date'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'date' => 'date',
    ];

    public function flaggable()
    {
        return $this->morphTo();
    }

    public static function boot()
    {
        parent::boot();
        static::deleting(function ($model) {
            // $model->flaggable->delete();
        });
    }
}
