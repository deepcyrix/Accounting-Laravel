<?php

namespace App\Http\Controllers\Outflows;

class CashReturnController extends BaseRefundController
{
    public function __construct()
    {
        $this->setModuleName('cash-returns');
    }
}
