<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Http\Controllers\Controller;

class CashPositionController extends Controller
{
    public function index()
    {
        return view('deep.reports.cash-position.index');
    }
}
