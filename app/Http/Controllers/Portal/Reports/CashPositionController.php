<?php

namespace App\Http\Controllers\Portal\Reports;

use App\Http\Controllers\Controller;
use App\Models\Organization;

class CashPositionController extends Controller
{
    public function index()
    {
        return view('portal.reports.cash-position.index');
    }
}
