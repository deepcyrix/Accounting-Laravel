<?php

namespace App\Http\Controllers\Outflows;

class ProjectLiquidationController extends BaseLiquidationController
{
    public function __construct()
    {
        $this->setModuleName('project-cash-advances');
    }
}
