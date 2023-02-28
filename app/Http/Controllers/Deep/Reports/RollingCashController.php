<?php

namespace App\Http\Controllers\Deep\Reports;

use App\Models\Banking\BankAccount;
use App\Models\Banking\BankBalance;
use App\Models\Banking\BankTransaction;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use DB;

class RollingCashController extends Controller
{
    public function index()
    {
        $org = auser()->organization;
        return view('deep.reports.rolling-cash-forecast', compact('org'));
    }
}
