<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\OrganizationTrait;

class PaymentTerm extends Model
{
    use HasFactory, OrganizationTrait;
    use Searchable;

    protected $fillable = [
        'organization_id',
        'name',
        'number_in_days',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
