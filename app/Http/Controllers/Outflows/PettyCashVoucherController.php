<?php

namespace App\Http\Controllers\Outflows;

class PettyCashVoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('petty-cash-vouchers');
    }
}
