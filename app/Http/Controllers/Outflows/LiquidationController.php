<?php

namespace App\Http\Controllers\Outflows;

class LiquidationController extends BaseLiquidationController
{
    public function __construct()
    {
        $this->setModuleName('cash-advances');
    }
}
