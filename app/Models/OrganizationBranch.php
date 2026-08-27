<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationBranch extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $connection = 'mysql2';

    protected $fillable = [
        'organization_id',
        'branch_code',
        'name',
        'is_head_office',
        'address_line',
        'address_line2',
        'city',
        'region',
        'country',
        'zip',
        'bir_2303_file',
        'status',
        'deleted_by',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
