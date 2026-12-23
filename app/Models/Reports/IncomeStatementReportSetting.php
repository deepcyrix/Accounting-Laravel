<?php

namespace App\Models\Reports;

use Illuminate\Database\Eloquent\Model;

class IncomeStatementReportSetting extends Model
{
    protected $fillable = [
        'organization_id',
        'account_orders',
    ];

    protected $casts = [
        'account_orders' => 'array',
    ];
}
