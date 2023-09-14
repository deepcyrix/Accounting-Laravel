<?php

namespace App\Http\Controllers\Outflows;

class CheckVoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('check-vouchers');
    }
}
