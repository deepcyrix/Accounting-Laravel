<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\OrganizationTrait;

class DisbursementSetting extends Model
{
    use HasFactory, OrganizationTrait;

    protected $table = 'disbursement_settings';

    protected $fillable = [
        'organization_id',
        'amount',
        'type',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
