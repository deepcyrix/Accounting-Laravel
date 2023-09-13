<?php

namespace App\Http\Controllers\Outflows;

class CashVoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('cash-vouchers');
    }
}
