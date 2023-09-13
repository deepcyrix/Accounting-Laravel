<?php

namespace App\Http\Controllers\Inflows;

class JobOrderController extends BaseOrderController
{
    public function __construct()
    {
        $this->setModuleName('job-orders');
    }
}
