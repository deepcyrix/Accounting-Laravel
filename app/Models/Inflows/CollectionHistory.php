<?php

namespace App\Models\Inflows;

use App\Models\MediaFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id', 'date', 'type', 'amount', 'reference', 'remarks',
    ];

    public function scopeTypeWide($query, $type)
    {
        return $query->where('type', $type);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }
}
