<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CustomerFile extends Model
{
    protected $fillable = [
        'customer_id', 
        'code', 
        'name',
        'description',
        'contract_date', 
        'is_active', 
        'type', 
        'remarks', 
        'organization_id'
    ];

    public function filepath()
    {
        return $this->attachments()?->whereType('ff')->first()?->attachment;
    }

    public function getDocumentLinkAttribute()
    {
        return $this->attachments()?->whereType('ff')->first()?->document_link;
    }

    public function getFfUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()?->uuid;
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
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
                $model->code = generateModelCode($model, 'CF');
            });
        });
    }


}
