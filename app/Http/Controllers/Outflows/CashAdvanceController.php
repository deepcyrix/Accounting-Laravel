<?php

namespace App\Http\Controllers\Outflows;

class CashAdvanceController extends BaseCashAdvanceController
{
    public function __construct()
    {
        $this->setModuleName('cash-advances');
    }
}
