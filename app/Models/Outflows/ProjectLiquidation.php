<?php

namespace App\Models\Outflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectLiquidation extends Model
{
    use HasFactory;
    use Searchable;
    use SoftDeletes;

    protected $fillable = [
        'organization_id',
        'payment_request_id',
        'status',
        'budget_amt',
        'actual_amt',
        'purpose',
        'code',
        'project',
        'creator_id',
        'requestor',
        'request_date',
        'drafted_date',
        'submitted_date',
        'uploaded_date',
        'approved_date',
        'variance',
        'variance_value',
    ];

    protected $searchableFields = ['*'];

    protected $table = 'project_cash_advances';

    protected $casts = [
        // 'request_date' => 'date',
        'drafted_date' => 'datetime',
        'submitted_date' => 'datetime',
        'uploaded_date' => 'datetime',
        'approved_date' => 'datetime',
    ];

    
}
