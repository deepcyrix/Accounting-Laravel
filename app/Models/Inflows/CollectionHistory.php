<?php

namespace App\Models\Inflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id', 'date', 'amount', 'reference', 'remarks'
    ];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
