<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaFile extends Model
{
    use HasFactory;
    use Searchable;

    protected $searchableFields = ['*'];

    protected $fillable = [
        'mediable_type',
        'mediable_id',
        'name',
        'disk',
        'uuid',
        'attachment',
        'document_link',
        'type',
        'remarks',
        'creator_id',
    ];

    public function mediable()
    {
        return $this->morphTo();
    }

    public function getMediableNameAttribute()
    {
        return class_basename($this->mediable_type);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->disk = config('filesystems.default'); //sftp
        });
    }
}
