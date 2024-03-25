<?php

namespace App\Models\Inflows;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductItemBreakdown extends Model
{
    use HasFactory;

    protected $fillable = ['product_item_id', 'description', 'qty'];

    public function productItem()
    {
        return $this->belongsTo(ProductItem::class);
    }
}
