<?php

namespace App\Models\Reports;

use Illuminate\Database\Eloquent\Model;

class BalanceSheetReportSetting extends Model
{
    protected $fillable = [
        'organization_id',
        'account_orders',
    ];

    protected $casts = [
        'account_orders' => 'array',
    ];
}
