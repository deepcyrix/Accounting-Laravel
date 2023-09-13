<?php

namespace App\Http\Controllers\Outflows;

class TelexVoucherController extends BaseVoucherController
{
    public function __construct()
    {
        $this->setModuleName('telex-vouchers');
    }
}
