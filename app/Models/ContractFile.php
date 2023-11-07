<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContractFile extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'code', 'contract_date', 'is_active', 'type', 'remarks'];

    public function filepath()
    {
        return $this->attachments()?->whereType('ff')->first()?->attachment;
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $num = self::whereDate('created_at', '=', date('Y-m-d'))->max('id') + 1;
            $model->code = date('ymd') . str_pad($num, 6, '0', STR_PAD_LEFT);
        });
    }
}
