<?php

namespace App\Http\Controllers\Outflows;

class ReimbursementController extends BaseRefundController
{
    public function __construct()
    {
        $this->setModuleName('reimbursements');
    }
}
