<?php

namespace App\Http\Controllers\Outflows;

class ProjectCashAdvanceController extends BaseCashAdvanceController
{
    public function __construct()
    {
        $this->setModuleName('project-cash-advances');
    }
}
