<?php

namespace App\Http\Controllers\Inflows;

class SalesOrderController extends BaseOrderController
{
    public function __construct()
    {
        $this->setModuleName('sales-orders');
    }
}
